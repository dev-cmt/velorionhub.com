@if($products->count() > 0)
    <div class="live-search-results-wrapper">
        <h6 class="popular-title p-2 text-muted small fw-bold mb-0">Products Found ({{ $products->count() }})</h6>

        @foreach($products as $p)
            <a href="{{ route('product.show', $p->slug) }}"
               class="search-result-item-link text-decoration-none text-dark d-block border-bottom">

                <div class="search-item d-flex align-items-center p-2 rounded hover-bg-light">

                    <div class="flex-shrink-0">
                        <img class="object-fit-cover rounded"
                             src="{{ $p->main_image ? asset($p->main_image) : asset('images/no-image.jpg') }}"
                             alt="{{ $p->name }}"
                             width="50"
                             height="50"
                             style="object-fit: cover;">
                    </div>

                    <div class="search-item-info ms-3 flex-grow-1">
                        <div class="name fw-semibold small text-truncate" style="max-width: 260px;">{{ $p->name }}</div>
                        <div class="price text-success small fw-bold">
                            TK {{ number_format($p->sale_price, 2) }}
                            @if(floatval($p->regular_price) > floatval($p->sale_price))
                                <del class="text-muted fw-normal ms-1">TK {{ number_format($p->regular_price, 2) }}</del>
                            @endif
                        </div>
                    </div>

                </div>
            </a>
        @endforeach

        <div class="p-2 text-center bg-light">
            <a href="{{ route('shop', ['search' => $query ?? '']) }}" class="small text-primary fw-semibold text-decoration-none">
                View all results <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
@else
    <div class="p-4 text-center text-muted small">
        <i class="fa-solid fa-magnifying-glass d-block mb-2 fs-4 opacity-50"></i> No products found
    </div>
@endif
