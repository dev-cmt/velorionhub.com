<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Traits\SeoTrait;
use App\Services\Frontend\PrimaryService;
use App\Services\Frontend\ThemeService;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Theme2Controller extends Controller
{
    use SeoTrait;

    protected $filePath;
    protected $dataService;

    public function __construct()
    {
        $this->filePath = config('theme.getTheme.file_path') ?? 'themes.theme2';

        $store = app()->bound('currentStore') ? app('currentStore') : null;
        $usePrimary = !config('theme.is_remote', false)
            && class_exists(PrimaryService::class)
            && (!$store || (int) $store->is_main === 1);

        $this->dataService = $usePrimary ? app(PrimaryService::class) : app(ThemeService::class);
    }

    public function index()
    {
        $data = $this->dataService->getHomeData();
        $seotags = $this->applySeo($data['page'] ?? null);

        $breadcrumb_list = [
            ['name' => 'Home', 'url' => url('/')],
        ];
        $breadcrumbs = $this->generateBreadcrumbJsonLd($breadcrumb_list);

        return view($this->filePath . '.index', array_merge($data, compact('seotags', 'breadcrumbs', 'breadcrumb_list')));
    }

    public function shop(Request $request)
    {
        $data = $this->dataService->getShopData($request);
        $seotags = $this->applySeo($data['page'] ?? null, 'Shop - ' . config('app.name'));

        $breadcrumb_list = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Shop', 'url' => route('shop')],
        ];
        $breadcrumbs = $this->generateBreadcrumbJsonLd($breadcrumb_list);

        return view($this->filePath . '.shop', array_merge($data, compact('seotags', 'breadcrumbs', 'breadcrumb_list')));
    }

    public function productShow($slug)
    {
        $data = $this->dataService->getProductDetails($slug);
        $product = $data['product'];
        $seotags = $this->applySeo($product);

        $breadcrumb_list = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Shop', 'url' => route('shop')],
            ['name' => $product->name, 'url' => route('product.show', $product->slug)],
        ];
        $breadcrumbs = $this->generateBreadcrumbJsonLd($breadcrumb_list);

        return view($this->filePath . '.product-details', array_merge($data, compact('seotags', 'breadcrumbs', 'breadcrumb_list')));
    }

    public function checkout()
    {
        return $this->renderStaticPage('checkout', 'Checkout', 'checkout', route('checkout'));
    }

    public function cart()
    {
        return $this->renderStaticPage('cart', 'Cart', 'cart', route('cart'));
    }

    public function wishlist()
    {
        return $this->renderStaticPage('wishlist', 'Wishlist', 'wishlist', route('wishlist'));
    }

    public function compare()
    {
        return $this->renderStaticPage('compare', 'Compare', 'compare', route('compare'));
    }

    public function blog(Request $request)
    {
        $data = $this->dataService->getBlogData($request);
        $seotags = $this->applySeo($data['page'] ?? null, 'Blog - ' . config('app.name'));

        $breadcrumb_list = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Blog', 'url' => route('blog')],
        ];
        $breadcrumbs = $this->generateBreadcrumbJsonLd($breadcrumb_list);

        return view($this->filePath . '.blog', array_merge($data, compact('seotags', 'breadcrumbs', 'breadcrumb_list')));
    }

    public function subscribe(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        return back()->with('success', 'Thank you for subscribing!');
    }

    public function blogShow($slug)
    {
        $post = $this->dataService->getBlogDetails($slug);
        $seotags = $this->applySeo($post);
        $jsonld = $this->generateArticleJsonLd($post);

        $breadcrumb_list = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Blog', 'url' => route('blog')],
            ['name' => $post->title, 'url' => url()->current()],
        ];
        $breadcrumbs = $this->generateBreadcrumbJsonLd($breadcrumb_list);

        return view($this->filePath . '.blog-details', compact('seotags', 'breadcrumbs', 'breadcrumb_list', 'post', 'jsonld'));
    }

    public function catalog()
    {
        $data = $this->dataService->getCatalogData();
        $seotags = $this->applySeo($data['page'] ?? null, 'Catalog - ' . config('app.name'));

        $breadcrumb_list = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Catalog', 'url' => route('catalog')],
        ];
        $breadcrumbs = $this->generateBreadcrumbJsonLd($breadcrumb_list);

        return view($this->filePath . '.catalog', [
            'categories' => $data['categories'],
            'seotags' => $seotags,
            'breadcrumbs' => $breadcrumbs,
            'breadcrumb_list' => $breadcrumb_list,
        ]);
    }

    public function catalogShow($slug)
    {
        $data = $this->dataService->getCatalogShowData($slug);
        $category = $data['category'];
        $categories = $data['categories'];

        if ($categories->count() > 0) {
            $seotags = $this->applySeo($category, $category->name . ' - Catalog - ' . config('app.name'));

            $breadcrumb_list = [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Catalog', 'url' => route('catalog')],
                ['name' => $category->name, 'url' => route('catalog.show', $category->slug)],
            ];
            $breadcrumbs = $this->generateBreadcrumbJsonLd($breadcrumb_list);

            return view($this->filePath . '.catalog', compact('categories', 'seotags', 'breadcrumbs', 'breadcrumb_list', 'category'));
        }

        return redirect()->route('shop', ['category' => $category->slug]);
    }

    public function storeReview(Request $request, $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'text' => 'required|string|max:1000',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $this->dataService->submitReview($request, (string) $product);

        return redirect()->back()->with('success', 'Your review has been submitted and is waiting for approval.');
    }

    public function placeOrder(Request $request)
    {
        $cart = Cart::session(Auth::id() ?? session()->getId());
        if ($cart->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $order = $this->dataService->createOrder($request, $cart);
        $cart->clear();

        return redirect()->route('order.confirm', ['invoice' => $order->invoice_no]);
    }

    public function orderConfirm($invoice = null)
    {
        $order = $this->dataService->getOrderForConfirm($invoice);
        $breadcrumb_list = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Order Confirmation', 'url' => route('order.confirm', ['invoice' => $order->invoice_no])],
        ];
        $breadcrumbs = $this->generateBreadcrumbJsonLd($breadcrumb_list);

        return view($this->filePath . '.order-confirm', compact('order', 'breadcrumbs', 'breadcrumb_list'));
    }

    public function addWishlist(Request $request)
    {
        if (!$request->has('id')) {
            return Cart::session((Auth::id() ?? session()->getId()) . '_wishlist')->getTotalQuantity();
        }

        $product = $this->dataService->findProductById($request->id);
        $cart = Cart::session((Auth::id() ?? session()->getId()) . '_wishlist');

        if ($cart->get($product->id)) {
            $cart->remove($product->id);
            return response()->json([
                'success' => true,
                'action' => 'removed',
                'message' => 'Removed from wishlist successfully',
                'count' => $cart->getTotalQuantity(),
            ]);
        }

        $cart->add([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->sale_price,
            'quantity' => 1,
            'attributes' => [
                'image' => $product->main_image ? asset($product->main_image) : asset('images/no-image.jpg'),
                'url' => route('product.show', $product->slug),
                'stock' => ($product->current_stock ?? $product->total_stock ?? 0) > 0 ? 'In Stock' : 'Out of Stock',
            ],
        ]);

        return response()->json([
            'success' => true,
            'action' => 'added',
            'message' => 'Added to wishlist successfully',
            'count' => $cart->getTotalQuantity(),
        ]);
    }

    public function removeWishlist($id)
    {
        $cart = Cart::session((Auth::id() ?? session()->getId()) . '_wishlist');
        $cart->remove($id);

        return response()->json([
            'success' => true,
            'message' => 'Item removed from wishlist.',
            'count' => $cart->getTotalQuantity(),
        ]);
    }

    public function addCompare(Request $request)
    {
        if (!$request->has('id')) {
            return Cart::session((Auth::id() ?? session()->getId()) . '_compare')->getTotalQuantity();
        }

        $product = $this->dataService->findProductById($request->id);
        $cart = Cart::session((Auth::id() ?? session()->getId()) . '_compare');

        if ($cart->get($product->id)) {
            $cart->remove($product->id);
            return response()->json([
                'success' => true,
                'action' => 'removed',
                'message' => 'Removed from compare list successfully',
                'count' => $cart->getTotalQuantity(),
            ]);
        }

        $cart->add([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->sale_price,
            'quantity' => 1,
            'attributes' => [
                'image' => $product->main_image ? asset($product->main_image) : asset('images/no-image.jpg'),
                'url' => route('product.show', $product->slug),
                'stock' => ($product->current_stock ?? $product->total_stock ?? 0) > 0 ? 'In Stock' : 'Out of Stock',
                'sku' => $product->sku ?? 'N/A',
                'category' => $product->category->name ?? 'Uncategorized',
                'brand' => $product->brand->name ?? 'No Brand',
                'description' => $product->short_description ?? 'No description',
            ],
        ]);

        return response()->json([
            'success' => true,
            'action' => 'added',
            'message' => 'Added to compare list successfully',
            'count' => $cart->getTotalQuantity(),
        ]);
    }

    public function removeCompare($id)
    {
        $cart = Cart::session((Auth::id() ?? session()->getId()) . '_compare');
        $cart->remove($id);

        return response()->json([
            'success' => true,
            'message' => 'Item removed from compare list.',
            'count' => $cart->getTotalQuantity(),
        ]);
    }

    public function clearCompare()
    {
        $cart = Cart::session((Auth::id() ?? session()->getId()) . '_compare');
        $cart->clear();

        return response()->json([
            'success' => true,
            'message' => 'Compare list cleared.',
            'count' => 0,
        ]);
    }

    public function aboutUs()
    {
        return $this->renderStaticPage('about-us', 'About Us', 'about-us', route('about.us'));
    }

    public function contacts()
    {
        return $this->renderStaticPage('contacts', 'Contact Us', 'contacts', route('contacts'));
    }

    public function trackOrder()
    {
        return $this->renderStaticPage('track-order', 'Track Order', 'track-order', route('track.order'));
    }

    public function faq()
    {
        return $this->renderStaticPage('faq', 'FAQ', 'faq', route('faq'));
    }

    protected function renderStaticPage(string $slug, string $label, string $view, string $url)
    {
        $page = $this->dataService->getPageBySlug($slug);
        $seotags = $this->applySeo($page, "{$label} - " . config('app.name'));

        $breadcrumb_list = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => $label, 'url' => $url],
        ];
        $breadcrumbs = $this->generateBreadcrumbJsonLd($breadcrumb_list);

        return view($this->filePath . '.' . $view, compact('seotags', 'breadcrumbs', 'breadcrumb_list', 'page'));
    }

}
