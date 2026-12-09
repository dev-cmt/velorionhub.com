<?php

namespace App\Services\Frontend;

use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HomeSlide;
use App\Models\Media;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use App\Models\PromotionBanner;
use App\Models\Setting;
use App\Models\Store;
use App\Models\Tag;
use App\Services\SearchTermService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrimaryService
{
    public function getHomeData(): array
    {
        $storeId = app()->bound('currentStore') && app('currentStore') ? (int) app('currentStore')->id : null;

        $products = Product::with(['media', 'category'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->active()
            ->get();

        $slides = HomeSlide::query()
            ->forStore($storeId)
            ->where('status', true)
            ->whereNotNull('desktop_image')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $promotionBanners = PromotionBanner::query()
            ->forStore($storeId)
            ->where('status', true)
            ->whereNotNull('image')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $page = Page::with(['seo', 'activeSections'])->where('slug', 'home')->first();
        $categories = Category::with('media')->where('is_home', true)->where('status', true)->take(8)->get();

        return [
            'products' => $products,
            'hot_deals' => $products->take(10),
            'slides' => $slides,
            'promotionBanners' => $promotionBanners,
            'page' => $page,
            'categories' => $categories,
            'best_sellers' => $products->shuffle()->take(10),
            'new_arrivals' => Product::with(['media', 'category'])->withCount('reviews')->withAvg('reviews', 'rating')->active()->latest()->take(10)->get(),
            'top_rated' => $products->sortByDesc('reviews_avg_rating')->take(3),
            'special_offers' => $products->filter(fn ($p) => $p->sale_price < $p->regular_price)->take(3),
            'column_bestsellers' => $products->shuffle()->take(3),
            'brands' => Brand::where('status', true)->orderBy('sort_order')->get(),
            'latest_posts' => BlogPost::with('author')->where('status', 'published')->latest()->take(10)->get(),
        ];
    }

    public function getShopData(Request $request): array
    {
        $query = Product::with('media')->withCount('reviews')->withAvg('reviews', 'rating')->active();

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->filled('brand')) {
            $brand = Brand::where('slug', $request->brand)->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }

        if ($request->filled('search')) {
            SearchTermService::record($request->search);
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('min_price')) {
            $query->where('sale_price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('sale_price', '<=', $request->max_price);
        }

        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low_high':
                $query->orderBy('sale_price', 'asc');
                break;
            case 'price_high_low':
                $query->orderBy('sale_price', 'desc');
                break;
            case 'rating':
                $query->orderByDesc('reviews_avg_rating');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $limit = (int) $request->get('limit', 20);
        if (!in_array($limit, [5, 10, 15, 20, 50], true)) {
            $limit = 20;
        }

        return [
            'products' => $query->paginate($limit)->withQueryString(),
            'categories' => Category::where('status', true)->whereNull('parent_id')->with('children')->get(),
            'brands' => Brand::where('status', true)->get(),
            'page' => Page::with(['seo', 'activeSections'])->where('slug', 'shop')->first(),
            'latest_products' => Product::with('media')->active()->latest()->take(5)->get(),
        ];
    }

    public function searchProducts(string $query, int $limit = 5)
    {
        return Product::query()
            ->active()
            ->where(function ($productsQuery) use ($query) {
                $productsQuery->where('name', 'like', '%' . $query . '%')
                    ->orWhere('sku', 'like', '%' . $query . '%');
            })
            ->orderBy('name')
            ->take($limit)
            ->get();
    }

    public function getProductDetails(string $slug): array
    {
        $product = Product::with('media', 'brand', 'category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('slug', $slug)
            ->firstOrFail();

        $related_products = Product::with('media', 'brand', 'category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(10)
            ->get();

        return compact('product', 'related_products');
    }

    public function getPageBySlug(string $slug)
    {
        return Page::with(['seo', 'activeSections'])->where('slug', $slug)->first();
    }

    public function getCatalogData(): array
    {
        return [
            'categories' => Category::with('media')->where('status', true)->whereNull('parent_id')->withCount('product')->get(),
            'page' => Page::with('seo')->where('slug', 'catalog')->first(),
        ];
    }

    public function getCatalogShowData(string $slug): array
    {
        $category = Category::with('children.media')->withCount('product')->where('slug', $slug)->firstOrFail();
        $categories = $category->children;
        foreach ($categories as $child) {
            $child->loadCount('product');
        }

        return compact('category', 'categories');
    }

    public function getBlogData(Request $request): array
    {
        $query = BlogPost::with(['category', 'author', 'media'])->published()->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('tag')) {
            $query->whereHas('tags', fn ($q) => $q->where('slug', $request->tag));
        }

        return [
            'blog' => $query->paginate(10),
            'page' => Page::with('seo')->where('slug', 'blog')->first(),
            'blog_categories' => Category::whereHas('blogPosts')->get(),
            'latest_posts' => BlogPost::published()->latest()->take(5)->get(),
            'blog_tags' => Tag::whereHas('blogPosts')->get(),
        ];
    }

    public function getBlogDetails(string $slug)
    {
        return BlogPost::with('author', 'category', 'tags')->where('slug', $slug)->firstOrFail();
    }

    public function submitReview(Request $request, string $productSlug): void
    {
        $product = Product::where('slug', $productSlug)->orWhere('id', $productSlug)->firstOrFail();

        $review = ProductReview::create([
            'product_id' => $product->id,
            'store_id' => $request->input('store_id') ?: optional(Store::where('status', 1)->first())->id,
            'user_id' => Auth::id(),
            'name' => $request->name,
            'email' => $request->email,
            'rating' => $request->rating,
            'comment' => $request->text,
            'status' => 0,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file && $file->isValid()) {
                    $size = $file->getSize();
                    $mime = $file->getMimeType();
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/reviews'), $filename);

                    Media::create([
                        'name' => $filename,
                        'path' => 'uploads/reviews/' . $filename,
                        'model_type' => ProductReview::class,
                        'model_id' => $review->id,
                        'type' => Media::getTypeFromMime($mime),
                        'size' => $size,
                        'user_id' => Auth::id(),
                    ]);
                }
            }
        }
    }

    public function createOrder(Request $request, $cart): Order
    {
        $threshold = floatval(config('cart.free_shipping_threshold', 250));
        $subtotal = floatval($cart->getSubTotal());
        $shippingCost = 0;

        $settings = Setting::first();
        if ($settings && $settings->shipping_active && $subtotal < $threshold) {
            $shippingCost = floatval($request->input('shipping_method', 0));
        }

        $total = $subtotal + $shippingCost;

        $order = Order::create([
            'invoice_no' => 'INV-' . strtoupper(uniqid()),
            'source' => 'web',
            'customer_name' => $request->full_name,
            'customer_phone' => $request->phone,
            'customer_address' => $request->address,
            'sub_total' => $subtotal,
            'shipping_cost' => $shippingCost,
            'discount' => 0,
            'total' => $total,
            'paid' => 0,
            'due' => $total,
            'payment_method' => 3,
            'payment_status' => 0,
            'status' => 0,
            'notes' => $request->note,
            'customer_id' => Auth::id(),
        ]);

        foreach ($cart->getContent() as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->associatedModel->id ?? $item->id,
                'sku' => $item->id,
                'quantity' => $item->quantity,
                'purchase_price' => 0,
                'sale_price' => $item->price,
                'attributes' => $item->attributes->toArray() ?? [],
            ]);
        }

        return $order;
    }

    public function getOrderForConfirm($invoice = null)
    {
        if ($invoice) {
            return Order::where('invoice_no', $invoice)->with('items.product')->firstOrFail();
        }

        return Order::where('id', session()->get('order_id'))->with('items.product')->firstOrFail();
    }

    public function findProductById($id)
    {
        return Product::with('category', 'brand')->findOrFail($id);
    }

    public function findProductForCart($id)
    {
        return Product::with('category', 'variants.variantItems.attribute', 'variants.variantItems.attributeItem')
            ->find($id);
    }

    public function resolveVariant($product, $attributeIds)
    {
        if (empty($attributeIds) || !is_array($attributeIds) || !$product) {
            return null;
        }

        $attributeIds = collect($attributeIds)->map(fn ($id) => (int) $id)->sort()->values()->all();

        $variants = $product->relationLoaded('variants')
            ? $product->variants
            : ProductVariant::where('product_id', $product->id)
                ->with('variantItems.attribute', 'variantItems.attributeItem')
                ->get();

        return $variants->first(function ($variant) use ($attributeIds) {
            $ids = collect($variant->variantItems ?? [])
                ->pluck('attribute_item_id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            return $ids === $attributeIds;
        });
    }

    public function getProductVariantsPayload($productId): ?array
    {
        $product = $this->findProductForCart($productId);
        if (!$product) {
            return null;
        }

        $attributeGroups = [];
        foreach ($product->variants as $variant) {
            foreach ($variant->variantItems as $vi) {
                if (!$vi->attribute || !$vi->attributeItem) {
                    continue;
                }
                $attrName = $vi->attribute->name;
                if (!isset($attributeGroups[$attrName])) {
                    $attributeGroups[$attrName] = ['name' => $attrName, 'items' => []];
                }
                if (!collect($attributeGroups[$attrName]['items'])->contains('id', $vi->attributeItem->id)) {
                    $attributeGroups[$attrName]['items'][] = [
                        'id' => $vi->attributeItem->id,
                        'name' => $vi->attributeItem->name,
                    ];
                }
            }
        }

        return [
            'success' => true,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'has_variant' => $product->has_variant,
            'attribute_groups' => array_values($attributeGroups),
            'variants' => $product->variants->map(function ($v) {
                return [
                    'id' => $v->id,
                    'sku' => $v->variant_sku,
                    'price' => floatval($v->variant_price),
                    'stock' => $v->variant_stock,
                    'attr_ids' => $v->variantItems->pluck('attribute_item_id')->map(fn ($id) => (int) $id)->sort()->values()->all(),
                ];
            }),
        ];
    }
}
