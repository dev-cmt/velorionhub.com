<x-frontend-layout title="Shopping Cart" :breadcrumbs="$breadcrumbs" :seotags="$seotags">
    @push('css')
        <style>
            .cart-table {
                width: 100%;
                border-collapse: collapse;
            }
            .cart-table th {
                padding: 12px;
                background-color: #f8fafc;
                border-bottom: 2px solid #e2e8f0;
                font-weight: 600;
                font-size: 0.9rem;
            }
            .cart-table td {
                padding: 16px 12px;
                vertical-align: middle;
                border-bottom: 1px solid #e2e8f0;
            }
            .cart-img-box {
                width: 65px;
                height: 65px;
                border-radius: 6px;
                overflow: hidden;
                border: 1px solid #e2e8f0;
                flex-shrink: 0;
            }
            .cart-img-box img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .wg-quantity {
                display: inline-flex;
                align-items: center;
                border: 1px solid #cbd5e1;
                border-radius: 4px;
                overflow: hidden;
                height: 36px;
            }
            .btn-quantity {
                width: 32px;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #f1f5f9;
                cursor: pointer;
                user-select: none;
                font-size: 13px;
            }
            .btn-quantity:hover {
                background: #e2e8f0;
            }
            .quantity-product-cart {
                width: 40px;
                text-align: center;
                border: none;
                background: transparent;
                font-weight: 600;
                font-size: 14px;
                outline: none;
            }
            .remove-btn {
                color: #ef4444;
                cursor: pointer;
                font-size: 18px;
            }
            .remove-btn:hover {
                color: #dc2626;
            }
            .cart-bottom-card {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 24px;
            }
        </style>
    @endpush

    <!-- Breadcrumbs -->
    <div class="container my-3">
        <ul class="breadcrumb mb-0 py-2">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Cart</li>
        </ul>
    </div>

    <!-- Shopping Cart Container -->
    <div class="container my-4">
        @php
            $cart = \Cart::session(Auth::id() ?? session()->getId());
            $items = $cart->getContent()->sortBy('id');
        @endphp

        @if($items->count() > 0)
            @php
                $threshold = floatval(config('cart.free_shipping_threshold', 250));
                $cartSubtotal = floatval($cart->getSubTotal());
                $currencySign = $settings->currency_symbol ?? '৳';
            @endphp

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border p-3 p-md-4 shadow-sm">
                        <h5 class="fw-bold mb-3 border-bottom pb-2">Cart Items ({{ $items->count() }})</h5>
                        <div class="table-responsive">
                            <table class="cart-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end">Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        @php
                                            $product = $item->associatedModel;
                                            $mainImage = $product && $product->main_image ? asset($product->main_image) : ($item->attributes->image ?? asset('images/no-image.jpg'));
                                            $productUrl = $product ? route('product.show', $product->slug) : '#';
                                        @endphp
                                        <tr class="tf-cart-item" data-id="{{ $item->id }}">
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <a href="{{ $productUrl }}" class="cart-img-box">
                                                        <img src="{{ $mainImage }}" alt="{{ $item->name }}">
                                                    </a>
                                                    <div>
                                                        <a href="{{ $productUrl }}" class="text-decoration-none text-dark fw-semibold small d-block">
                                                            {{ $item->name }}
                                                        </a>
                                                        @if(!empty($item->attributes->attributes))
                                                            <div class="small text-muted">
                                                                @foreach($item->attributes->attributes as $k => $v)
                                                                    <span>{{ ucfirst($k) }}: {{ $v }}</span>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="small fw-semibold">{{ $currencySign }} {{ number_format($item->price, 2) }}</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="wg-quantity">
                                                    <span class="btn-quantity btn-decrease-cart">
                                                        <i class="fa-solid fa-minus"></i>
                                                    </span>
                                                    <input class="quantity-product-cart" type="text" value="{{ $item->quantity }}" data-id="{{ $item->id }}" readonly>
                                                    <span class="btn-quantity btn-increase-cart">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-end fw-bold small">
                                                {{ $currencySign }} {{ number_format($item->price * $item->quantity, 2) }}
                                            </td>
                                            <td class="text-center">
                                                <span class="remove-btn remove-cart-item" data-id="{{ $item->id }}" title="Remove item">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <a href="{{ route('shop') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fa-solid fa-arrow-left me-1"></i> Continue Shopping
                            </a>
                            <button type="button" class="btn btn-outline-danger btn-sm" id="btnCartClear">
                                <i class="fa-solid fa-trash me-1"></i> Clear Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Summary Card -->
                <div class="col-lg-4">
                    <div class="cart-bottom-card shadow-sm">
                        <h5 class="fw-bold mb-3 border-bottom pb-2">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal:</span>
                            <span class="fw-bold">{{ $currencySign }} {{ number_format($cartSubtotal, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-top pt-2">
                            <span class="fs-5 fw-bold">Total:</span>
                            <span class="fs-5 fw-bold text-danger">{{ $currencySign }} {{ number_format($cart->getTotal(), 2) }}</span>
                        </div>

                        <a href="{{ route('checkout') }}" class="btn btn-dark w-100 py-3 fw-bold text-uppercase">
                            Proceed to Checkout <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5 my-5">
                <i class="fa-solid fa-basket-shopping text-secondary mb-3" style="font-size: 4rem;"></i>
                <h3 class="fw-bold mb-2">Your shopping cart is empty</h3>
                <p class="text-muted mb-4">You have no items in your cart. Start browsing our shop to add items.</p>
                <a href="{{ route('shop') }}" class="btn btn-dark px-4 py-2">Return to Shop</a>
            </div>
        @endif
    </div>

    @push('js')
        <script>
            $(document).ready(function() {
                $('.btn-increase-cart').click(function() {
                    let input = $(this).siblings('.quantity-product-cart');
                    let val = parseInt(input.val()) + 1;
                    input.val(val).trigger('change');
                });

                $('.btn-decrease-cart').click(function() {
                    let input = $(this).siblings('.quantity-product-cart');
                    let val = parseInt(input.val()) - 1;
                    if(val >= 1) {
                        input.val(val).trigger('change');
                    }
                });

                $('.quantity-product-cart').on('change', function() {
                    let id = $(this).data('id');
                    let qty = $(this).val();
                    $.ajax({
                        url: "{{ route('cart.update.qty') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: id,
                            qty: qty,
                            quantity: qty
                        },
                        success: function() {
                            location.reload();
                        }
                    });
                });

                $('.remove-cart-item').click(function(e) {
                    e.preventDefault();
                    let id = $(this).data('id');
                    if (!id) return;
                    let url = "{{ route('cart.remove', ':id') }}".replace(':id', id);
                    $.ajax({
                        url: url,
                        method: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function() {
                            location.reload();
                        }
                    });
                });

                $('#btnCartClear').click(function(e) {
                    e.preventDefault();
                    if(confirm('Are you sure you want to clear your cart?')) {
                        $.ajax({
                            url: "{{ route('cart.clear') }}",
                            method: "POST",
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function() {
                                location.reload();
                            }
                        });
                    }
                });
            });
        </script>
    @endpush

    {{-- Dynamic sections from Page Builder --}}
    @if(isset($page) && $page && $page->activeSections->isNotEmpty())
        @foreach($page->activeSections as $section)
            {!! app(\App\Services\PageBuilder::class)->renderSection($section) !!}
        @endforeach
    @endif
</x-frontend-layout>
