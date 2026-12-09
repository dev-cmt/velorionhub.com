<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\HomeSlide;
use App\Models\PromotionBanner;
use App\Models\Store;
use Illuminate\Http\Request;

class HomeSlideController extends Controller
{
    public function index(Request $request)
    {
        $stores = Store::where('status', 1)->orderBy('name')->get();
        $selectedStoreId = $request->filled('store_id') ? (int) $request->input('store_id') : null;
        $activeTab = $request->input('tab') === 'banners' ? 'banners' : 'slides';

        $slides = HomeSlide::query()
            ->when($selectedStoreId, fn ($q) => $q->forStore($selectedStoreId))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'slides_page')
            ->withQueryString();

        $banners = PromotionBanner::query()
            ->when($selectedStoreId, fn ($q) => $q->forStore($selectedStoreId))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'banners_page')
            ->withQueryString();

        return view('backend.home-slides.index', compact(
            'slides',
            'banners',
            'stores',
            'selectedStoreId',
            'activeTab'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validateSlide($request);
        $data['status'] = $request->boolean('status', true);

        if ($request->hasFile('desktop_image')) {
            $data['desktop_image'] = ImageHelper::uploadImage($request->file('desktop_image'), 'uploads/home-slides/desktop', null, null, null, true);
        }
        if ($request->hasFile('mobile_image')) {
            $data['mobile_image'] = ImageHelper::uploadImage($request->file('mobile_image'), 'uploads/home-slides/mobile', null, null, null, true);
        }

        HomeSlide::create($data);

        return redirect()->route('home-slides.index', $this->redirectParams($request))
            ->with('success', 'Home slide created successfully.');
    }

    public function update(Request $request, HomeSlide $homeSlide)
    {
        $data = $this->validateSlide($request);
        $data['status'] = $request->boolean('status');

        if ($request->hasFile('desktop_image')) {
            $data['desktop_image'] = ImageHelper::uploadImage($request->file('desktop_image'), 'uploads/home-slides/desktop', $homeSlide->desktop_image, null, null, true);
        } elseif ($request->boolean('remove_desktop_image')) {
            ImageHelper::deleteImage($homeSlide->desktop_image);
            $data['desktop_image'] = null;
        }

        if ($request->hasFile('mobile_image')) {
            $data['mobile_image'] = ImageHelper::uploadImage($request->file('mobile_image'), 'uploads/home-slides/mobile', $homeSlide->mobile_image, null, null, true);
        } elseif ($request->boolean('remove_mobile_image')) {
            ImageHelper::deleteImage($homeSlide->mobile_image);
            $data['mobile_image'] = null;
        }

        $homeSlide->update($data);

        return redirect()->route('home-slides.index', $this->redirectParams($request))
            ->with('success', 'Home slide updated successfully.');
    }

    public function destroy(Request $request, HomeSlide $homeSlide)
    {
        ImageHelper::deleteImage($homeSlide->desktop_image);
        ImageHelper::deleteImage($homeSlide->mobile_image);
        $homeSlide->delete();

        return redirect()->route('home-slides.index', $this->redirectParams($request))
            ->with('success', 'Home slide deleted successfully.');
    }

    protected function validateSlide(Request $request): array
    {
        $request->validate([
            'title'         => 'nullable|string|max:255',
            'offer_text'    => 'nullable|string|max:255',
            'details'       => 'nullable|string',
            'button_text'   => 'nullable|string|max:100',
            'button_url'    => 'nullable|string|max:500',
            'sort_order'    => 'nullable|integer|min:0',
            'desktop_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'mobile_image'  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'store_ids'     => 'nullable|array',
            'store_ids.*'   => 'integer|exists:stores,id',
        ]);

        $data = $request->only(['title', 'offer_text', 'details', 'button_text', 'button_url', 'sort_order']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $storeIds = array_values(array_filter(array_map('intval', (array) $request->input('store_ids', []))));
        $data['store_ids'] = !empty($storeIds) ? $storeIds : null;

        return $data;
    }

    protected function redirectParams(Request $request): array
    {
        return array_filter([
            'tab' => 'slides',
            'store_id' => $request->input('filter_store_id'),
        ], fn ($v) => $v !== null && $v !== '');
    }
}
