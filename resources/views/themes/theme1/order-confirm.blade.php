@php
    $order = $order ?? (session()->has('order_id') ? \App\Models\Order::with('items.product')->find(session()->get('order_id')) : null);
@endphp

<x-frontend-layout title="Order Confirmation">
    @if ($order)
        <div class="container my-5 order-received-page">
            <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                <i class="fa-solid fa-circle-check fs-4 me-3 text-success"></i>
                <div>
                    <h5 class="alert-heading mb-1 fw-bold">Thank you! Your order has been placed successfully.</h5>
                    <p class="mb-0 small text-muted">A confirmation call or SMS will be sent to your phone number shortly.</p>
                </div>
            </div>

            <!-- Order Summary Meta Box -->
            <div class="card mb-4 border shadow-sm">
                <div class="card-body p-4">
                    <div class="row g-3 text-center text-md-start">
                        <div class="col-6 col-md-3 border-end">
                            <span class="d-block text-muted small mb-1">Invoice No:</span>
                            <strong class="text-dark">{{ $order->invoice_no }}</strong>
                        </div>
                        <div class="col-6 col-md-3 border-end">
                            <span class="d-block text-muted small mb-1">Date:</span>
                            <strong class="text-dark">{{ $order->created_at->format('F j, Y') }}</strong>
                        </div>
                        <div class="col-6 col-md-3 border-end">
                            <span class="d-block text-muted small mb-1">Total Amount:</span>
                            <strong class="text-danger">TK {{ number_format($order->total, 2) }}</strong>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="d-block text-muted small mb-1">Payment Method:</span>
                            <strong class="text-dark">Cash on delivery (COD)</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items & Customer Details -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border p-4 shadow-sm">
                        <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">Order Items</h5>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="text-muted small border-bottom">
                                    <tr>
                                        <th colspan="2">Product</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        @php
                                            $prod = $item->product;
                                            $thumb = $prod && $prod->main_image ? asset($prod->main_image) : asset('images/no-image.jpg');
                                            $prodUrl = $prod ? route('product.show', $prod->slug) : '#';
                                        @endphp
                                        <tr class="border-bottom">
                                            <td style="width: 60px;">
                                                <a href="{{ $prodUrl }}">
                                                    <img src="{{ $thumb }}" alt="{{ $prod->name ?? '' }}" class="rounded border" width="50" height="50" style="object-fit:cover;">
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ $prodUrl }}" class="text-decoration-none text-dark">
                                                    <h6 class="mb-0 fw-semibold small">{{ $prod->name ?? ($item->sku ?? 'Product') }}</h6>
                                                </a>
                                                @if (!empty($item->attributes) && is_array($item->attributes))
                                                    <div class="small text-muted mt-1">
                                                        @foreach ($item->attributes as $k => $v)
                                                            <span class="badge bg-light text-secondary border me-1">{{ is_array($v) ? implode(', ', $v) : $v }}</span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-center fw-bold">
                                                × {{ $item->quantity }}
                                            </td>
                                            <td class="text-end fw-bold">
                                                TK {{ number_format($item->sale_price * $item->quantity, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end text-muted pt-3">Subtotal:</th>
                                        <td class="text-end fw-bold pt-3">TK {{ number_format($order->sub_total, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end text-muted">Shipping Cost:</th>
                                        <td class="text-end fw-bold text-success">TK {{ number_format($order->shipping_cost, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end fs-5 fw-bold border-top">Grand Total:</th>
                                        <td class="text-end fs-5 fw-bold text-danger border-top">TK {{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Customer & Delivery Information -->
                <div class="col-lg-4">
                    <div class="card border p-4 shadow-sm">
                        <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">Delivery Information</h5>
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                            <li>
                                <span class="text-muted d-block">Recipient Name:</span>
                                <strong class="fs-6 text-dark">{{ $order->customer_name }}</strong>
                            </li>
                            <li>
                                <span class="text-muted d-block">Phone:</span>
                                <strong class="text-dark">{{ $order->customer_phone }}</strong>
                            </li>
                            <li>
                                <span class="text-muted d-block">Address:</span>
                                <span class="text-dark">{{ $order->customer_address }}</span>
                            </li>
                            @if(!empty($order->notes))
                                <li>
                                    <span class="text-muted d-block">Notes:</span>
                                    <span class="text-dark">{{ $order->notes }}</span>
                                </li>
                            @endif
                        </ul>

                        <div class="mt-4 pt-3 border-top">
                            <a href="{{ route('shop') }}" class="btn btn-dark w-100 py-2">
                                <i class="fa-solid fa-arrow-left me-1"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="container my-5 text-center py-5">
            <h3 class="fw-bold mb-3">No active order confirmation found</h3>
            <p class="text-muted mb-4">Please check your account orders or continue shopping.</p>
            <a href="{{ route('home') }}" class="btn btn-dark px-4 py-2">Return to Home</a>
        </div>
    @endif
</x-frontend-layout>
