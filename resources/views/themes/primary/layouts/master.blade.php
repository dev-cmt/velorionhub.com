<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="format-detection" content="telephone=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {!! $seotags ?? '' !!}
	{!! $breadcrumbs ?? '' !!}
	{!! $jsonld ?? '' !!}

    <!-- Favicon and Touch Icons  -->
    @if($settings && $settings->favicon)
    <link rel="icon" type="image/png" href="{{ asset($settings->favicon) }}">
    <link href="{{ asset($settings->favicon) }}" rel="shortcut icon">
    <link href="{{ asset($settings->favicon) }}" rel="apple-touch-icon-precomposed">
    @else
    <link rel="icon" type="image/png" href="{{asset($assetPath)}}/favicon.png">
    <link href="{{asset($assetPath)}}/images/logo/short-logo.svg" rel="shortcut icon">
    <link href="{{asset($assetPath)}}/images/logo/short-logo.svg" rel="apple-touch-icon-precomposed">
    @endif

    <!-- fonts -->
    <link rel="stylesheet" href="{{asset($assetPath)}}/fonts/font.css">
    <link rel="stylesheet" href="{{asset($assetPath)}}/icons/icomoon/style.css">
    <!-- css -->
    <link rel="stylesheet" href="{{asset($assetPath)}}/css/sib-styles.css">
    <link rel="stylesheet" href="{{asset($assetPath)}}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{asset($assetPath)}}/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{asset($assetPath)}}/css/animate.css">
    <link rel="stylesheet" href="{{asset($assetPath)}}/css/toastr.min.css">

    @stack('css')
    <link rel="stylesheet" href="{{asset($assetPath)}}/css/styles.css" type="text/css">

    <!-- FACEBOOK PIXEL -->
    {!! $settings->fb_pixel ?? null !!}
    <!-- GTM HEAD -->
    {!! $settings->gtm_head ?? null !!}
</head>
<body class="preload-wrapper popup-loader">
    <!-- GTM BODY -->
    {!! $settings->gtm_body ?? null !!}

    <!-- Scroll Top -->
    <button id="goTop">
        <span class="border-progress"></span>
        <i class="icon icon-arrow-right"></i>
    </button>

    @if($settings && $settings->is_loading)
    <!-- preload -->
    <div class="preload preload-container" id="preload">
        <div class="preload-logo">
            <div class="spinner"></div>
        </div>
    </div>
    <!-- /preload -->
    @endif

    <div id="wrapper">
        <!-- Start of Header -->
        @include($filePath . '.partials.navbar')
        <!-- End of Header -->

        <!-- Start of Main -->
        {{ $slot }}
        <!-- End of Main -->

        <!-- Start of Footer -->
        @include($filePath . '.partials.footer')
        <!-- End of Footer -->
    </div>

    <!-- modals -->
    @include($filePath . '.partials.modals')
    <!-- modals / end -->

    <!-- Javascript -->
    <script src="{{asset($assetPath)}}/js/jquery.min.js"></script>
    <script src="{{asset($assetPath)}}/js/bootstrap.min.js"></script>
    <script src="{{asset($assetPath)}}/js/swiper-bundle.min.js"></script>
    <script src="{{asset($assetPath)}}/js/carousel.js"></script>
    <script src="{{asset($assetPath)}}/js/bootstrap-select.min.js"></script>
    <script src="{{asset($assetPath)}}/js/lazysize.min.js"></script>
    <script src="{{asset($assetPath)}}/js/count-down.js"></script>
    <script src="{{asset($assetPath)}}/js/wow.min.js"></script>
    <script src="{{asset($assetPath)}}/js/multiple-modal.js"></script>
    <script src="{{asset($assetPath)}}/js/infinityslide.js"></script>
    <script src="{{asset($assetPath)}}/js/toastr.min.js"></script>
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
            noImage: "{{ asset('images/no-image.jpg') }}",
            csrfToken: "{{ csrf_token() }}",
        };
    </script>
    <script src="{{asset($assetPath)}}/js/main.js"></script>
    <script src="{{asset($assetPath)}}/js/storefront.js"></script>
    <script src="{{asset($assetPath)}}/js/sibforms.js" defer></script>
    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-bottom-left',
            timeOut: 3000,
            showMethod: 'slideDown',
            hideMethod: 'slideUp',
        };
    </script>

    <!-- GTM EVENT -->
    @if (session()->has('add_to_cart_event'))
        <script>
            (function() {
                var eventData = @json(session('add_to_cart_event'));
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
