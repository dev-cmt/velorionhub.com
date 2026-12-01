@php
    use Darryldecode\Cart\Facades\CartFacade as Cart;
    use Illuminate\Support\Facades\Auth;

    $productId    = $product->id;
    $mainImage    = $product->main_image ? asset($product->main_image) : asset('images/no-image.jpg');
    $productUrl   = route('product.show', $product->slug);
    $isSale       = floatval($product->sale_price) < floatval($product->regular_price);
    $discountPct  = 0;
    if ($isSale && floatval($product->regular_price) > 0) {
        $discountPct = round(((floatval($product->regular_price) - floatval($product->sale_price)) / floatval($product->regular_price)) * 100);
    }

    // Media gallery from polymorphic relationship
    $mediaImages = $product->media ? $product->media->where('type', 'image')->sortBy('sort_order')->values() : collect();

    // Collect all gallery images
    $images = [];
    if ($product->main_image) {
        $images[] = asset($product->main_image);
    }
    foreach ($mediaImages as $m) {
        $imgUrl = asset($m->file_url);
        if (!in_array($imgUrl, $images)) {
            $images[] = $imgUrl;
        }
    }
    if ($product->hover_image) {
        $hoverUrl = asset($product->hover_image);
        if (!in_array($hoverUrl, $images)) {
            $images[] = $hoverUrl;
        }
    }
    if (empty($images)) {
        $images[] = asset('images/no-image.jpg');
    }

    // Wishlist / Compare status
    $inWishlist = false;
    $inCompare  = false;
    try {
        $sessionId    = (Auth::id() ?? session()->getId());
        $wishlistCart = Cart::session($sessionId . '_wishlist');
        if ($wishlistCart && $wishlistCart->get($product->id)) { $inWishlist = true; }
        $compareCart  = Cart::session($sessionId . '_compare');
        if ($compareCart && $compareCart->get($product->id))  { $inCompare  = true; }
    } catch (\Exception $e) {}

    // Reviews
    $reviews       = $product->reviews ? $product->reviews()->where('status', 1)->with('media')->latest()->get() : collect();
    $reviewCount   = $reviews->count();
    $avgRating     = $reviewCount > 0 ? round($reviews->avg('rating'), 1) : 0;

    // Specifications
    $specs = is_array($product->specification) ? $product->specification : [];

    // Group variants & attribute items
    $attributes = [];
    if ($product->has_variant && $product->variants && $product->variants->count() > 0) {
        foreach ($product->variants as $variant) {
            foreach ($variant->variantItems as $item) {
                if ($item->attribute && $item->attributeItem) {
                    $attributes[$item->attribute->name][$item->attributeItem->id] = [
                        'id' => $item->attributeItem->id,
                        'name' => $item->attributeItem->name,
                        'image' => $item->image ? asset($item->image) : null,
                        'has_image' => $item->attribute->has_image ?? false,
                    ];
                }
            }
        }
    }

    $stock = $product->total_stock ?? 0;
@endphp

<x-frontend-layout title="{{ $product->name }}" :breadcrumbs="$breadcrumbs" :seotags="$seotags">
    @push('css')
        <style>
            .gallery-main {
                overflow: hidden;
                position: relative;
                border-radius: 8px;
                border: 1px solid #e2e8f0;
                background: #f8fafc;
                aspect-ratio: 1 / 1;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .gallery-main img {
                max-width: 100%;
                max-height: 100%;
                object-fit: contain;
                transition: transform 0.2s ease-out;
            }
            .gallery-main.zoomed img {
                transform: scale(2);
            }
            .thumb-swiper-container {
                position: relative;
                margin-top: 15px;
            }
            .thumb-swiper .swiper-slide {
                cursor: pointer;
                border: 2px solid transparent;
                border-radius: 6px;
                overflow: hidden;
                opacity: 0.7;
                transition: all 0.2s;
            }
            .thumb-swiper .swiper-slide-thumb-active {
                border-color: #0d6efd;
                opacity: 1;
            }
            .thumb-swiper .swiper-slide img {
                width: 100%;
                height: 80px;
                object-fit: cover;
            }
            .size-border-box .variant-item {
                border: 1px solid #cbd5e1;
                padding: 6px 14px;
                border-radius: 4px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.2s;
                user-select: none;
            }
            .size-border-box .variant-item.active {
                border-color: #0d6efd;
                background-color: #eff6ff;
                color: #0d6efd;
                font-weight: 600;
            }
            .qty-container {
                display: flex;
                align-items: center;
                border: 1px solid #cbd5e1;
                border-radius: 4px;
                overflow: hidden;
                height: 44px;
            }
            .qty-btn {
                width: 38px;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #f1f5f9;
                cursor: pointer;
                font-size: 18px;
                font-weight: bold;
                user-select: none;
            }
            .qty-btn:hover {
                background: #e2e8f0;
            }
            .btn-cart-custom {
                background-color: #0f172a;
                color: #fff;
                font-weight: 600;
                height: 44px;
                padding: 0 24px;
                border-radius: 4px;
                border: none;
                transition: background 0.2s;
            }
            .btn-cart-custom:hover {
                background-color: #1e293b;
                color: #fff;
            }
            .btn-buy-custom {
                background-color: #e11d48;
                color: #fff;
                font-weight: 600;
                height: 44px;
                padding: 0 24px;
                border-radius: 4px;
                border: none;
                transition: background 0.2s;
            }
            .btn-buy-custom:hover {
                background-color: #be123c;
                color: #fff;
            }
            .price-tag {
                font-size: 1.6rem;
                font-weight: 700;
                color: #0f172a;
            }
            .desc-section {
                margin-top: 40px;
                border-top: 1px solid #e2e8f0;
                padding-top: 30px;
            }
            .desc-title {
                font-size: 1.25rem;
                font-weight: 700;
                color: #0f172a;
                margin-bottom: 15px;
            }
        </style>
    @endpush

    <div class="container product-container my-5">
        <div class="row g-4 g-lg-5">

            <!-- LEFT PANEL: UNIFORM ACCURATE ASPECT-RATIO WINDOW GALLERY -->
            <div class="col-md-6">
                <div class="gallery-main" id="zoomContainer">
                    <img src="{{ $images[0] }}" alt="{{ $product->name }}" id="mainProductImage">
                </div>

                <!-- Responsive Swiper Slider for Thumbnails -->
                @if(count($images) > 1)
                    <div class="thumb-swiper-container">
                        @if(count($images) > 3)
                            <div class="thumb-nav-btn thumb-nav-prev" id="thumbPrevBtn"><i class="fas fa-chevron-left"></i></div>
                            <div class="thumb-nav-btn thumb-nav-next" id="thumbNextBtn"><i class="fas fa-chevron-right"></i></div>
                        @endif

                        <div class="swiper thumb-swiper" id="productThumbSwiper">
                            <div class="swiper-wrapper">
                                @foreach($images as $index => $image)
                                    <div class="swiper-slide {{ $loop->first ? 'swiper-slide-thumb-active' : '' }}" data-src="{{ $image }}">
                                        <img src="{{ $image }}" alt="{{ $product->name }} {{ $index + 1 }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- RIGHT PANEL: DETAILS & CART FORM -->
            <div class="col-md-6">
                <h1 class="product-title fw-bold mb-3" style="font-size: 1.75rem;">{{ $product->name }}</h1>

                @if($product->sku)
                    <p class="text-muted small mb-2 sku">SKU: <span>{{ $product->sku }}</span></p>
                @endif

                <!-- Retail Pricing & Inventory Status Block -->
                <div class="my-3 product-quantity d-flex align-items-center flex-wrap gap-2">
                    <span class="price-tag new-price" id="displayProductPrice">
                        ৳ {{ number_format($product->sale_price, 2) }}
                    </span>

                    <span class="text-decoration-line-through text-muted del ms-2 {{ $isSale ? '' : 'd-none' }}" id="displayRegularPrice">
                        ৳ {{ number_format($product->regular_price, 2) }}
                    </span>

                    <span class="badge bg-success save-money ms-2 {{ $isSale ? '' : 'd-none' }}" id="displaySaveMoney">
                        Save: ৳ {{ number_format($product->regular_price - $product->sale_price, 2) }}
                    </span>

                    <span class="status-badge ms-3 fw-semibold {{ $stock <= 0 ? 'text-danger' : 'text-success' }}" id="displayStockStatus">
                        @if($stock <= 0) Out of Stock @else In stock ({{ $stock }}) @endif
                    </span>
                </div>

                <!-- Bounded Variant Selector Group -->
                <form class="attribute_form mb-4" id="productDetailsForm">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="id" value="{{ $product->id }}">
                    <input type="hidden" name="sku" id="productSkuInput" value="{{ $product->sku }}">
                    <input type="hidden" name="qty" value="1" class="h_qty" id="formQty">

                    {{-- Dynamic Attributes --}}
                    @if (count($attributes) > 0)
                        @foreach ($attributes as $attrName => $items)
                            <div class="variant-group mb-3" data-attr-name="{{ $attrName }}">
                                <div class="size-section-label fw-bold mb-2">
                                    {{ ucfirst($attrName) }}: <span class="variant-name text-primary"></span>
                                </div>

                                <div class="size-border-box d-flex flex-wrap gap-2">
                                    @foreach ($items as $itemId => $itemData)
                                        <label class="size-option variant-item {{ $loop->first ? 'active' : '' }}" style="cursor: pointer;">
                                            <input type="radio" class="attr_checkbox d-none" name="attributes[{{ $attrName }}]" value="{{ $itemId }}" data-attr-title="{{ $itemData['name'] }}" {{ $loop->first ? 'checked' : '' }}>
                                            @if(!empty($itemData['image']))
                                                <img src="{{ $itemData['image'] }}" alt="{{ $itemData['name'] }}" style="width:22px;height:22px;object-fit:cover;border-radius:2px;margin-right:4px;">
                                            @endif
                                            {{ ucfirst($itemData['name']) }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <!-- Actions -->
                    <div class="d-flex flex-wrap gap-3 align-items-center mt-4">
                        {{-- Quantity Selector --}}
                        <div class="qty-container product-cart {{ $stock <= 0 ? 'd-none' : '' }}">
                            <div class="qty-btn" id="qtyDecrement">−</div>
                            <input type="text" class="qty-input qty-val text-center border-0 fw-bold" id="qtyDisplay" value="1" readonly style="width: 44px; background: transparent;">
                            <div class="qty-btn" id="qtyIncrement">+</div>
                        </div>

                        {{-- Dynamic Cart Buttons --}}
                        <button type="button" class="btn btn-cart-custom add-to-cart flex-grow-1 flex-md-grow-0 product-cart {{ $stock <= 0 ? 'd-none' : '' }}" id="btnAddToCart" data-id="{{ $product->id }}" data-stock="{{ $stock }}">
                            <i class="fa-solid fa-cart-plus me-1"></i> + ADD TO CART
                        </button>
                        <button type="button" class="btn btn-buy-custom buy-now flex-grow-1 flex-md-grow-0 product-cart {{ $stock <= 0 ? 'd-none' : '' }}" id="btnBuyNow" data-id="{{ $product->id }}" data-stock="{{ $stock }}">
                            <i class="fa-solid fa-bolt me-1"></i> BUY NOW
                        </button>

                        <button type="button" class="btn btn-danger disabled product-cart-out w-100 {{ $stock > 0 ? 'd-none' : '' }}" style="background-color: #dc3545; border-color: #dc3545;">
                            OUT OF STOCK
                        </button>
                    </div>
                </form>

                <!-- Social Share -->
                @php
                    $cleanDesc = Str::limit(strip_tags($product->description), 150);
                    $shareImage = $mainImage;
                    $currentUrl = urlencode(route('product.show', $product->slug));
                    $productName = urlencode($product->name);
                    $productDesc = urlencode($cleanDesc);
                    $productImg = urlencode($shareImage);
                @endphp

                <div class="minimal-share d-flex align-items-center gap-2 mt-4 pt-3 border-top">
                    <span class="small text-muted fw-bold me-2">Share:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-circle" style="width:34px;height:34px;padding:6px;" title="Share on Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ $currentUrl }}&text={{ $productName }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-circle" style="width:34px;height:34px;padding:6px;" title="Share on X">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                    <a href="https://pinterest.com/pin/create/button/?url={{ $currentUrl }}&media={{ $productImg }}&description={{ $productName }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-circle" style="width:34px;height:34px;padding:6px;" title="Share on Pinterest">
                        <i class="fa-brands fa-pinterest-p"></i>
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $currentUrl }}&title={{ $productName }}&summary={{ $productDesc }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-circle" style="width:34px;height:34px;padding:6px;" title="Share on LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- LOWER SECTION: DESCRIPTION & SPECS -->
        <div class="desc-section">
            <ul class="nav nav-tabs border-bottom" id="prodTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold" id="desc-tab" data-bs-toggle="tab" data-bs-target="#tab-description" type="button" role="tab">Description</button>
                </li>
                @if(!empty($specs))
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold" id="specs-tab" data-bs-toggle="tab" data-bs-target="#tab-specs" type="button" role="tab">Specifications</button>
                    </li>
                @endif
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#tab-reviews" type="button" role="tab">Reviews ({{ $reviewCount }})</button>
                </li>
            </ul>

            <div class="tab-content pt-4" id="prodTabsContent">
                <div class="tab-pane fade show active" id="tab-description" role="tabpanel">
                    <div class="desc-content">
                        {!! $product->description !!}
                    </div>
                </div>

                @if(!empty($specs))
                    <div class="tab-pane fade" id="tab-specs" role="tabpanel">
                        <table class="table table-bordered" style="max-width: 600px;">
                            <tbody>
                                @foreach($specs as $key => $val)
                                    <tr>
                                        <th class="bg-light" style="width: 35%;">{{ $key }}</th>
                                        <td>{{ $val }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="tab-pane fade" id="tab-reviews" role="tabpanel">
                    @forelse($reviews as $rev)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <strong>{{ $rev->customer_name ?? 'Customer' }}</strong>
                                <span class="text-warning">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="fa-{{ $i <= $rev->rating ? 'solid' : 'regular' }} fa-star"></i>
                                    @endfor
                                </span>
                                <small class="text-muted ms-auto">{{ $rev->created_at->format('M d, Y') }}</small>
                            </div>
                            <p class="mb-0 text-secondary">{{ $rev->comment }}</p>
                        </div>
                    @empty
                        <p class="text-muted">No reviews yet for this product.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @php
            $related_items = $related_products ?? $relatedProducts ?? collect();
        @endphp
        @if($related_items && $related_items->count() > 0)
            <div class="row mt-5">
                <div class="col-12">
                    <div class="sec-head" data-aos="fade-up">
                        <h2>Related Products</h2>
                    </div>
                    <div class="row g-3">
                        @foreach($related_items->take(4) as $relatedProduct)
                            <div class="col-6 col-md-3 product-col" data-aos="fade-up">
                                @include($filePath . '.partials.product-item', ['product' => $relatedProduct])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    @push('js')
        @if($product->has_variant && $product->variants)
            <script id="product-variants-json" type="application/json">
                {!! json_encode($product->variants->map(function($v) {
                    return [
                        'id' => $v->id,
                        'sku' => $v->variant_sku,
                        'price' => $v->final_price ?? $v->variant_price,
                        'regular_price' => $v->variant_price,
                        'stock' => $v->variant_stock,
                        'attributes' => $v->variantItems->pluck('attribute_item_id')->toArray()
                    ];
                })) !!}
            </script>
        @endif

        <script>
            // GTM view_item
            if (typeof dataLayer !== 'undefined') {
                dataLayer.push({ ecommerce: null });
                dataLayer.push({
                    'event': 'view_item',
                    'ecommerce': {
                        'currency': 'BDT',
                        'value': {{ $product->sale_price ?? 0 }},
                        'items': [{
                            'item_id': '{{ $productId }}',
                            'item_name': '{{ $product->name }}',
                            'item_category': '{{ $product->category->name ?? '' }}',
                            'price': {{ $product->sale_price ?? 0 }},
                            'quantity': 1
                        }]
                    }
                });
            }

            $(document).ready(function () {
                // Micro-Thumbnails Swiper
                if ($('#productThumbSwiper').length && typeof Swiper !== 'undefined') {
                    new Swiper('#productThumbSwiper', {
                        slidesPerView: 4,
                        spaceBetween: 10,
                        watchSlidesProgress: true,
                        navigation: {
                            nextEl: '#thumbNextBtn',
                            prevEl: '#thumbPrevBtn',
                        },
                        breakpoints: {
                            320: { slidesPerView: 3, spaceBetween: 8 },
                            480: { slidesPerView: 4, spaceBetween: 10 }
                        }
                    });
                }

                // Thumbnail click image swap
                $(document).on('click', '#productThumbSwiper .swiper-slide', function () {
                    $('#productThumbSwiper .swiper-slide').removeClass('swiper-slide-thumb-active');
                    $(this).addClass('swiper-slide-thumb-active');
                    var newSrc = $(this).data('src');
                    if (newSrc) {
                        $('#mainProductImage').attr('src', newSrc);
                    }
                });

                // Zoom effect
                var zoomContainer = document.getElementById('zoomContainer');
                var mainImg = document.getElementById('mainProductImage');
                if (zoomContainer && mainImg) {
                    zoomContainer.addEventListener('mousemove', function(e) {
                        var rect = zoomContainer.getBoundingClientRect();
                        var x = ((e.clientX - rect.left) / rect.width) * 100;
                        var y = ((e.clientY - rect.top) / rect.height) * 100;
                        mainImg.style.transformOrigin = x + '% ' + y + '%';
                    });
                    zoomContainer.addEventListener('mouseenter', function() {
                        this.classList.add('zoomed');
                    });
                    zoomContainer.addEventListener('mouseleave', function() {
                        this.classList.remove('zoomed');
                        mainImg.style.transformOrigin = 'center center';
                    });
                }

                // Quantity control
                var currentStock = parseInt('{{ $stock }}') || 9999;
                $('#qtyIncrement').on('click', function () {
                    var val = parseInt($('#qtyDisplay').val()) || 1;
                    if (val < currentStock) {
                        $('#qtyDisplay').val(val + 1);
                        $('#formQty').val(val + 1);
                    } else {
                        toastr.warning('Cannot exceed available stock (' + currentStock + ').');
                    }
                });
                $('#qtyDecrement').on('click', function () {
                    var val = parseInt($('#qtyDisplay').val()) || 1;
                    if (val > 1) {
                        $('#qtyDisplay').val(val - 1);
                        $('#formQty').val(val - 1);
                    }
                });

                // Client-side variants selection
                var variantsData = [];
                var variantsTag = document.getElementById('product-variants-json');
                if (variantsTag) {
                    try {
                        variantsData = JSON.parse(variantsTag.textContent);
                    } catch (e) {}
                }

                function updateSelectedVariant() {
                    var selectedAttrIds = [];
                    $('.variant-group').each(function () {
                        var $group = $(this);
                        var checkedRadio = $group.find('input[type="radio"]:checked');
                        var labelText = checkedRadio.data('attr-title') || '';
                        $group.find('.variant-name').text(labelText);
                        var val = parseInt(checkedRadio.val());
                        if (!isNaN(val)) {
                            selectedAttrIds.push(val);
                        }
                    });

                    if (variantsData.length > 0 && selectedAttrIds.length > 0) {
                        var match = variantsData.find(function (v) {
                            return selectedAttrIds.every(function (id) {
                                return v.attributes.indexOf(id) !== -1;
                            });
                        });

                        if (match) {
                            currentStock = parseInt(match.stock) || 0;
                            var salePrice = parseFloat(match.price) || 0;
                            var regPrice = parseFloat(match.regular_price) || 0;

                            $('#displayProductPrice').text('৳ ' + salePrice.toFixed(2));
                            if (regPrice > salePrice) {
                                $('#displayRegularPrice').removeClass('d-none').text('৳ ' + regPrice.toFixed(2));
                                $('#displaySaveMoney').removeClass('d-none').text('Save: ৳ ' + (regPrice - salePrice).toFixed(2));
                            } else {
                                $('#displayRegularPrice, #displaySaveMoney').addClass('d-none');
                            }

                            if (match.sku) {
                                $('.sku span').text(match.sku);
                                $('#productSkuInput').val(match.sku);
                            }

                            if (currentStock <= 0) {
                                $('.product-cart').addClass('d-none');
                                $('.product-cart-out').removeClass('d-none');
                                $('#displayStockStatus').text('Out of Stock').removeClass('text-success').addClass('text-danger');
                            } else {
                                $('.product-cart').removeClass('d-none');
                                $('.product-cart-out').addClass('d-none');
                                $('#displayStockStatus').text('In stock (' + currentStock + ')').removeClass('text-danger').addClass('text-success');
                            }
                        }
                    }
                }

                $(document).on('change', '.variant-group input[type="radio"]', function () {
                    $(this).closest('.size-border-box').find('.variant-item').removeClass('active');
                    $(this).closest('.variant-item').addClass('active');
                    updateSelectedVariant();
                });

                updateSelectedVariant();

                // Add to Cart & Buy Now Submit Handler
                function handleCartSubmit(isBuyNow) {
                    var formData = $('#productDetailsForm').serialize();
                    var $btn = isBuyNow ? $('#btnBuyNow') : $('#btnAddToCart');
                    $btn.prop('disabled', true);

                    $.ajax({
                        url: window.VelorionRoutes.cartAdd,
                        type: 'POST',
                        data: formData,
                        success: function (res) {
                            $btn.prop('disabled', false);
                            if (res.status === 'success' || res.success) {
                                $('.cart-dot').text(res.cart_count || res.count || (parseInt($('.cart-dot').first().text() || 0) + 1));
                                toastr.success(res.message || 'Added to cart!');
                                if (isBuyNow) {
                                    window.location.href = window.VelorionRoutes.checkout;
                                }
                            } else {
                                toastr.error(res.message || 'Could not add to cart.');
                            }
                        },
                        error: function (xhr) {
                            $btn.prop('disabled', false);
                            var msg = 'An error occurred.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                            toastr.error(msg);
                        }
                    });
                }

                $('#btnAddToCart').on('click', function (e) {
                    e.preventDefault();
                    handleCartSubmit(false);
                });

                $('#btnBuyNow').on('click', function (e) {
                    e.preventDefault();
                    handleCartSubmit(true);
                });
            });
        </script>
    @endpush
</x-frontend-layout>
