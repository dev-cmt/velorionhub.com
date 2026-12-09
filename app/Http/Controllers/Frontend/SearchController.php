<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Frontend\PrimaryService;
use App\Services\Frontend\ThemeService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected $filePath;
    protected $dataService;

    public function __construct()
    {
        $this->filePath = config('theme.getTheme.file_path') ?? 'themes.primary';

        $store = app()->bound('currentStore') ? app('currentStore') : null;
        $usePrimary = !config('theme.is_remote', false)
            && class_exists(PrimaryService::class)
            && (!$store || (int) $store->is_main === 1);

        $this->dataService = $usePrimary ? app(PrimaryService::class) : app(ThemeService::class);
    }

    public function suggestions(Request $request)
    {
        $query = trim((string) $request->input('query', $request->input('search', '')));
        if (mb_strlen($query) < 2) {
            return response('');
        }

        $products = $this->dataService->searchProducts($query, 5);

        return response()->view($this->filePath . '.partials.search-suggestions', [
            'products' => $products,
            'query' => $query,
        ]);
    }
}
