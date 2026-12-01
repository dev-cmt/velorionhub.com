<x-frontend-layout title="Track Order" :breadcrumbs="$breadcrumbs" :seotags="$seotags">

    {{-- Breadcrumb --}}
    <div class="bg-light py-3 border-bottom">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Track Order</li>
                </ol>
            </nav>
        </div>
    </div>

    @if($page && $page->activeSections->isNotEmpty())
        {{-- Dynamic sections from Page Builder --}}
        @foreach($page->activeSections as $section)
            {!! app(\App\Services\PageBuilder::class)->renderSection($section) !!}
        @endforeach
    @else
    {{-- Static fallback --}}
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body p-4 p-md-5">
                            <h4 class="fw-bold mb-1 text-center">Track Your Order</h4>
                            <p class="text-muted text-center mb-4">Enter your Order ID and email to track your order status.</p>

                            @if(session('track_error'))
                                <div class="alert alert-danger">{{ session('track_error') }}</div>
                            @endif

                            <form action="{{ route('track.order') }}" method="GET">
                                <div class="mb-3">
                                    <label for="order_id" class="form-label fw-semibold">Order ID</label>
                                    <input type="text" class="form-control form-control-lg" id="order_id" name="order_id"
                                        placeholder="Found in your confirmation email"
                                        value="{{ request('order_id') }}" required>
                                </div>
                                <div class="mb-4">
                                    <label for="email" class="form-label fw-semibold">Phone / Email</label>
                                    <input type="text" class="form-control form-control-lg" id="email" name="email"
                                        placeholder="Phone or email used at checkout"
                                        value="{{ request('email') }}" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold">
                                    <i class="fas fa-search me-2"></i> Track Order
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Result Card --}}
                    @if(isset($tracked_order) && $tracked_order)
                        @php $o = $tracked_order; @endphp
                        <div class="card mt-4 border-0 shadow-sm rounded-3">
                            <div class="card-header bg-primary text-white py-3 rounded-top">
                                <h5 class="mb-0"><i class="fas fa-box me-2"></i>Order #{{ $o->invoice_no }}</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-6">
                                        <span class="text-muted small">Status</span>
                                        <div>
                                            <span class="badge
                                                @if($o->status == 'pending') bg-warning text-dark
                                                @elseif($o->status == 'processing') bg-info text-white
                                                @elseif($o->status == 'shipped') bg-primary
                                                @elseif($o->status == 'delivered') bg-success
                                                @elseif($o->status == 'cancelled') bg-danger
                                                @else bg-secondary @endif fs-6">
                                                {{ ucfirst($o->status ?? 'pending') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <span class="text-muted small">Date</span>
                                        <div class="fw-semibold">{{ $o->created_at->format('d M Y') }}</div>
                                    </div>
                                    <div class="col-6">
                                        <span class="text-muted small">Total</span>
                                        <div class="fw-semibold">৳{{ number_format($o->total_amount, 2) }}</div>
                                    </div>
                                    <div class="col-6">
                                        <span class="text-muted small">Payment</span>
                                        <div class="fw-semibold">{{ ucfirst($o->payment_method ?? 'COD') }}</div>
                                    </div>
                                </div>

                                @if($o->items && $o->items->count())
                                <hr>
                                <h6 class="fw-bold mb-3">Items Ordered</h6>
                                @foreach($o->items as $item)
                                <div class="d-flex align-items-center mb-2 gap-2">
                                    @if($item->product && $item->product->media->first())
                                        <img src="{{ asset($item->product->media->first()->file_url) }}" width="48" height="48" class="rounded object-fit-cover border" alt="{{ $item->product_name }}">
                                    @else
                                        <div class="bg-light rounded border d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                                            <i class="fas fa-box text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold small">{{ $item->product_name }}</div>
                                        @if($item->variant_name)
                                            <div class="text-muted small">{{ $item->variant_name }}</div>
                                        @endif
                                    </div>
                                    <div class="text-end small">
                                        <div>x{{ $item->quantity }}</div>
                                        <div class="fw-semibold">৳{{ number_format($item->price, 0) }}</div>
                                    </div>
                                </div>
                                @endforeach
                                @endif

                                <hr>
                                <div class="d-flex justify-content-between fw-bold">
                                    <span>Total</span>
                                    <span>৳{{ number_format($o->total_amount, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </section>
    @endif

</x-frontend-layout>
