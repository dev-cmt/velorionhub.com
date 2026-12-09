<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <!-- Meta Data -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? ($settings->company_name ?? config('app.name', 'Laravel')) }}</title>

    {!! $seotags ?? '' !!}
	{!! $breadcrumbs ?? '' !!}
	{!! $jsonld ?? '' !!}

    <!-- Favicon -->
    @if(isset($settings) && $settings && $settings->favicon)
    <link rel="icon" type="image/png" href="{{ asset($settings->favicon) }}">
    <link href="{{ asset($settings->favicon) }}" rel="shortcut icon">
    <link href="{{ asset($settings->favicon) }}" rel="apple-touch-icon-precomposed">
    @else
    <link rel="icon" type="image/png" href="{{ asset($assetPath . '/images/icons/favicon.png') }}">
    @endif

    <!-- Styles Sheets -->
    <link href="{{ asset($assetPath . '/plugins/fontawesome/css/all.css') }}" rel="stylesheet">
    <link href="{{ asset($assetPath . '/plugins/iziToast/iziToast.min.css') }}" rel="stylesheet">
    <link href="{{ asset($assetPath . '/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset($assetPath . '/css/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset($assetPath . '/css/toastr.min.css') }}" rel="stylesheet">
    <link href="{{ asset($assetPath . '/css/style.css') }}" rel="stylesheet">

    @stack('css')

    <!-- FACEBOOK PIXEL -->
    {!! $settings->fb_pixel ?? null !!}
    <!-- GTM HEAD -->
    {!! $settings->gtm_head ?? null !!}
</head>

<body>
    <!-- GTM BODY -->
    {!! $settings->gtm_body ?? null !!}

    <div class="page-wrapper">
        <!-- Start of Header -->
        @include($filePath . '.partials.navbar')
        <!-- End of Header -->

        <!-- Start of Main -->
        <main class="main">
            {{ $slot }}
        </main>
        <!-- End of Main -->

        <!-- Start of Footer -->
        @include($filePath . '.partials.footer')
        <!-- End of Footer -->
    </div>
    <!-- End of Page Wrapper -->

    <!-- Modals -->
    @include($filePath . '.partials.modals')
    @include($filePath . '.partials.social-button')

    <!-- Plugin JS File -->
    <script src="{{ asset($assetPath . '/js/jquery.min.js') }}"></script>
    <script src="{{ asset($assetPath . '/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset($assetPath . '/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset($assetPath . '/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset($assetPath . '/plugins/iziToast/iziToast.min.js') }}"></script>
    <script src="{{ asset($assetPath . '/js/toastr.min.js') }}"></script>

    <script>
        window.VelorionRoutes = {
            cartAdd: "{{ route('cart.add') }}",
            cartMini: "{{ route('cart.mini') }}",
            cartRemove: "{{ route('cart.remove', ':id') }}",
            wishlistAdd: "{{ route('wishlist.add') }}",
            compareAdd: "{{ route('compare.add') }}",
            wishlistRemove: "{{ route('wishlist.remove', ':id') }}",
            compareRemove: "{{ route('compare.remove', ':id') }}",
            compareClear: "{{ route('compare.clear') }}",
            shop: "{{ route('shop') }}",
            cart: "{{ route('cart') }}",
            checkout: "{{ route('checkout') }}",
            compare: "{{ route('compare') }}",
            wishlist: "{{ route('wishlist') }}",
            searchSuggest: "{{ route('search.suggest') }}",
            noImage: "{{ asset('images/no-image.jpg') }}",
            csrfToken: "{{ csrf_token() }}",
        };

        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-bottom-left',
            timeOut: 3000,
            showMethod: 'slideDown',
            hideMethod: 'slideUp',
        };

        // Theme 1 Global Add to Cart & Buy Now Handler
        $(document).on('click', '.buy_now, .theme-add-to-cart', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var isBuyNow = $btn.hasClass('buy_now') || $btn.hasClass('order-now') || $btn.hasClass('buy-now');
            var productId = $btn.attr('data-id') || $btn.attr('data-product-id') || $btn.data('id');
            var hasVariant = $btn.data('has_variant') === true || $btn.data('has_variant') === 'true';
            var slug = $btn.data('slug');

            if (hasVariant && slug) {
                window.location.href = "{{ url('/product') }}/" + slug;
                return;
            }

            var originalText = $btn.html();
            $btn.prop('disabled', true);

            $.ajax({
                url: window.VelorionRoutes.cartAdd,
                type: 'POST',
                data: {
                    _token: window.VelorionRoutes.csrfToken,
                    id: productId,
                    qty: 1
                },
                success: function (res) {
                    $btn.prop('disabled', false);
                    if (res.status === 'success' || res.success) {
                        if (typeof res.count !== 'undefined') {
                            $('.cart-dot').text(res.count);
                        }
                        $btn.addClass('in-cart active').attr('aria-pressed', 'true');
                        if (!$btn.data('default-label')) {
                            $btn.data('default-label', $.trim($btn.text()));
                        }
                        $btn.text('Added to Cart');
                        toastr.success(res.message || 'Product added to cart!');
                        if (isBuyNow) {
                            window.location.href = window.VelorionRoutes.checkout;
                        }
                    } else {
                        toastr.error(res.message || 'Could not add product.');
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false);
                    var msg = 'An error occurred while adding to cart.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    toastr.error(msg);
                }
            });
        });
    </script>

    <!-- GTM EVENT -->
    @if (session()->has('add_to_cart_event'))
        <script>
            (function() {
                var eventData = @json(session('add_to_cart_event'));
                if (typeof dataLayer !== 'undefined') {
                    dataLayer.push({ ecommerce: null });
                    dataLayer.push({
                        'event': 'add_to_cart',
                        'ecommerce': {
                            'currency': 'BDT',
                            'value': eventData.price * eventData.quantity,
                            'items': [{
                                'item_id': String(eventData.id),
                                'item_name': eventData.name,
                                'item_category': eventData.category,
                                'price': eventData.price,
                                'quantity': eventData.quantity
                            }]
                        }
                    });
                }

                if (typeof fbq === 'function') {
                    fbq('track', 'AddToCart', {
                        content_name: eventData.name,
                        content_category: eventData.category,
                        content_ids: [String(eventData.id)],
                        content_type: 'product',
                        value: eventData.price * eventData.quantity,
                        currency: 'BDT'
                    });
                }
            })();
        </script>
    @endif

    @stack('js')
</body>
</html>
