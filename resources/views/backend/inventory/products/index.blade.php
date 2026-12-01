<x-backend-layout title="Products Management">
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="ri-alert-line me-1"></i> {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Products List</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products List</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card custom-card">

        {{-- Card Header with Title & Filters --}}
        <div class="card-header justify-content-between align-items-center flex-nowrap gap-2">
            <div class="card-title">
                Product List
            </div>

            <form action="{{ route('products.index') }}" method="GET" class="d-flex align-items-center flex-nowrap gap-2 overflow-auto">
                {{-- Search Input --}}
                <input type="search" name="search" class="form-control form-control-sm"
                       placeholder="Search products..." style="min-width: 200px;" value="{{ request('search') }}">

                {{-- Store Filter --}}
                <select name="store_id" class="form-select form-select-sm w-auto">
                    <option value="">All Stores</option>
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}" {{ (string) request('store_id') === (string) $store->id ? 'selected' : '' }}>
                            {{ $store->name }}
                        </option>
                    @endforeach
                </select>

                {{-- Type Filter --}}
                <select name="product_type" class="form-select form-select-sm w-auto">
                    <option value="">All Types</option>
                    <option value="single" {{ strtolower(request('product_type')) === 'single' ? 'selected' : '' }}>Single</option>
                    <option value="variant" {{ strtolower(request('product_type')) === 'variant' ? 'selected' : '' }}>Variant</option>
                    @foreach($productTypes as $type)
                        @if(!in_array(strtolower($type), ['single', 'variant']))
                            <option value="{{ $type }}" {{ request('product_type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                        @endif
                    @endforeach
                </select>

                {{-- Search Button --}}
                <button type="submit" class="btn btn-sm btn-icon btn-primary" title="Search">
                    <i class="ri-search-line"></i>
                </button>

                {{-- Add Product Button --}}
                <a href="{{ route('products.create') }}" class="btn btn-sm btn-success text-nowrap">
                    <i class="ri-add-line align-middle me-1"></i> Add Product
                </a>
            </form>
        </div>

        {{-- Table Body --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-nowrap mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">SL</th>
                            <th style="width: 70px;">Image</th>
                            <th style="min-width: 240px;">Name &amp; SKU</th>
                            <th style="min-width: 180px;">Category</th>
                            <th style="min-width: 160px;">Price</th>
                            <th class="text-center" style="width: 80px;">Stock</th>
                            <th class="text-center" style="width: 90px;">Type</th>
                            <th class="text-center" style="width: 100px;">Free Shipping</th>
                            <th class="text-center" style="width: 110px;">Status</th>
                            <th style="min-width: 120px;">Created At</th>
                            <th class="text-center" style="width: 70px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $key => $product)
                            @php
                                $totalVariantStock = collect($product->variant_summary)->sum('stock');
                                $stock = $product->has_variant ? $totalVariantStock : ($product->total_stock ?? 0);
                                $isPublished = $product->status && $product->visibility === 'public' && (!$product->published_at || $product->published_at->lte(now()));

                                $chips = collect();
                                if ($product->category) {
                                    $chips->push($product->category->name);
                                }
                                if ($product->relationLoaded('tags') && $product->tags) {
                                    foreach ($product->tags as $tag) {
                                        $chips->push($tag->name);
                                    }
                                }
                            @endphp
                            <tr>
                                {{-- SL --}}
                                <td class="text-center fw-semibold text-muted fs-12">
                                    {{ $products->firstItem() + $key }}
                                </td>

                                {{-- Image --}}
                                <td>
                                    @if($product->main_image)
                                        <img src="{{ asset($product->main_image) }}" alt="{{ $product->name }}"
                                             class="rounded border p-1" style="width: 48px; height: 48px; object-fit: cover;">
                                    @else
                                        <span class="avatar avatar-md rounded bg-light border d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                            <i class="ri-image-line text-muted fs-18"></i>
                                        </span>
                                    @endif
                                </td>

                                {{-- Name & SKU --}}
                                <td class="text-wrap" style="max-width: 280px;">
                                    <a href="{{ route('products.edit', $product->id) }}" class="fw-bold text-dark text-decoration-none d-block mb-1 fs-13">
                                        {{ $product->name }}
                                    </a>

                                    {{-- Stores --}}
                                    @if($product->stores && $product->stores->count())
                                        <div class="mb-1">
                                            @foreach($product->stores as $store)
                                                <span class="badge bg-primary-transparent text-primary me-1 mb-1 fs-10 fw-semibold">{{ $store->name }}</span>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- Variant SKU breakdown or single SKU --}}
                                    @if($product->has_variant && count($product->variant_summary))
                                        <div class="mt-1">
                                            @foreach($product->variant_summary as $variant)
                                                <div class="text-muted fs-11 lh-sm mb-1 d-flex align-items-center gap-1">
                                                    <i class="ri-barcode-line text-muted"></i>
                                                    <span>{{ $variant['sku'] }}</span>
                                                    <span class="text-muted">({{ $variant['stock'] }})</span>
                                                </div>
                                            @endforeach
                                            <div class="fw-bold text-success mt-1 fs-11">
                                                Total: {{ $totalVariantStock }}
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-muted fs-11 mt-1 d-flex align-items-center gap-1">
                                            <i class="ri-barcode-line text-muted"></i>
                                            <span>{{ $product->sku }}</span>
                                        </div>
                                    @endif
                                </td>

                                {{-- Category & Tags --}}
                                <td class="text-wrap" style="max-width: 220px;">
                                    @if($chips->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($chips as $chip)
                                                <span class="badge bg-info-transparent text-info fs-11 fw-semibold">{{ $chip }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">&mdash;</span>
                                    @endif
                                </td>

                                {{-- Price --}}
                                <td>
                                    <div class="fs-12 mb-1">
                                        <span class="text-muted">Purchase:</span>
                                        <strong class="text-dark">TK{{ number_format((float) $product->purchase_price, 2) }}</strong>
                                    </div>
                                    <div class="fs-12">
                                        <span class="text-muted">Sell:</span>
                                        <strong class="text-dark">TK{{ number_format((float) $product->sale_price, 2) }}</strong>
                                        @if((float) $product->regular_price > 0 && (float) $product->regular_price > (float) $product->sale_price)
                                            <del class="text-muted ms-1 fs-11">TK{{ number_format((float) $product->regular_price, 2) }}</del>
                                        @endif
                                    </div>
                                </td>

                                {{-- Stock --}}
                                <td class="text-center">
                                    <span class="fw-bold fs-13 {{ $stock > 0 ? 'text-success' : 'text-primary' }}">
                                        {{ $stock }}
                                    </span>
                                </td>

                                {{-- Type --}}
                                <td class="text-center">
                                    @if($product->has_variant)
                                        <span class="badge bg-primary rounded-pill px-3 py-1 fs-11">Variant</span>
                                    @else
                                        <span class="badge bg-info rounded-pill px-3 py-1 fs-11">Single</span>
                                    @endif
                                </td>

                                {{-- Free Shipping --}}
                                <td class="text-center">
                                    <div class="form-check form-switch d-inline-block mb-0">
                                        <input class="form-check-input" type="checkbox" disabled
                                               {{ optional($product->shipping)->free_shipping ? 'checked' : '' }}
                                               style="cursor: default;">
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td class="text-center">
                                    @if(!$product->status)
                                        <span class="badge bg-danger rounded-pill px-3 py-1 fs-11">Inactive</span>
                                    @elseif($product->visibility === 'schedule')
                                        <span class="badge bg-warning rounded-pill px-3 py-1 fs-11">Scheduled</span>
                                    @elseif($isPublished)
                                        <span class="badge bg-success rounded-pill px-3 py-1 fs-11">Published</span>
                                    @else
                                        <span class="badge bg-warning rounded-pill px-3 py-1 fs-11">Pending</span>
                                    @endif
                                </td>

                                {{-- Created At --}}
                                <td>
                                    <div class="fw-semibold text-dark fs-12">
                                        {{ $product->created_at?->format('d M, Y') }}
                                    </div>
                                    <div class="text-muted fs-11">
                                        {{ $product->created_at?->format('h:i A') }}
                                    </div>
                                </td>

                                {{-- Actions --}}
                                <td class="text-center">
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        {{-- Edit --}}
                                        <a href="{{ route('products.edit', $product->id) }}"
                                           class="btn btn-sm btn-icon btn-info-light" title="Edit Product">
                                            <i class="ri-edit-line"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-icon btn-danger-light delete-product-btn" title="Delete Product">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-5 text-muted">
                                    <i class="ri-shopping-bag-3-line fs-32 d-block mb-2"></i>
                                    <span class="fs-14 fw-semibold">No products found.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($products->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="text-muted fs-12">
                        Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products
                    </span>
                    <div>
                        {{ $products->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>

    @push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $(document).on('click', '.delete-product-btn', function(e) {
                e.preventDefault();
                const form = $(this).closest('form');

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Delete this product?',
                        text: 'This action cannot be undone!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                } else {
                    if (confirm('Are you sure you want to delete this product?')) {
                        form.submit();
                    }
                }
            });
        });
    </script>
    @endpush

</x-backend-layout>
