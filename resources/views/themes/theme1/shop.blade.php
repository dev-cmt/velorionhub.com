<x-frontend-layout :title="'Shop'" :breadcrumbs="$breadcrumbs" :seotags="$seotags">
    @push('css')
        <style>
            .shop-page{font-family:system-ui,-apple-system,sans-serif;color:#111827}
            .shop-heading{font-size:clamp(1.5rem,2.5vw,2rem);font-weight:700;margin:0}
            .shop-toolbar{min-height:58px;border-bottom:1px solid #e5e7eb;margin-bottom:8px}
            .shop-toolbar form{margin:0}
            .shop-toolbar .form-select{width:auto;min-width:175px;border:0;background-color:transparent;box-shadow:none;font-size:.875rem}
            .shop-check{font-size:.85rem;font-weight:600;white-space:nowrap}
            .shop-view-toggle{display:flex;gap:3px;background:#f1f3f5;padding:3px;border-radius:5px}
            .shop-view-toggle button{border:0;border-radius:4px;background:transparent;padding:7px 12px;font-size:.85rem;color:#334155}
            .shop-view-toggle button.active{background:#111;color:#fff}
            .shop-sidebar{padding:0 20px 0 0}
            .shop-filter-group{padding:12px 0 20px;border-bottom:1px solid #e5e7eb}
            .shop-filter-group:last-child{border-bottom:0}
            .shop-filter-title{font-size:1rem;font-weight:700;margin:0 0 12px}
            .shop-filter-link,.shop-filter-option{display:flex;align-items:center;gap:9px;color:#64748b;text-decoration:none;font-size:.875rem;padding:5px 0}
            .shop-filter-link:hover,.shop-filter-link.active{color:#111827;font-weight:600}
            .shop-filter-option input{width:16px;height:16px;margin:0;accent-color:#111}
            .shop-price-form .form-control{height:38px;text-align:center}
            .shop-price-form .btn{height:38px;background:#111;color:#fff;font-size:.8rem;font-weight:700}
            #shopProductGrid{--bs-gutter-x:0;--bs-gutter-y:0;border-top:1px solid #d8dadd;border-left:1px solid #d8dadd}
            #shopProductGrid .product-col{padding:0;flex:0 0 25%;max-width:25%}
            #shopProductGrid .prod-card{border-width:0 1px 1px 0;border-color:#d8dadd}
            #shopProductGrid.shop-list{display:block}
            #shopProductGrid.shop-list .product-col{width:100%;max-width:100%;padding:0}
            #shopProductGrid.shop-list .prod-card{min-height:220px;display:grid;grid-template-columns:175px minmax(0,1fr);grid-template-rows:1fr;border:1px solid #e5e7eb}
            #shopProductGrid.shop-list .prod-card>a{grid-row:1;grid-column:1;align-self:stretch;padding:12px 0 12px 18px}
            #shopProductGrid.shop-list .prod-thumb{height:100%;aspect-ratio:auto}
            #shopProductGrid.shop-list .prod-thumb img{padding:0;object-fit:contain}
            #shopProductGrid.shop-list .prod-body{grid-column:2;min-width:0;display:grid;grid-template-columns:minmax(0,1fr) 160px;align-items:center;gap:18px;padding:20px 20px 20px 22px}
            #shopProductGrid.shop-list .prod-info{min-width:0}
            #shopProductGrid.shop-list .prod-name{height:auto;max-height:none;-webkit-line-clamp:unset;font-size:1rem;font-weight:600;color:#111827}
            #shopProductGrid.shop-list .prod-price{margin-top:42px;font-size:1.05rem}
            #shopProductGrid.shop-list .btn-sel{width:160px;margin:0;padding:10px 6px;font-size:.65rem}
            @media(max-width:1199px){#shopProductGrid .product-col{flex-basis:33.333%;max-width:33.333%}}
            @media(max-width:767px){.shop-sidebar{padding:0 12px}.shop-toolbar{gap:12px;padding-bottom:12px}.shop-toolbar-controls{width:100%;justify-content:space-between!important}.shop-toolbar .form-select{min-width:145px}#shopProductGrid .product-col{flex-basis:50%;max-width:50%}#shopProductGrid.shop-list .prod-card{min-height:170px;grid-template-columns:115px minmax(0,1fr)}#shopProductGrid.shop-list .prod-card>a{padding:10px 0 10px 10px}#shopProductGrid.shop-list .prod-body{display:flex;align-items:flex-start;flex-direction:column;justify-content:center;gap:10px;padding:12px}#shopProductGrid.shop-list .prod-price{margin-top:10px}#shopProductGrid.shop-list .btn-sel{width:100%;margin:0}}
        </style>
    @endpush

    @php
        $selectedCategory = ($categories ?? collect())->firstWhere('slug', request('category'));
        $shopTitle = request('search') ?: ($selectedCategory->name ?? 'Shop');
        $shopCount = method_exists($products, 'total') ? $products->total() : $products->count();
        $sortOptions = ['latest' => 'Sort by latest', 'price_low_high' => 'Price: low to high', 'price_high_low' => 'Price: high to low'];
    @endphp

    <div class="container my-4 shop-page">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h1 class="shop-heading">{{ $shopTitle }}</h1>
            @if($shopTitle !== 'Shop')
                <div class="small text-muted"><a class="text-decoration-none text-muted" href="{{ route('home') }}">Home</a><span class="mx-2">&gt;</span>{{ $shopTitle }}</div>
            @endif
        </div>

        <div class="shop-toolbar d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">Showing all {{ $shopCount }} results</span>
            <form method="GET" action="{{ route('shop') }}" id="shopControls" class="shop-toolbar-controls d-flex align-items-center flex-wrap gap-3">
                @foreach(request()->except(['page','sort','on_sale']) as $key => $value)
                    @if(is_scalar($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
                @endforeach
                <label class="shop-check d-flex align-items-center gap-2"><input type="checkbox" name="on_sale" value="1" {{ request('on_sale') ? 'checked' : '' }} onchange="this.form.submit()"> Show only products on sale</label>
                <span class="text-muted d-none d-md-inline">|</span>
                <label class="small text-muted d-flex align-items-center gap-1">Sort:
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        @foreach($sortOptions as $value => $label)<option value="{{ $value }}" {{ request('sort', 'latest') === $value ? 'selected' : '' }}>{{ $label }}</option>@endforeach
                    </select>
                </label>
                <span class="text-muted d-none d-md-inline">|</span>
                <div class="shop-view-toggle" aria-label="Product view">
                    <button type="button" class="active" data-shop-view="grid"><i class="fa-solid fa-grip me-1"></i> Grid</button>
                    <button type="button" data-shop-view="list"><i class="fa-solid fa-list me-1"></i> List</button>
                </div>
            </form>
        </div>

        <div class="row g-0">
            <aside class="col-12 col-md-3 shop-sidebar">
                <div class="shop-filter-group">
                    <h2 class="shop-filter-title">Categories</h2>
                    <a class="shop-filter-link {{ !request('category') ? 'active' : '' }}" href="{{ route('shop', request()->except(['category','page'])) }}">All categories</a>
                    @foreach($categories as $category)
                        <a class="shop-filter-link {{ request('category') === $category->slug ? 'active' : '' }}" href="{{ route('shop', array_merge(request()->except('page'), ['category'=>$category->slug])) }}">{{ $category->name }}</a>
                        @foreach($category->children ?? [] as $child)
                            <a class="shop-filter-link ps-3 {{ request('category') === $child->slug ? 'active' : '' }}" href="{{ route('shop', array_merge(request()->except('page'), ['category'=>$child->slug])) }}">{{ $child->name }}</a>
                        @endforeach
                    @endforeach
                </div>

                @if(($brands ?? collect())->isNotEmpty())
                    <div class="shop-filter-group">
                        <h2 class="shop-filter-title">Brands</h2>
                        @foreach($brands as $brand)
                            <a class="shop-filter-link {{ request('brand') === $brand->slug ? 'active' : '' }}" href="{{ route('shop', array_merge(request()->except('page'), ['brand'=>$brand->slug])) }}">{{ $brand->name }}</a>
                        @endforeach
                    </div>
                @endif

                <div class="shop-filter-group">
                    <h2 class="shop-filter-title">Price</h2>
                    @foreach([[0,100],[100,200],[200,500],[500,null]] as [$min,$max])
                        @php($rangeLabel = $max ? $min.'৳ - '.$max.'৳' : $min.'৳ +')
                        <a class="shop-filter-link" href="{{ route('shop', array_merge(request()->except('page'), array_filter(['min_price'=>$min ?: null,'max_price'=>$max]))) }}"><span class="border rounded" style="width:16px;height:16px"></span>{{ $rangeLabel }}</a>
                    @endforeach
                    <form method="GET" action="{{ route('shop') }}" class="shop-price-form mt-3">
                        @foreach(request()->except(['page','min_price','max_price']) as $key=>$value)@if(is_scalar($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif @endforeach
                        <div class="d-flex align-items-center gap-2 mb-2"><input type="number" class="form-control" name="min_price" placeholder="Min" value="{{ request('min_price') }}"><span>–</span><input type="number" class="form-control" name="max_price" placeholder="Max" value="{{ request('max_price') }}"></div>
                        <button class="btn w-100" type="submit">FILTER</button>
                    </form>
                </div>
                @if(request()->hasAny(['category','brand','min_price','max_price','search','sort','on_sale']))
                    <a href="{{ route('shop') }}" class="btn btn-sm btn-outline-secondary w-100 mb-3">Reset filters</a>
                @endif
            </aside>

            <section class="col-12 col-md-9">
                <div id="shopProductGrid" class="row">
                    @forelse($products as $product)
                        <div class="col-6 col-md-4 product-col">@include($filePath . '.partials.product-item', ['product' => $product])</div>
                    @empty
                        <div class="col-12 text-center py-5"><h2 class="h5 fw-bold">No products found</h2><p class="text-muted">We couldn't find any products matching your criteria.</p><a href="{{ route('shop') }}" class="btn btn-dark px-4">View all products</a></div>
                    @endforelse
                </div>
                <div class="d-flex justify-content-center mt-4" id="paginationContainer">{!! $products->appends(request()->query())->links('pagination::bootstrap-5') !!}</div>
            </section>
        </div>
    </div>

    @if(isset($page) && $page && $page->activeSections->isNotEmpty())
        @foreach($page->activeSections as $section)
            {!! app(\App\Services\PageBuilder::class)->renderSection($section) !!}
        @endforeach
    @endif

    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const grid = document.getElementById('shopProductGrid');
                document.querySelectorAll('[data-shop-view]').forEach(function (button) {
                    button.addEventListener('click', function () {
                        const list = button.dataset.shopView === 'list';
                        grid.classList.toggle('shop-list', list);
                        document.querySelectorAll('[data-shop-view]').forEach(item => item.classList.toggle('active', item === button));
                    });
                });
            });
        </script>
    @endpush
</x-frontend-layout>
