<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeItem;
use App\Models\Category;
use App\Models\Customer;
use App\Models\HomeSlide;
use App\Models\Media;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\PromotionBanner;
use App\Models\Setting;
use App\Models\ShippingClass;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AppController extends Controller
{
    /**
     * Image URL Output Setting:
     * true  => Returns full absolute URL (e.g., "http://domain.com/uploads/products/xyz.webp")
     * false => Returns only database relative file path (e.g., "uploads/products/xyz.webp")
     */
    protected bool $useFullImageUrl = false;

    /**
     * Format image path according to $useFullImageUrl setting.
     */
    private function formatImageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        // If it's already an external URL
        if (Str::startsWith($path, ['http://', 'https://'])) {
            if (!$this->useFullImageUrl) {
                $appUrl = rtrim(config('app.url'), '/');
                if (Str::startsWith($path, $appUrl)) {
                    return ltrim(substr($path, strlen($appUrl)), '/');
                }
            }
            return $path;
        }

        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');

        return $this->useFullImageUrl ? asset($cleanPath) : $cleanPath;
    }

    /*--------------------------------------------------------------------------
     | Helper: validate that a store exists
     *-------------------------------------------------------------------------*/
    private function resolveStore(int $storeId)
    {
        $store = Store::find($storeId);

        if (!$store) {
            return response()->json([
                'success' => false,
                'message' => 'Store not found.',
            ], 404);
        }

        return $store;
    }

    /*--------------------------------------------------------------------------
     | 1. Store-Wise Data  –  GET /api/v1/app/store/{store_id}
     *-------------------------------------------------------------------------*/
    public function storeData(int $storeId)
    {
        $store = Store::find($storeId);

        if (!$store) {
            return response()->json([
                'success' => false,
                'message' => 'Store not found.',
            ], 404);
        }

        $setting = Setting::first();

        if ($store->logo) {
            $store->logo = $this->formatImageUrl($store->logo);
        }

        $favicon = $store->favicon ?? ($setting->favicon ?? null);
        $store->favicon = $favicon ? $this->formatImageUrl($favicon) : null;

        // Aliases and client compatibility fields
        $store->type           = $store->store_type ?? 'Custom Ecommerce';
        $store->invoice_prefix = $store->prefix ?? $store->code;
        $store->contact_person = $store->owner_name ?? null;
        $store->base_url       = $store->base_url ?? $store->website ?? null;

        // Social links from setting or store
        $social = [];
        if (!empty($store->social_links)) {
            $social = is_array($store->social_links) ? $store->social_links : (json_decode($store->social_links, true) ?? []);
        } elseif ($setting && !empty($setting->social_links)) {
            $social = is_array($setting->social_links) ? $setting->social_links : (json_decode($setting->social_links, true) ?? []);
        }

        $store->facebook  = $social['facebook'] ?? null;
        $store->instagram = $social['instagram'] ?? null;
        $store->youtube   = $social['youtube'] ?? null;
        $store->tiktok    = $social['tiktok'] ?? null;
        $store->twitter   = $social['twitter'] ?? null;
        $store->linkedin  = $social['linkedin'] ?? null;
        $store->social_links = $social;

        // Analytics & Tracking
        $store->fb_pixels = $store->fb_pixels ?? ($setting && $setting->fb_pixel ? ['pixel_id' => $setting->fb_pixel] : null);
        $store->google_trackings = $store->google_trackings ?? ($setting && ($setting->gtm_head || $setting->gtm_body) ? [
            'gtm_head' => $setting->gtm_head,
            'gtm_body' => $setting->gtm_body,
        ] : null);

        $store->copyright_text = $store->copyright_text ?? ($setting->copyright_text ?? null);

        return response()->json([
            'success' => true,
            'data'    => $store,
        ]);
    }

    /*--------------------------------------------------------------------------
     | 2. Products (store-filtered)  –  GET /api/v1/app/products/{store_id}
     |
     |   Query params:
     |     category_id  – filter by category
     |     search       – search by name / SKU
     |     status       – 0 | 1  (default 1)
     |     per_page     – items per page (default 20)
     *-------------------------------------------------------------------------*/
    public function products(Request $request, int $storeId)
    {
        $storeResult = $this->resolveStore($storeId);
        if ($storeResult instanceof JsonResponse) return $storeResult;

        $query = Product::with([
            'category',
            'media',
            'variants.variantItems.attributeItem.attribute',
            'stores',
        ])
        ->where(function ($q) use ($storeId) {
            $q->whereHas('stores', fn($sq) => $sq->where('stores.id', $storeId));
            if (Schema::hasColumn('products', 'store_ids')) {
                $q->orWhereJsonContains('store_ids', $storeId)
                  ->orWhereJsonContains('store_ids', (string) $storeId);
            }
        })
        ->where('status', (bool) $request->input('status', 1));

        if ($request->filled('category_id')) {
            $catId = (int) $request->category_id;
            $query->where('category_id', $catId);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $query->orderBy('id', 'desc');

        if ($request->filled('per_page')) {
            $perPage = (int) $request->input('per_page', 20);
            $paginated = $query->paginate($perPage);
            $paginated->getCollection()->transform(fn($p) => $this->formatProduct($p));

            return response()->json([
                'success' => true,
                'data'    => $paginated->items(),
                'pagination' => [
                    'current_page' => $paginated->currentPage(),
                    'last_page'    => $paginated->lastPage(),
                    'per_page'     => $paginated->perPage(),
                    'total'        => $paginated->total(),
                ],
            ]);
        }

        $products = $query->get()->transform(fn($p) => $this->formatProduct($p));

        return response()->json([
            'success' => true,
            'data'    => $products,
        ]);
    }

    public function productDescription($product_id)
    {
        $product = Product::find($product_id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'description' => [
                'id'          => $product->id,
                'name'        => $product->name,
                'description' => $product->description,
            ],
        ]);
    }

    /**
     * Format a product with resolved attribute groups,
     * gallery images, hover images, and variant transformations.
     */
    private function formatProduct($product)
    {
        // Category resolution
        $cat = $product->category;
        $product->setRelation('get_category', $cat);
        $product->setAttribute('category', $cat);
        $product->setAttribute('categories', $cat ? collect([$cat]) : collect());
        $product->setAttribute('category_ids', $product->category_id ? [$product->category_id] : []);

        // Store IDs
        $storeIds = $product->relationLoaded('stores') ? $product->stores->pluck('id')->values()->all() : [];
        $product->setAttribute('store_ids', $storeIds);

        // Images
        $product->image = $this->formatImageUrl($product->main_image);
        $product->hover_image = $this->formatImageUrl($product->hover_image);

        // Media Gallery
        $gallery = [];
        if ($product->relationLoaded('media') && $product->media->isNotEmpty()) {
            $gallery = $product->media->map(fn($m) => $this->formatImageUrl($m->path))->filter()->values()->all();
        }
        $product->image_gallery = $gallery;

        // Resolved attributes from variants
        $product->attributes = $this->resolveAttributes($product);
        $product->choice_attributes = $product->attributes;

        // Format variants
        if ($product->relationLoaded('variants') && $product->variants->isNotEmpty()) {
            $product->variants->transform(function ($variant) use ($product) {
                // Find variant image from variant items if available
                $variantItemImage = null;
                if ($variant->relationLoaded('variantItems')) {
                    $itemWithImage = $variant->variantItems->first(fn($vi) => !empty($vi->image));
                    if ($itemWithImage) {
                        $variantItemImage = $itemWithImage->image;
                    }
                }

                $formattedImage = $variantItemImage
                    ? $this->formatImageUrl($variantItemImage)
                    : $product->image;

                $variant->image         = $formattedImage;
                $variant->variant_image = $formattedImage;
                $variant->item_code     = $variant->variant_sku;
                $variant->price         = $variant->variant_price;

                return $variant;
            });
            $product->setRelation('get_product_attributes', $product->variants);
        } else {
            $product->setRelation('get_product_attributes', collect());
        }

        return $product;
    }

    /**
     * Resolve attribute groups (name + values) for a product
     * by inspecting its variants and variant items.
     */
    private function resolveAttributes($product): array
    {
        $variants = $product->relationLoaded('variants') ? $product->variants : $product->variants()->with('variantItems.attributeItem.attribute')->get();

        if (!$variants || $variants->isEmpty()) {
            return [];
        }

        $grouped = [];

        foreach ($variants as $variant) {
            foreach ($variant->variantItems as $vItem) {
                $attrItem = $vItem->attributeItem;
                if (!$attrItem) continue;

                $attr = $attrItem->attribute;
                $attrId = $attr ? $attr->id : $attrItem->attribute_id;
                $attrName = $attr ? $attr->name : 'Attribute';

                if (!isset($grouped[$attrId])) {
                    $grouped[$attrId] = [
                        'attribute_id'   => $attrId,
                        'attribute_name' => $attrName,
                        'has_image'      => !empty($vItem->image),
                        'values'         => [],
                    ];
                }

                $itemValId = $attrItem->id;
                $alreadyExists = collect($grouped[$attrId]['values'])->contains('id', $itemValId);
                if (!$alreadyExists) {
                    $grouped[$attrId]['values'][] = [
                        'id'    => $itemValId,
                        'name'  => $attrItem->name,
                        'image' => $vItem->image ? $this->formatImageUrl($vItem->image) : null,
                    ];
                }
            }
        }

        return array_values($grouped);
    }

    /*--------------------------------------------------------------------------
     | 3. Categories (store-filtered)  –  GET /api/v1/app/categories/{store_id}
     |
     |   Query params:
     |     parent_id    – 0 = root, or a specific ID
     |     is_menu      – 1/0
     |     is_home      – 1/0
     |     is_section   – 1/0
     |     is_footer    – 1/0
     *-------------------------------------------------------------------------*/
    public function categories(Request $request, int $storeId)
    {
        $storeResult = $this->resolveStore($storeId);
        if ($storeResult instanceof JsonResponse) return $storeResult;

        $query = Category::with(['children.media', 'media'])
            ->where('status', true)
            ->where(function ($q) use ($storeId) {
                $q->whereJsonContains('store_ids', $storeId)
                  ->orWhereJsonContains('store_ids', (string) $storeId)
                  ->orWhereNull('store_ids');
            });

        // Optional boolean flag filters
        foreach (['is_menu', 'is_home', 'is_section', 'is_footer'] as $flag) {
            if ($request->filled($flag)) {
                $query->where($flag, (bool) $request->input($flag));
            }
        }

        // Root or child filter
        if ($request->filled('parent_id')) {
            $parentId = (int) $request->parent_id;
            $query->where('parent_id', $parentId === 0 ? null : $parentId);
        } else {
            $query->whereNull('parent_id'); // root categories by default
        }

        $categories = $query->select(
            'id', 'store_ids', 'parent_id', 'name', 'slug',
            'is_menu', 'is_home', 'is_section', 'is_footer', 'status'
        )->get();

        $categories->each(function ($cat) {
            $media = $cat->relationLoaded('media') ? $cat->media->first() : $cat->media()->ordered()->first();
            $path = $media ? $media->path : ($cat->getRawOriginal('image') ?? null);
            $cat->image = $this->formatImageUrl($path);
            $cat->makeHidden('media');

            if ($cat->children) {
                $cat->children->each(function ($child) {
                    $childMedia = $child->relationLoaded('media') ? $child->media->first() : $child->media()->ordered()->first();
                    $childPath = $childMedia ? $childMedia->path : ($child->getRawOriginal('image') ?? null);
                    $child->image = $this->formatImageUrl($childPath);
                    $child->makeHidden('media');
                });
            }
        });

        return response()->json([
            'success' => true,
            'data'    => $categories,
        ]);
    }

    /*--------------------------------------------------------------------------
     | 4. Sliders (store-filtered)  –  GET /api/v1/app/sliders/{store_id}
     *-------------------------------------------------------------------------*/
    public function sliders(int $storeId)
    {
        $storeResult = $this->resolveStore($storeId);
        if ($storeResult instanceof JsonResponse) return $storeResult;

        $query = HomeSlide::where('status', true);

        if (Schema::hasColumn('home_slides', 'store_ids')) {
            $query->where(function ($q) use ($storeId) {
                $q->whereJsonContains('store_ids', $storeId)
                  ->orWhereJsonContains('store_ids', (string) $storeId)
                  ->orWhereNull('store_ids');
            });
        }

        $sliders = $query->select(
                'id', 'desktop_image', 'mobile_image',
                'offer_text', 'title', 'details',
                'button_text', 'button_url', 'sort_order'
            )
            ->orderBy('sort_order')
            ->get()
            ->transform(function ($slide) {
                $slide->desktop_image = $this->formatImageUrl($slide->desktop_image);
                $slide->mobile_image  = $this->formatImageUrl($slide->mobile_image);
                return $slide;
            });

        return response()->json([
            'success' => true,
            'data'    => $sliders,
        ]);
    }

    /*--------------------------------------------------------------------------
     | 4b. Promotion Banners (store-filtered) – GET /api/v1/app/banners/{store_id}
     *-------------------------------------------------------------------------*/
    public function banners(int $storeId)
    {
        $storeResult = $this->resolveStore($storeId);
        if ($storeResult instanceof JsonResponse) return $storeResult;

        $query = PromotionBanner::where('status', true);

        if (Schema::hasColumn('promotion_banners', 'store_ids')) {
            $query->forStore($storeId);
        }

        $banners = $query->select(
                'id', 'image', 'title', 'price',
                'details', 'button_text', 'url', 'sort_order'
            )
            ->orderBy('sort_order')
            ->get()
            ->transform(function ($banner) {
                $banner->image = $this->formatImageUrl($banner->image);
                return $banner;
            });

        return response()->json([
            'success' => true,
            'data'    => $banners,
        ]);
    }

    /*--------------------------------------------------------------------------
     | 5. Reviews (store-filtered) - GET /api/v1/app/reviews/{store_id}
     *-------------------------------------------------------------------------*/
    public function reviews(int $storeId)
    {
        $storeResult = $this->resolveStore($storeId);
        if ($storeResult instanceof JsonResponse) return $storeResult;

        $reviews = ProductReview::with(['product:id,name,main_image', 'media'])
            ->where('store_id', $storeId)
            ->where('status', 1)
            ->latest()
            ->get()
            ->transform(function ($review) {
                $images = $review->media ? $review->media->map(fn($m) => $this->formatImageUrl($m->path))->filter()->values()->all() : [];
                $review->images = $images;
                $review->image = $images[0] ?? null;
                $review->summary = $review->comment;

                if ($review->product) {
                    $review->product->main_image = $this->formatImageUrl($review->product->main_image);
                    $review->get_product = $review->product;
                }

                $review->makeHidden('media');
                return $review;
            });

        return response()->json([
            'success' => true,
            'data'    => $reviews,
        ]);
    }

    /*--------------------------------------------------------------------------
     | 6. Shipping Methods  –  GET /api/v1/app/shipping-methods/{store_id?}
     *-------------------------------------------------------------------------*/
    public function shippingMethods(Request $request, ?int $storeId = null)
    {
        $targetStoreId = $storeId ?? ($request->filled('store_id') ? (int) $request->store_id : null);

        if ($targetStoreId !== null) {
            $storeResult = $this->resolveStore($targetStoreId);
            if ($storeResult instanceof JsonResponse) {
                return $storeResult;
            }
        }

        $methods = [];
        $classes = ShippingClass::where('status', 1)->get();
        $setting = Setting::first();

        // Standard / Global rates from settings
        if ($setting) {
            $methods[] = [
                'id'       => 1,
                'store_id' => $targetStoreId,
                'type'     => 'inside_dhaka',
                'name'     => 'Inside Dhaka',
                'amount'   => floatval($setting->shipping_inside ?? 60),
                'status'   => 1,
            ];
            $methods[] = [
                'id'       => 2,
                'store_id' => $targetStoreId,
                'type'     => 'outside_dhaka',
                'name'     => 'Outside Dhaka',
                'amount'   => floatval($setting->shipping_outside ?? 120),
                'status'   => 1,
            ];
        }

        // Additional rates from ShippingClasses
        foreach ($classes as $idx => $sc) {
            $methods[] = [
                'id'       => 100 + $sc->id,
                'store_id' => $targetStoreId,
                'type'     => Str::slug($sc->name) . '_inside',
                'name'     => $sc->name . ' (Inside Dhaka)',
                'amount'   => floatval($sc->inside_rate),
                'status'   => 1,
            ];
            $methods[] = [
                'id'       => 200 + $sc->id,
                'store_id' => $targetStoreId,
                'type'     => Str::slug($sc->name) . '_outside',
                'name'     => $sc->name . ' (Outside Dhaka)',
                'amount'   => floatval($sc->outside_rate),
                'status'   => 1,
            ];
        }

        if ($request->filled('type')) {
            $type = $request->type;
            $methods = array_values(array_filter($methods, fn($m) => $m['type'] === $type));
        }

        return response()->json([
            'success' => true,
            'data'    => $methods,
        ]);
    }

    /*--------------------------------------------------------------------------
     | 7. Pages (store-filtered & global)  –  GET /api/v1/app/pages/{store_id}
     *-------------------------------------------------------------------------*/
    public function pages(Request $request, int $storeId)
    {
        $storeResult = $this->resolveStore($storeId);
        if ($storeResult instanceof JsonResponse) return $storeResult;

        $query = Page::where('status', (int) $request->input('status', 1));

        if (Schema::hasColumn('pages', 'store_id')) {
            $query->where(function ($q) use ($storeId) {
                $q->where('store_id', $storeId)->orWhereNull('store_id');
            });
        }

        $pages = $query->select('id', 'title', 'slug', 'content', 'status', 'created_at', 'updated_at')
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $pages,
        ]);
    }

    /*--------------------------------------------------------------------------
     | 8. Single Page Details  –  GET /api/v1/app/page/{store_id}/{slug}
     *-------------------------------------------------------------------------*/
    public function page(Request $request, int $storeId, string $slug)
    {
        $storeResult = $this->resolveStore($storeId);
        if ($storeResult instanceof JsonResponse) return $storeResult;

        $query = Page::where('status', 1)->where('slug', $slug);

        if (Schema::hasColumn('pages', 'store_id')) {
            $query->where(function ($q) use ($storeId) {
                $q->where('store_id', $storeId)->orWhereNull('store_id');
            })->orderByRaw('store_id IS NULL ASC');
        }

        $page = $query->select('id', 'title', 'slug', 'content', 'status', 'created_at', 'updated_at')->first();

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $page,
        ]);
    }
}
