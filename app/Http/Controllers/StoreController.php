<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Models\CourierSetting;
use App\Models\Store;
use Illuminate\Http\Request;
use App\Helpers\ImageHelper; // Assuming this helper is available
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http;

class StoreController extends Controller
{
    /**
     * Display a listing of stores.
     */
    public function index()
    {
        // Paginate stores, ordering by the 'id' descending to show latest first
        $stores = Store::latest()->paginate(10);
        return view('backend.stores.index', compact('stores'));
    }

    /**
     * Store a newly created store.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:stores,name',
            'code' => 'required|string|max:50|unique:stores,code',
            'prefix' => 'nullable|string|max:30',
            'store_type' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'owner_name' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        if (empty($validated['prefix']) && !empty($validated['code'])) {
            $validated['prefix'] = $validated['code'];
        }
        if (empty($validated['store_type'])) {
            $validated['store_type'] = 'Custom Ecommerce';
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $validated['logo'] = ImageHelper::uploadImage($request->file('logo'), 'uploads/stores');
        }

        Store::create($validated);

        return redirect()->route('stores.index')->with('success', 'Store created successfully.');
    }

    /**
     * Update an existing store.
     */
    public function update(Request $request)
    {
        $store = Store::findOrFail($request->id);

        $validated = $request->validate([
            'id' => 'required|exists:stores,id',
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('stores', 'name')->ignore($store->id),
            ],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('stores', 'code')->ignore($store->id),
            ],
            'prefix' => 'nullable|string|max:30',
            'store_type' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'owner_name' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        if (empty($validated['prefix']) && !empty($validated['code'])) {
            $validated['prefix'] = $validated['code'];
        }
        if (empty($validated['store_type'])) {
            $validated['store_type'] = 'Custom Ecommerce';
        }

        // Handle logo upload (delete old logo if exists)
        if ($request->hasFile('logo')) {
            $validated['logo'] = ImageHelper::uploadImage($request->file('logo'), 'uploads/stores', $store->logo);
        } else {
            // Keep the existing logo path if no new file is uploaded
            unset($validated['logo']);
        }

        // Remove 'id' from the validated array before update
        unset($validated['id']);

        $store->update($validated);

        return redirect()->route('stores.index')->with('success', 'Store updated successfully.');
    }

    /**
     * Delete a store.
     */
    public function destroy(Store $store)
    {
        // Delete logo if exists
        if ($store->logo) {
            ImageHelper::deleteImage($store->logo);
        }

        $store->delete();

        return redirect()->route('stores.index')->with('success', 'Store deleted successfully.');
    }



    /**------------------------------------------------------------------------------
     * Open the courier settings page for a specific store.
     * --------------------------------------------------------------------------------
     */
    public function couriers(Store $store)
    {
        $storeId = $store->id;
        $couriers = Courier::with(['settings' => function ($q) use ($storeId) {
            $q->where('store_id', $storeId);
        }])->get();

        $couriers->each(function ($courier) use ($storeId) {
            $courier->setting = $courier->settings->first();
        });

        return view('backend.stores.couriers', compact('couriers', 'store', 'storeId'));
    }

    /** Save / update courier credentials for a store. */
    public function couriersUpdate(Request $request)
    {
        $request->validate([
            'courier_id' => 'required|exists:couriers,id',
            'store_id'   => 'required|exists:stores,id',
            'store_code' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'api_key' => 'nullable|string|max:10000',
            'secret_key' => 'nullable|string|max:10000',
            'client_id' => 'nullable|string|max:255',
            'client_secret' => 'nullable|string|max:255',
            'client_context' => 'nullable|string|max:10000',
        ]);

        $setting = CourierSetting::firstOrNew([
            'store_id' => $request->store_id,
            'courier_id' => $request->courier_id,
        ]);

        $data = $request->only([
            'store_code', 'phone', 'email', 'password',
            'api_key', 'secret_key', 'client_id', 'client_secret', 'client_context',
        ]);

        foreach (['password', 'client_secret'] as $secretField) {
            if (blank($data[$secretField] ?? null)) {
                $data[$secretField] = $setting->{$secretField};
            }
        }

        $data['status'] = $request->has('status') ? 1 : 0;

        $setting->fill($data)->save();

        return redirect()->route('stores.couriers', $request->store_id)->with('success', 'Courier settings saved successfully.');
    }

    /** Generate OAuth tokens for supported couriers. */
    public function generateToken(Request $request)
    {
        $request->validate([
            'courier_id' => 'required|exists:couriers,id',
            'store_id'   => 'required|exists:stores,id',
        ]);

        $setting = CourierSetting::where('store_id', $request->store_id)
            ->where('courier_id', $request->courier_id)
            ->first();

        if (!$setting || !$setting->client_id || !$setting->client_secret) {
            return redirect()->back()->withErrors('Please save Client ID & Client Secret first.');
        }

        $courier = Courier::find($request->courier_id);

        if ($courier->slug === 'pathao') {
            $response = Http::post('https://api-hermes.pathao.com/aladdin/api/v1/issue-token', [
                'client_id'     => $setting->client_id,
                'client_secret' => $setting->client_secret,
                'username'      => $setting->email,
                'password'      => $setting->password,
                'grant_type'    => 'password',
            ]);

            if ($response->successful()) {
                $body = $response->json();
                $setting->update([
                    'access_token'  => $body['access_token']  ?? null,
                    'refresh_token' => $body['refresh_token'] ?? null,
                ]);
                return redirect()->back()->with('success', 'Pathao tokens generated successfully.');
            }

            return redirect()->back()->withErrors('Token generation failed: ' . $response->body());
        }

        return redirect()->back()->withErrors('Token generation not supported for this courier.');
    }

    /**------------------------------------------------------------------------------
     * Open the marketplace integration settings page for a specific store.
     * --------------------------------------------------------------------------------
     */
    public function marketplace(Store $store)
    {
        return view('backend.stores.marketplace', compact('store'));
    }

    /** Save marketplace integration settings for a store. */
    public function updateMarketplace(Request $request, Store $store)
    {
        $validated = $request->validate([
            'fb_pixels' => ['nullable', 'array'],
            'fb_pixels.*.pixel_id' => ['nullable', 'string', 'max:255'],
            'fb_pixels.*.access_token' => ['nullable', 'string', 'max:2000'],
            'fb_pixels.*.status' => ['nullable', 'in:0,1'],
            'google_trackings' => ['nullable', 'array'],
            'google_trackings.*.tracking_id' => ['nullable', 'string', 'max:255'],
            'google_trackings.*.status' => ['nullable', 'in:0,1'],
        ]);

        $store->update([
            'fb_pixels' => collect($validated['fb_pixels'] ?? [])
                ->filter(fn ($pixel) => filled($pixel['pixel_id'] ?? null) || filled($pixel['access_token'] ?? null))
                ->values()->all(),
            'google_trackings' => collect($validated['google_trackings'] ?? [])
                ->filter(fn ($tracking) => filled($tracking['tracking_id'] ?? null))
                ->values()->all(),
        ]);

        return redirect()->route('stores.marketplace', $store)->with('success', 'Marketplace settings saved successfully.');
    }
}
