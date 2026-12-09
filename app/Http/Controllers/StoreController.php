<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Models\CourierSetting;
use App\Models\Store;
use Illuminate\Http\Request;
use App\Helpers\ImageHelper;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http;
use ZipArchive;

class StoreController extends Controller
{
    /**
     * Display a listing of stores.
     */
    public function index()
    {
        // Paginate stores, ordering by the 'id' descending to show latest first
        $stores = Store::latest()->paginate(10);
        $themes = Store::availableThemes();
        return view('backend.stores.index', compact('stores', 'themes'));
    }

    /**
     * Validate store create/update payload.
     */
    protected function validateStoreData(Request $request, ?Store $store = null): array
    {
        $themeIds = array_column(Store::availableThemes(), 'id');

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('stores', 'name')->ignore($store?->id),
            ],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('stores', 'code')->ignore($store?->id),
            ],
            'prefix' => 'nullable|string|max:30',
            'store_type' => 'nullable|string|max:50',
            'base_url' => 'nullable|string|max:255',
            'owner_name' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'status' => 'required|boolean',
            'is_main' => 'nullable|boolean',
            'theme_id' => ['required', 'integer', Rule::in($themeIds)],
        ]);

        if (empty($validated['prefix']) && !empty($validated['code'])) {
            $validated['prefix'] = $validated['code'];
        }
        if (empty($validated['store_type'])) {
            $validated['store_type'] = 'Custom Ecommerce';
        }
        $validated['is_main'] = (int) ($validated['is_main'] ?? 0);

        return $validated;
    }

    /**
     * Store a newly created store.
     */
    public function store(Request $request)
    {
        $validated = $this->validateStoreData($request);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $validated['logo'] = ImageHelper::uploadImage($request->file('logo'), 'uploads/stores');
        }

        $store = Store::create($validated);
        $store->ensureSyncToken();

        if ($store->is_main) {
            Store::where('id', '!=', $store->id)->update(['is_main' => 0]);
        }

        return redirect()->route('stores.index')->with('success', 'Store created successfully.');
    }

    /**
     * Update an existing store.
     */
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:stores,id',
        ]);

        $store = Store::findOrFail($request->id);
        $validated = $this->validateStoreData($request, $store);

        // Handle logo upload (delete old logo if exists)
        if ($request->hasFile('logo')) {
            $validated['logo'] = ImageHelper::uploadImage($request->file('logo'), 'uploads/stores', $store->logo);
        } else {
            // Keep the existing logo path if no new file is uploaded
            unset($validated['logo']);
        }

        $store->update($validated);

        if ($store->is_main) {
            Store::where('id', '!=', $store->id)->update(['is_main' => 0]);
        } elseif (filled($store->base_url)) {
            $syncResult = $this->sendThemeZipToRemote($store);
            if ($syncResult['ok']) {
                return redirect()->route('stores.index')
                    ->with('success', "Store updated and theme synced to {$store->name} (backup saved).");
            }

            return redirect()->route('stores.index')
                ->with('success', 'Store updated successfully (backup ZIP saved on main system).')
                ->withErrors("Remote theme sync failed: {$syncResult['message']}");
        }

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

    /**
     * Zip the store's assigned theme files, keep a backup on Main, and upload to remote store.
     */
    public function syncTheme(Store $store)
    {
        if (blank($store->base_url)) {
            return redirect()->route('stores.index')->withErrors("Store '{$store->name}' has no base URL.");
        }

        $result = $this->sendThemeZipToRemote($store);

        return $result['ok']
            ? redirect()->route('stores.index')->with('success', "Theme sent to {$store->name} (backup saved).")
            : redirect()->route('stores.index')->withErrors("Sync failed for {$store->name}: {$result['message']}");
    }

    /**
     * Create theme ZIP (Controller, ThemeService, public/themes/{slug}, views/themes/{slug}),
     * keep a backup ZIP on the Main System, and send it to the remote store.
     */
    protected function sendThemeZipToRemote(Store $store): array
    {
        $token = $store->ensureSyncToken();
        $theme = $store->themeConfig();
        $slug = $theme['slug'] ?? 'primary';
        $version = $theme['version'] ?? '1.0.0';

        // 1. Build ZIP and keep a backup in storage/app/theme-backups/
        $backupDir = storage_path('app/theme-backups');
        File::ensureDirectoryExists($backupDir);
        $zipPath = $backupDir . DIRECTORY_SEPARATOR . "{$store->code}-{$slug}-" . now()->format('Ymd_His') . '.zip';

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return ['ok' => false, 'message' => 'Could not create theme backup ZIP file.', 'backup_path' => null];
        }

        $filesToInclude = [
            $theme['controller_file'] ?? null,
            'app/Services/Frontend/ThemeService.php',
            'routes/frontend.php',
        ];
        foreach ($filesToInclude as $file) {
            if ($file && is_file(base_path($file))) {
                $zip->addFile(base_path($file), $file);
            }
        }

        $dirsToInclude = [
            $theme['view_dir'] ?? "resources/views/themes/{$slug}",
            $theme['public_dir'] ?? "public/themes/{$slug}",
        ];
        foreach ($dirsToInclude as $dir) {
            if (is_dir(base_path($dir))) {
                foreach (File::allFiles(base_path($dir)) as $item) {
                    $rel = ltrim(str_replace('\\', '/', $item->getRelativePathname()), '/');
                    $zip->addFile($item->getRealPath(), "{$dir}/{$rel}");
                }
            }
        }
        $zip->close();

        // 2. Upload the ZIP file to the remote store's /api/v1/theme/sync endpoint
        $baseUrl = str_starts_with($store->base_url, 'http') ? $store->base_url : 'https://' . $store->base_url;
        $url = rtrim($baseUrl, '/') . '/api/v1/theme/sync';

        try {
            $response = Http::timeout(60)
                ->withHeaders(['X-Sync-Token' => $token, 'Accept' => 'application/json'])
                ->attach('theme_zip', file_get_contents($zipPath), "{$slug}.zip")
                ->post($url, [
                    'theme_id' => $theme['id'],
                    'theme_slug' => $slug,
                    'version' => $version,
                ]);

            $ok = $response->successful();
            $msg = $response->json('message') ?? ($ok ? 'Theme synced.' : 'HTTP ' . $response->status());
        } catch (\Throwable $e) {
            $ok = false;
            $msg = $e->getMessage();
        }

        $store->update([
            'synced_theme_version' => $ok ? $version : $store->synced_theme_version,
            'last_synced_at' => now(),
            'last_sync_status' => $ok ? 'synced' : 'failed',
            'last_sync_message' => $msg,
        ]);

        return ['ok' => $ok, 'message' => $msg, 'backup_path' => $zipPath];
    }

    /**
     * Generate or rotate the store's sync token.
     */
    public function regenerateSyncCredentials(Store $store)
    {
        $store->ensureSyncToken(true);

        return redirect()->route('stores.index')->with('success', "Sync token regenerated for {$store->name}.");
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
