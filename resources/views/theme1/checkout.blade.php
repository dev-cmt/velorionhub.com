<x-frontend-layout title="Checkout" :breadcrumbs="$breadcrumbs" :seotags="$seotags">
    @push('css')
        <style>
            .checkout-card {
                background: #fff;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
            }
            .shipping-row {
                border: 1px solid #e2e8f0;
                border-radius: 6px;
                padding: 12px 16px;
                margin-bottom: 10px;
                cursor: pointer;
                transition: all 0.2s;
            }
            .shipping-row:hover, .shipping-row.active {
                border-color: #0d6efd;
                background-color: #f8fafc;
            }
            .btn-place-order {
                background-color: #0f172a;
                color: #fff;
                border: none;
                transition: background 0.2s;
            }
            .btn-place-order:hover {
                background-color: #1e293b;
                color: #fff;
            }
            .pc-remove-badge {
                position: absolute;
                top: -6px;
                left: -6px;
                color: #ef4444;
                font-size: 16px;
                background: #fff;
                border-radius: 50%;
                line-height: 1;
            }
        </style>
    @endpush

    @php
        $cart = \Cart::session(Auth::id() ?? session()->getId());
        $items = $cart->getContent();
        $settings = \App\Models\Setting::first();
        $shippingActive = $settings && $settings->shipping_active;
        $shippingInside = $settings ? floatval($settings->shipping_inside) : 60;
        $shippingOutside = $settings ? floatval($settings->shipping_outside) : 100;
        $cartSubtotal = floatval($cart->getSubTotal());
        $threshold = floatval(config('cart.free_shipping_threshold', 250));
        $isFreeShipping = ($cartSubtotal >= $threshold);
        $initialShipping = $shippingActive ? ($isFreeShipping ? 0 : $shippingInside) : 0;
        $currencySign = $settings->currency_symbol ?? '৳';
    @endphp

    @if ($items->count() > 0)
        <div class="container py-4 my-3">
            @if(session('error'))
                <div class="alert alert-danger mb-4">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('place.order') }}" method="POST" id="checkout-form">
                @csrf
                <div class="row g-4">
                    <!-- Billing & Shipping Form -->
                    <div class="col-lg-7">
                        <div class="card checkout-card p-4">
                            <h5 class="fw-bold mb-3 border-bottom pb-2">Billing & Shipping Details</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="full_name" id="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', Auth::user()->name ?? '') }}" placeholder="Enter your full name" required>
                                    @error('full_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="e.g. 01700000000" value="{{ old('phone', Auth::user()->phone ?? '') }}" maxlength="11" pattern="[0-9]{11}" inputmode="numeric" required>
                                    @error('phone')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Full Delivery Address <span class="text-danger">*</span></label>
                                    <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3" placeholder="House / Village, Road, Thana, District" required>{{ old('address', Auth::user()->address ?? '') }}</textarea>
                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Order Note (Optional)</label>
                                    <textarea name="note" id="note" class="form-control" rows="2" placeholder="Any special notes or instructions for delivery...">{{ old('note') }}</textarea>
                                </div>

                                <!-- Shipping Method -->
                                <div class="col-md-12 mt-4">
                                    <label class="form-label fw-bold">Shipping Area <span class="text-danger">*</span></label>
                                    @if($shippingActive)
                                        <div class="d-flex flex-column">
                                            <label class="shipping-row d-flex justify-content-between align-items-center active">
                                                <div class="d-flex align-items-center gap-3">
                                                    <input type="radio" name="shipping_method" class="shipping-radio" value="{{ $shippingInside }}" checked>
                                                    <div>
                                                        <strong>ঢাকার ভিতরে (Inside Dhaka)</strong>
                                                    </div>
                                                </div>
                                                <span class="fw-bold text-primary">
                                                    {{ $currencySign }} {{ number_format($shippingInside, 2) }}
                                                </span>
                                            </label>

                                            <label class="shipping-row d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center gap-3">
                                                    <input type="radio" name="shipping_method" class="shipping-radio" value="{{ $shippingOutside }}">
                                                    <div>
                                                        <strong>ঢাকার বাহিরে (Outside Dhaka)</strong>
                                                    </div>
                                                </div>
                                                <span class="fw-bold text-primary">
                                                    {{ $currencySign }} {{ number_format($shippingOutside, 2) }}
                                                </span>
                                            </label>
                                        </div>
                                    @else
                                        <input type="hidden" name="shipping_method" value="0">
                                        <div class="text-success small fw-bold">Free Shipping on this order!</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="col-lg-5">
                        <div class="card checkout-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                                <h5 class="fw-bold mb-0">Your Order</h5>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="btnClearCart">
                                    <i class="fa-solid fa-trash me-1"></i> Clear Cart
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <thead class="text-muted small border-bottom">
                                        <tr>
                                            <th colspan="2">Product</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($items->sort() as $item)
                                            @php
                                                $product = $item->associatedModel;
                                                $thumb = $product && $product->main_image ? asset($product->main_image) : ($item->attributes->image ?? asset('images/no-image.jpg'));
                                                $prodUrl = $product ? route('product.show', $product->slug) : '#';
                                            @endphp
                                            <tr class="border-bottom">
                                                <td style="width:65px">
                                                    <div class="position-relative">
                                                        <a href="{{ $prodUrl }}">
                                                            <img src="{{ $thumb }}" class="rounded border" width="55" height="55" style="object-fit:cover" alt="{{ $item->name }}">
                                                        </a>
                                                        <a href="javascript:void(0)" class="pc-remove-badge remove-cart-item" data-id="{{ $item->id }}" title="Remove item">
                                                            <i class="fa-solid fa-circle-xmark"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="{{ $prodUrl }}" class="text-decoration-none text-dark">
                                                        <h6 class="mb-0 fw-semibold small">{{ $item->name }}</h6>
                                                    </a>
                                                    <small class="text-muted">{{ $currencySign }} {{ number_format($item->price, 2) }}</small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-light text-dark border px-2 py-1">× {{ $item->quantity }}</span>
                                                </td>
                                                <td class="text-end fw-bold small">
                                                    {{ $currencySign }} {{ number_format($item->price * $item->quantity, 2) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Totals -->
                            <div class="border-top pt-3 mt-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <span class="fw-bold">{{ $currencySign }} <span id="checkoutSubtotal">{{ number_format($cartSubtotal, 2) }}</span></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Shipping</span>
                                    <span class="fw-bold text-success">{{ $currencySign }} <span id="checkoutShipping">{{ number_format($initialShipping, 2) }}</span></span>
                                </div>
                                <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                    <span class="fs-5 fw-bold">Total</span>
                                    <span class="fs-5 fw-bold text-danger">{{ $currencySign }} <span id="checkoutTotal">{{ number_format($cartSubtotal + $initialShipping, 2) }}</span></span>
                                </div>
                            </div>

                            <!-- Payment Method Notice -->
                            <div class="bg-light p-3 rounded my-3 border">
                                <div class="form-check m-0">
                                    <input class="form-check-input" type="radio" checked disabled>
                                    <label class="form-check-label fw-bold text-dark">
                                        Cash on Delivery (ক্যাশ অন ডেলিভারি)
                                    </label>
                                    <small class="d-block text-muted">Pay with cash upon delivery of your items.</small>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-place-order w-100 py-3 fw-bold text-uppercase rounded-1 mt-2" id="btnSubmitOrder">
                                Place order <i class="fa-solid fa-circle-check ms-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @else
        <div class="container my-5 text-center py-5">
            <div class="mb-4">
                <i class="fa-solid fa-basket-shopping text-secondary" style="font-size: 4rem;"></i>
            </div>
            <h2 class="fw-bold mb-3">Your shopping cart is currently empty!</h2>
            <p class="text-secondary mb-4">You have no items in your cart. Start browsing our shop to add items.</p>
            <a href="{{ route('shop') }}" class="btn btn-dark px-4 py-2">Continue Shopping</a>
        </div>
    @endif

    @push('js')
        <script>
            $(document).ready(function () {
                var subtotal = parseFloat('{{ $cartSubtotal }}') || 0;
                var isFree = '{{ $isFreeShipping ? "1" : "0" }}' === '1';

                function updateTotal() {
                    var shipping = 0;
                    if (!isFree) {
                        shipping = parseFloat($('input[name="shipping_method"]:checked').val()) || 0;
                    }
                    $('#checkoutShipping').text(shipping.toFixed(2));
                    $('#checkoutTotal').text((subtotal + shipping).toFixed(2));
                }

                $('input[name="shipping_method"]').on('change', function () {
                    $('.shipping-row').removeClass('active');
                    $(this).closest('.shipping-row').addClass('active');
                    updateTotal();
                });

                // Remove item from cart
                $('.remove-cart-item').on('click', function (e) {
                    e.preventDefault();
                    var itemId = $(this).data('id');
                    var url = window.VelorionRoutes.cartRemove.replace(':id', itemId);

                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: { _token: window.VelorionRoutes.csrfToken },
                        success: function () {
                            window.location.reload();
                        },
                        error: function () {
                            window.location.reload();
                        }
                    });
                });

                // Clear cart
                $('#btnClearCart').on('click', function (e) {
                    e.preventDefault();
                    if (confirm('Are you sure you want to clear your cart?')) {
                        $.ajax({
                            url: window.VelorionRoutes.compareClear.replace('compare/clear', 'cart/clear'),
                            type: 'POST',
                            data: { _token: window.VelorionRoutes.csrfToken },
                            success: function () {
                                window.location.reload();
                            },
                            error: function () {
                                window.location.reload();
                            }
                        });
                    }
                });
            });
        </script>
    @endpush
</x-frontend-layout>
