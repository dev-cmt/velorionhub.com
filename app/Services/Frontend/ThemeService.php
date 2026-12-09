<?php

namespace App\Services\Frontend;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class ThemeService
{
    protected string $masterUrl;
    protected int $storeId;

    public function __construct()
    {
        $store = app()->bound('currentStore') ? app('currentStore') : null;
        $this->masterUrl = rtrim((string) config('theme.master_url', ''), '/');
        $this->storeId = (int) (config('theme.store_id') ?: ($store?->id ?? 1));
    }

    /**
     * Fetch JSON array from the Master Store API.
     */
    protected function apiGet(string $endpoint, array $query = []): array
    {
        if ($this->masterUrl === '') {
            return [];
        }

        try {
            $response = Http::timeout(15)
                ->acceptJson()
                ->get($this->masterUrl . '/' . ltrim($endpoint, '/'), $query);

            if ($response->successful()) {
                return $response->json() ?? [];
            }
        } catch (\Throwable $e) {
            // Return empty fallback if API is temporarily unreachable
        }

        return [];
    }

    /**
     * Convert API array items into stdClass objects so Blade views work the same as Eloquent models.
     */
    protected function toCollection(array $items): Collection
    {
        return collect($items)->map(fn ($item) => $this->normalizeItem($item));
    }

    protected function normalizeItem($item)
    {
        $obj = json_decode(json_encode($item));
        if (!is_object($obj)) {
            return $obj;
        }

        foreach (['media', 'variants', 'variantItems', 'children', 'activeSections'] as $rel) {
            if (isset($obj->{$rel}) && is_array($obj->{$rel})) {
                $obj->{$rel} = collect($obj->{$rel})->map(fn ($child) => $this->normalizeItem($child));
            } elseif (!isset($obj->{$rel}) && in_array($rel, ['media', 'variants', 'children', 'activeSections'], true)) {
                $obj->{$rel} = collect();
            }
        }

        if (!isset($obj->total_stock)) {
            $obj->total_stock = (int) ($obj->stock ?? 0);
        }

        return $obj;
    }

    public function getHomeData(): array
    {
        $productsRes = $this->apiGet("api/v1/app/products/{$this->storeId}");
        $categoriesRes = $this->apiGet("api/v1/app/categories/{$this->storeId}", ['is_home' => 1]);
        $slidersRes = $this->apiGet("api/v1/app/sliders/{$this->storeId}");
        $bannersRes = $this->apiGet("api/v1/app/banners/{$this->storeId}");
        $pageRes = $this->apiGet("api/v1/app/page/{$this->storeId}/home");

        $products = $this->toCollection($productsRes['data'] ?? []);
        $categories = $this->toCollection($categoriesRes['data'] ?? []);
        $slides = $this->toCollection($slidersRes['data'] ?? []);
        $promotionBanners = $this->toCollection($bannersRes['data'] ?? []);
        $page = isset($pageRes['data']) ? $this->normalizeItem($pageRes['data']) : null;

        return [
            'products' => $products,
            'hot_deals' => $products->take(10),
            'slides' => $slides,
            'promotionBanners' => $promotionBanners,
            'page' => $page,
            'categories' => $categories->take(8),
            'best_sellers' => $products->shuffle()->take(10),
            'new_arrivals' => $products->sortByDesc('id')->take(10)->values(),
            'top_rated' => $products->sortByDesc('reviews_avg_rating')->take(3)->values(),
            'special_offers' => $products->filter(fn ($p) => ($p->sale_price ?? 0) < ($p->regular_price ?? 0))->take(3)->values(),
            'column_bestsellers' => $products->shuffle()->take(3),
            'brands' => collect(),
            'latest_posts' => collect(),
        ];
    }

    public function getShopData(Request $request): array
    {
        $limit = (int) $request->get('limit', 20);
        if (!in_array($limit, [5, 10, 15, 20, 50], true)) {
            $limit = 20;
        }

        $params = [
            'per_page' => $limit,
            'page' => (int) $request->get('page', 1),
        ];
        if ($request->filled('search')) {
            $params['search'] = $request->search;
        }
        if ($request->filled('category_id')) {
            $params['category_id'] = $request->category_id;
        }

        $productsRes = $this->apiGet("api/v1/app/products/{$this->storeId}", $params);
        $categoriesRes = $this->apiGet("api/v1/app/categories/{$this->storeId}");
        $pageRes = $this->apiGet("api/v1/app/page/{$this->storeId}/shop");

        $items = $this->toCollection($productsRes['data'] ?? []);
        $pagination = $productsRes['pagination'] ?? [];
        $total = (int) ($pagination['total'] ?? $items->count());
        $currentPage = (int) ($pagination['current_page'] ?? $request->get('page', 1));

        $products = (new LengthAwarePaginator($items, $total, $limit, $currentPage, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]));

        return [
            'products' => $products,
            'categories' => $this->toCollection($categoriesRes['data'] ?? []),
            'brands' => collect(),
            'page' => isset($pageRes['data']) ? $this->normalizeItem($pageRes['data']) : null,
            'latest_products' => $items->take(5),
        ];
    }

    public function searchProducts(string $query, int $limit = 5): Collection
    {
        $res = $this->apiGet("api/v1/app/products/{$this->storeId}", [
            'search' => $query,
            'per_page' => $limit,
        ]);

        return $this->toCollection($res['data'] ?? [])->take($limit);
    }

    public function getProductDetails(string $slug): array
    {
        $res = $this->apiGet("api/v1/app/products/{$this->storeId}");
        $products = $this->toCollection($res['data'] ?? []);
        $product = $products->firstWhere('slug', $slug);

        abort_if(!$product, 404);

        $related_products = $products
            ->where('category_id', $product->category_id ?? null)
            ->where('id', '!=', $product->id)
            ->take(10)
            ->values();

        return compact('product', 'related_products');
    }

    public function getPageBySlug(string $slug)
    {
        $res = $this->apiGet("api/v1/app/page/{$this->storeId}/{$slug}");
        return isset($res['data']) ? $this->normalizeItem($res['data']) : null;
    }

    public function getCatalogData(): array
    {
        $categoriesRes = $this->apiGet("api/v1/app/categories/{$this->storeId}");
        $pageRes = $this->apiGet("api/v1/app/page/{$this->storeId}/catalog");

        return [
            'categories' => $this->toCollection($categoriesRes['data'] ?? []),
            'page' => isset($pageRes['data']) ? $this->normalizeItem($pageRes['data']) : null,
        ];
    }

    public function getCatalogShowData(string $slug): array
    {
        $categoriesRes = $this->apiGet("api/v1/app/categories/{$this->storeId}");
        $categories = $this->toCollection($categoriesRes['data'] ?? []);
        $category = $categories->firstWhere('slug', $slug);

        abort_if(!$category, 404);

        return [
            'category' => $category,
            'categories' => $category->children ?? collect(),
        ];
    }

    public function getBlogData(Request $request): array
    {
        $page = $this->getPageBySlug('blog');

        return [
            'blog' => new LengthAwarePaginator(collect(), 0, 10, 1, ['path' => $request->url()]),
            'page' => $page,
            'blog_categories' => collect(),
            'latest_posts' => collect(),
            'blog_tags' => collect(),
        ];
    }

    public function getBlogDetails(string $slug)
    {
        abort(404);
    }

    public function submitReview(Request $request, string $productSlug): void
    {
        if ($this->masterUrl === '') {
            return;
        }

        Http::timeout(15)->acceptJson()->post($this->masterUrl . '/api/v1/review/create', [
            'store_id' => $this->storeId,
            'product_slug' => $productSlug,
            'name' => $request->name,
            'email' => $request->email,
            'rating' => $request->rating,
            'comment' => $request->text,
        ]);
    }

    public function createOrder(Request $request, $cart)
    {
        $items = [];
        foreach ($cart->getContent() as $item) {
            $items[] = [
                'product_id' => $item->associatedModel->id ?? $item->id,
                'sku' => $item->id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'attributes' => $item->attributes->toArray() ?? [],
            ];
        }

        $payload = [
            'store_id' => $this->storeId,
            'customer_name' => $request->full_name,
            'customer_phone' => $request->phone,
            'customer_address' => $request->address,
            'shipping_cost' => floatval($request->input('shipping_method', 0)),
            'notes' => $request->note,
            'items' => $items,
        ];

        $response = $this->masterUrl !== ''
            ? Http::timeout(20)->acceptJson()->post($this->masterUrl . '/api/v1/order/create', $payload)
            : null;

        $data = $response && $response->successful() ? ($response->json('data') ?? $response->json()) : [];
        $order = $this->normalizeItem(array_merge([
            'id' => $data['id'] ?? 0,
            'invoice_no' => $data['invoice_no'] ?? ('INV-' . strtoupper(uniqid())),
            'customer_name' => $request->full_name,
            'customer_phone' => $request->phone,
            'customer_address' => $request->address,
            'total' => $cart->getSubTotal(),
            'items' => $items,
        ], is_array($data) ? $data : []));

        session()->put('last_remote_order', $order);

        return $order;
    }

    public function getOrderForConfirm($invoice = null)
    {
        $order = session()->get('last_remote_order');
        abort_if(!$order, 404);

        return $order;
    }

    public function findProductById($id)
    {
        $res = $this->apiGet("api/v1/app/products/{$this->storeId}");
        $product = $this->toCollection($res['data'] ?? [])->firstWhere('id', (int) $id);
        abort_if(!$product, 404);

        return $product;
    }

    public function findProductForCart($id)
    {
        $res = $this->apiGet("api/v1/app/products/{$this->storeId}");
        return $this->toCollection($res['data'] ?? [])->firstWhere('id', (int) $id);
    }

    public function resolveVariant($product, $attributeIds)
    {
        if (empty($attributeIds) || !is_array($attributeIds) || !$product || empty($product->variants)) {
            return null;
        }

        $attributeIds = collect($attributeIds)->map(fn ($id) => (int) $id)->sort()->values()->all();

        return collect($product->variants)->first(function ($variant) use ($attributeIds) {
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
        foreach ($product->attributes ?? $product->choice_attributes ?? [] as $attr) {
            $attributeGroups[] = [
                'name' => $attr->attribute_name ?? 'Option',
                'items' => collect($attr->values ?? [])->map(fn ($val) => [
                    'id' => $val->id ?? null,
                    'name' => $val->name ?? '',
                ])->all(),
            ];
        }

        return [
            'success' => true,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'has_variant' => (bool) ($product->has_variant ?? false),
            'attribute_groups' => $attributeGroups,
            'variants' => collect($product->variants ?? [])->map(function ($v) {
                return [
                    'id' => $v->id,
                    'sku' => $v->variant_sku ?? $v->item_code ?? '',
                    'price' => floatval($v->variant_price ?? $v->price ?? 0),
                    'stock' => (int) ($v->variant_stock ?? 0),
                    'attr_ids' => collect($v->variantItems ?? [])->pluck('attribute_item_id')->map(fn ($id) => (int) $id)->sort()->values()->all(),
                ];
            })->values(),
        ];
    }
}
