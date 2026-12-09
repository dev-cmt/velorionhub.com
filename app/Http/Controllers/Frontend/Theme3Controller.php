<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Traits\SeoTrait;
use App\Services\Frontend\PrimaryService;
use App\Services\Frontend\ThemeService;
use Illuminate\Http\Request;

class Theme3Controller extends Controller
{
    use SeoTrait;

    protected $filePath;
    protected $dataService;

    public function __construct()
    {
        $this->filePath = config('theme.getTheme.file_path') ?? 'themes.theme3';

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

        $breadcrumbs = $this->generateBreadcrumbJsonLd([
            ['name' => 'Home', 'url' => url('/')],
        ]);

        return view($this->filePath . '.index', array_merge($data, compact('seotags', 'breadcrumbs')));
    }

    public function shop(Request $request)
    {
        $data = $this->dataService->getShopData($request);
        $seotags = $this->applySeo($data['page'] ?? null, 'Shop - ' . config('app.name'));

        $breadcrumbs = $this->generateBreadcrumbJsonLd([
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Shop', 'url' => route('shop')],
        ]);

        return view($this->filePath . '.shop', array_merge($data, compact('seotags', 'breadcrumbs')));
    }

    public function productShow($slug)
    {
        $data = $this->dataService->getProductDetails($slug);
        $seotags = $this->applySeo($data['product']);

        $breadcrumbs = $this->generateBreadcrumbJsonLd([
            ['name' => 'Home', 'url' => url('/')],
        ]);

        return view($this->filePath . '.product-details', array_merge($data, compact('seotags', 'breadcrumbs')));
    }

    public function checkout()
    {
        return $this->renderStaticPage('checkout', 'Checkout', 'checkout');
    }

    public function cart()
    {
        return $this->renderStaticPage('cart', 'Cart', 'cart');
    }

    public function wishlist()
    {
        return $this->renderStaticPage('wishlist', 'Wishlist', 'wishlist');
    }

    public function compare()
    {
        return $this->renderStaticPage('compare', 'Compare', 'compare');
    }

    protected function renderStaticPage(string $slug, string $label, string $view)
    {
        $page = $this->dataService->getPageBySlug($slug);
        $seotags = $this->applySeo($page, "{$label} - " . config('app.name'));

        $breadcrumbs = $this->generateBreadcrumbJsonLd([
            ['name' => 'Home', 'url' => url('/')],
        ]);

        return view($this->filePath . '.' . $view, compact('seotags', 'breadcrumbs', 'page'));
    }

}
