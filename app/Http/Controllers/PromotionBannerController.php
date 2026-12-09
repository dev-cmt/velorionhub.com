<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\PromotionBanner;
use Illuminate\Http\Request;

class PromotionBannerController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('home-slides.index', array_merge($request->query(), ['tab' => 'banners']));
    }

    public function store(Request $request)
    {
        $data = $this->validateBanner($request);
        $data['status'] = $request->boolean('status', true);

        if ($request->hasFile('image')) {
            $data['image'] = ImageHelper::uploadImage($request->file('image'), 'uploads/promotion-banners', null, null, null, true);
        }

        PromotionBanner::create($data);

        return redirect()->route('home-slides.index', $this->redirectParams($request))
            ->with('success', 'Promotion banner created successfully.');
    }

    public function update(Request $request, PromotionBanner $promotionBanner)
    {
        $data = $this->validateBanner($request);
        $data['status'] = $request->boolean('status');

        if ($request->hasFile('image')) {
            $data['image'] = ImageHelper::uploadImage($request->file('image'), 'uploads/promotion-banners', $promotionBanner->image, null, null, true);
        } elseif ($request->boolean('remove_image')) {
            ImageHelper::deleteImage($promotionBanner->image);
            $data['image'] = null;
        }

        $promotionBanner->update($data);

        return redirect()->route('home-slides.index', $this->redirectParams($request))
            ->with('success', 'Promotion banner updated successfully.');
    }

    public function destroy(Request $request, PromotionBanner $promotionBanner)
    {
        ImageHelper::deleteImage($promotionBanner->image);
        $promotionBanner->delete();

        return redirect()->route('home-slides.index', $this->redirectParams($request))
            ->with('success', 'Promotion banner deleted successfully.');
    }

    protected function validateBanner(Request $request): array
    {
        $request->validate([
            'title'       => 'nullable|string|max:255',
            'price'       => 'nullable|numeric|min:0',
            'details'     => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'url'         => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'store_ids'   => 'nullable|array',
            'store_ids.*' => 'integer|exists:stores,id',
        ]);

        $data = $request->only(['title', 'price', 'details', 'button_text', 'url', 'sort_order']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $storeIds = array_values(array_filter(array_map('intval', (array) $request->input('store_ids', []))));
        $data['store_ids'] = !empty($storeIds) ? $storeIds : null;

        return $data;
    }

    protected function redirectParams(Request $request): array
    {
        return array_filter([
            'tab' => 'banners',
            'store_id' => $request->input('filter_store_id'),
        ], fn ($v) => $v !== null && $v !== '');
    }
}
