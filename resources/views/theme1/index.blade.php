@php
    $dealProducts = ($special_offers ?? collect())->isNotEmpty()
        ? $special_offers
        : ($hot_deals ?? collect())->filter(fn($p) => floatval($p->sale_price) < floatval($p->regular_price));
    $newArrivalChunks = ($new_arrivals ?? collect())->chunk(2);
    $recentProducts = $best_sellers ?? collect();
@endphp

<x-frontend-layout title="Home Page" :breadcrumbs="$breadcrumbs" :seotags="$seotags">
    @if($settings && $settings->is_slider)
        @include($filePath . '.partials.slider')
    @else
        @include($filePath . '.partials.hero')
    @endif

    <section class="container my-5">
        @php
            $hasCategoryProducts = false;
        @endphp

        @foreach ($categories as $category)
            @php
                $catProducts = $category->product()->active()->take(8)->get();
            @endphp
            @if ($catProducts->isNotEmpty())
                @php $hasCategoryProducts = true; @endphp
                <div class="sec-head mt-4" data-aos="fade-up">
                    <h2>{{ $category->name }}</h2>
                </div>
                <div class="row g-3">
                    @foreach ($catProducts as $product)
                        <div class="col-6 col-md-4 col-lg-3 product-col" data-aos="fade-up">
                            @include($filePath . '.partials.product-item', ['product' => $product])
                        </div>
                    @endforeach
                </div>
                <div class="browse-w my-3 text-center">
                    <a href="{{ route('shop', ['category' => $category->slug]) }}" class="btn-br">
                        Browse All {{ $category->name }} <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            @endif
        @endforeach

        @if(!$hasCategoryProducts && ($products ?? collect())->isNotEmpty())
            <div class="sec-head mt-4" data-aos="fade-up">
                <h2>Featured Products</h2>
            </div>
            <div class="row g-3">
                @foreach ($products->take(12) as $product)
                    <div class="col-6 col-md-4 col-lg-3 product-col" data-aos="fade-up">
                        @include($filePath . '.partials.product-item', ['product' => $product])
                    </div>
                @endforeach
            </div>
        @endif

        @if(($new_arrivals ?? collect())->isNotEmpty())
            <div class="sec-head mt-5" data-aos="fade-up">
                <h2>New Arrivals</h2>
            </div>
            <div class="row g-3">
                @foreach ($new_arrivals->take(8) as $product)
                    <div class="col-6 col-md-4 col-lg-3 product-col" data-aos="fade-up">
                        @include($filePath . '.partials.product-item', ['product' => $product])
                    </div>
                @endforeach
            </div>
        @endif

        @if(($best_sellers ?? collect())->isNotEmpty())
            <div class="sec-head mt-5" data-aos="fade-up">
                <h2>Best Sellers</h2>
            </div>
            <div class="row g-3">
                @foreach ($best_sellers->take(8) as $product)
                    <div class="col-6 col-md-4 col-lg-3 product-col" data-aos="fade-up">
                        @include($filePath . '.partials.product-item', ['product' => $product])
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Dynamic sections appended by Page Builder (for the 'home' page) --}}
    @if(isset($page) && $page && $page->activeSections->isNotEmpty())
        @foreach($page->activeSections as $section)
            {!! app(\App\Services\PageBuilder::class)->renderSection($section) !!}
        @endforeach
    @endif
</x-frontend-layout>
