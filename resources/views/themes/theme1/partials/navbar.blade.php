<div class="oc-bd" id="ocBd"></div>
<div class="topbar">
    {{ $settings->shipping_text ?? 'Free Shipping on orders over TK 2000' }}
    @if(!empty($settings?->phone))
        | Hotline: <a href="tel:{{ $settings->phone }}" style="color: #fff; text-decoration: underline;">{{ $settings->phone }}</a>
    @endif
</div>

<!-- HEADER -->
<header class="site-header" id="sHdr">
    <div class="container">
        <!-- DESKTOP: logo | search (center) | icons -->
        <div class="hdr-desktop d-none d-md-flex align-items-center w-100">
            <a style="flex:1;display:flex;align-items:center;" href="{{ route('home') }}">
                @if($settings && $settings->logo)
                    <img src="{{ asset($settings->logo) }}" alt="{{ $settings->company_name ?? 'Logo' }}" style="height:60px; max-width: 220px; object-fit: contain;">
                @else
                    <img src="{{ asset($assetPath . '/images/stitchman-logo.png') }}" alt="Logo" style="height:60px; max-width: 220px; object-fit: contain;">
                @endif
            </a>
            <div class="hdr-search position-relative">
                <form action="{{ route('shop') }}" method="GET">
                    <input type="text" placeholder="Search for products" id="liveSearchDesktop" name="search" value="{{ request('search') }}" autocomplete="off" />
                    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>

                    <!-- Suggestions Dropdown -->
                    <div class="search-suggestions" id="suggestionsDesktop">
                        @if(($popularSearches ?? collect())->isNotEmpty())
                            <div class="p-2 border-bottom">
                                <h6 class="popular-title mb-2 text-muted small fw-bold">Popular searches</h6>
                                <div class="tags-container d-flex flex-wrap gap-1">
                                    @foreach($popularSearches->take(5) as $popTerm)
                                        <a href="{{ route('shop', ['search' => is_string($popTerm) ? $popTerm : ($popTerm->term ?? '')]) }}" class="search-tag badge bg-light text-dark border">
                                            {{ is_string($popTerm) ? $popTerm : ($popTerm->term ?? '') }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Desktop Live Search Results -->
                        <div id="searchResultDesktop"></div>
                    </div>
                </form>
            </div>
            <div style="flex:1;display:flex;justify-content:flex-end;">
                <div class="hdr-icons">
                    <div class="hdr-icon">
                        <i class="fa-regular fa-user"></i>
                        @auth
                            <a href="{{ route('my.account') }}">
                                <span>{{ Str::limit(Auth::user()->name, 12) }}</span>
                            </a>
                        @else
                            <a href="#log" data-bs-toggle="modal">
                                <span>Login</span>
                            </a>
                        @endauth
                    </div>

                    @php
                        $cartCount = 0;
                        try {
                            $cartCount = \Cart::session(Auth::id() ?? session()->getId())->getContent()->count();
                        } catch (\Exception $e) {}
                    @endphp
                    <a href="{{ route('checkout') }}" class="hdr-icon" id="dCartIcon" style="position:relative;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-garden-cart">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M15 17.5a2.5 2.5 0 1 0 5 0a2.5 2.5 0 1 0 -5 0" />
                            <path d="M6 8v11a1 1 0 0 0 1.806 .591l3.694 -5.091v.055" />
                            <path d="M6 8h15l-3.5 7l-7.1 -.747a4 4 0 0 1 -3.296 -2.493l-2.853 -7.13a1 1 0 0 0 -.928 -.63h-1.323" />
                        </svg>
                        <div class="cart-dot">{{ $cartCount }}</div>
                    </a>
                    <div class="hdr-icon" id="dMenuBtn">
                        <i class="fa-solid fa-bars" style="font-size:20px;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- MOBILE: hamburger | logo (center) | search + cart -->
        <div class="hdr-mobile d-flex d-md-none align-items-center w-100">
            <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center;">
                <div class="hdr-icon" id="catMenuPanelBtn">
                    <i class="fa-solid fa-bars" style="font-size:1.3rem;"></i>
                </div>
            </div>
            <a style="flex: 0 0 auto; display: flex; justify-content: center; align-items: center;" href="{{ route('home') }}">
                @if($settings && $settings->logo)
                    <img src="{{ asset($settings->logo) }}" alt="{{ $settings->company_name ?? 'Logo' }}" style="height:55px; max-width: 170px; object-fit: contain;">
                @else
                    <img src="{{ asset($assetPath . '/images/stitchman-logo.png') }}" alt="Logo" style="height:55px; max-width: 170px; object-fit: contain;">
                @endif
            </a>
            <div style="flex: 1; display: flex; justify-content: flex-end; align-items: center;">
                <div class="hdr-icons" style="gap:14px;">
                    <div class="hdr-icon" id="mobSBtn">
                        <i class="fa-solid fa-magnifying-glass" style="font-size:1.2rem;"></i>
                    </div>
                    <a href="{{ route('checkout') }}" class="hdr-icon" id="mobCartBtn" style="position:relative;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-garden-cart">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M15 17.5a2.5 2.5 0 1 0 5 0a2.5 2.5 0 1 0 -5 0" />
                            <path d="M6 8v11a1 1 0 0 0 1.806 .591l3.694 -5.091v.055" />
                            <path d="M6 8h15l-3.5 7l-7.1 -.747a4 4 0 0 1 -3.296 -2.493l-2.853 -7.13a1 1 0 0 0 -.928 -.63h-1.323" />
                        </svg>
                        <div class="cart-dot">{{ $cartCount }}</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- MAIN NAV -->
<nav class="main-nav d-none d-md-flex" id="mNav">
    <div class="container inner">
        <button class="cat-btn" id="catPanelBtn"><i class="fa-solid fa-bars"></i> Shop by Categories</button>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'active' : '' }}">Shop</a></li>
            @foreach (($categories ?? collect())->take(5) as $category)
                <li><a href="{{ route('shop', ['category' => $category->slug]) }}">{{ $category->name }}</a></li>
            @endforeach
            <li class="nav-drop">
                <a href="#">Shopping Cart</a>
                <div class="drop-menu">
                    <a href="{{ route('cart') }}">View Cart</a>
                    <a href="{{ route('checkout') }}">Checkout</a>
                    <a href="{{ route('track.order') }}">Track Order</a>
                </div>
            </li>
            <li><a href="{{ route('contacts') }}">Contact Us</a></li>
        </ul>
    </div>
</nav>

<!-- CATEGORIES OFFCANVAS -->
<aside class="oc-panel" id="catPanel">
    <div class="oc-hd">
        <div class="oc-ttl"><i class="fa-solid fa-list-ul"></i> Categories</div>
        <button class="oc-x" id="ocXCat"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="oc-body">
        @foreach (($categories ?? collect()) as $category)
            <a class="oc-item" href="{{ route('shop', ['category' => $category->slug]) }}">
                {{ $category->name }}<span class="ct"> {{ $category->product()->count() }}</span>
            </a>
        @endforeach
    </div>
</aside>

<!-- CATEGORIES & MENU OFFCANVAS -->
<aside class="oc-panel" id="catMenuPanel">
    <div class="oc-hd d-flex align-items-center justify-content-between border-bottom">
        <ul class="nav nav-tabs border-0" id="mobileTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="nav-tab" data-bs-toggle="tab" data-bs-target="#panelNav"
                    type="button" role="tab" aria-controls="panelNav" aria-selected="true">
                    <i class="fa-solid fa-bars"></i> Menu
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="cat-tab" data-bs-toggle="tab" data-bs-target="#panelCat" type="button"
                    role="tab" aria-controls="panelCat" aria-selected="false">
                    Categories +
                </button>
            </li>
        </ul>
        <button type="button" class="oc-x btn border-0 p-0" id="ocXMenu"><i class="fa-solid fa-xmark fs-5"></i></button>
    </div>

    <div class="oc-body">
        <div class="tab-content" id="mobileTabContent">
            <!-- Menu Panel -->
            <div class="tab-pane fade show active" id="panelNav" role="tabpanel" aria-labelledby="nav-tab">
                <a href="{{ route('home') }}" class="oc-menu-item {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('shop') }}" class="oc-menu-item {{ request()->routeIs('shop') ? 'active' : '' }}">Shop</a>
                @foreach (($categories ?? collect())->take(6) as $category)
                    <a href="{{ route('shop', ['category' => $category->slug]) }}" class="oc-menu-item">
                        {{ $category->name }}
                    </a>
                @endforeach
                <div class="oc-menu-dropdown">
                    <button class="oc-menu-dropdown-toggle">
                        Shopping Cart <i class="fa-solid fa-plus ms-auto toggle-icon"></i>
                    </button>
                    <div class="oc-menu-dropdown-content">
                        <a href="{{ route('cart') }}">View Cart</a>
                        <a href="{{ route('checkout') }}">Checkout</a>
                        <a href="{{ route('track.order') }}">Track Order</a>
                    </div>
                </div>
                <a href="{{ route('contacts') }}" class="oc-menu-item">Contact Us</a>
                @auth
                    <a href="{{ route('my.account') }}" class="oc-menu-item"><i class="fa-regular fa-user me-2"></i>My Account</a>
                @else
                    <a href="#log" data-bs-toggle="modal" class="oc-menu-item"><i class="fa-regular fa-user me-2"></i>Login / Register</a>
                @endauth
            </div>
            <!-- Categories Panel -->
            <div class="tab-pane fade" id="panelCat" role="tabpanel" aria-labelledby="cat-tab">
                @foreach (($categories ?? collect()) as $category)
                    <a href="{{ route('shop', ['category' => $category->slug]) }}" class="oc-item">
                        {{ $category->name }}<span class="ct"> {{ $category->product()->count() }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</aside>

<!-- MOBILE SEARCH PANEL -->
<div class="s-panel" id="sPanel" aria-label="Search">
    <form action="{{ route('shop') }}" method="GET">
        <div class="s-hd">
            <h6>Search Products</h6>
            <button type="button" class="oc-x" id="sPanelX"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="s-in">
            <input type="text" name="search" id="liveSearchMobile" placeholder="e.g. shirt, pant, shoe..." value="{{ request('search') }}" autocomplete="off" />
        </div>
        @if(($popularSearches ?? collect())->isNotEmpty())
            <div class="s-tags">
                <p>Popular</p>
                @foreach($popularSearches->take(6) as $popTerm)
                    <a href="{{ route('shop', ['search' => is_string($popTerm) ? $popTerm : ($popTerm->term ?? '')]) }}" class="stag search-tag">
                        {{ is_string($popTerm) ? $popTerm : ($popTerm->term ?? '') }}
                    </a>
                @endforeach
            </div>
        @endif
        <!-- Mobile Live Search Results -->
        <div id="searchResultMobile" class="px-2"></div>
    </form>
</div>

<button type="button" id="scrollToTopBtn" class="btn btn-dark btn-scroll-top" aria-label="Scroll to top">
    <i class="fa-solid fa-arrow-up"></i>
</button>

@push('js')
<script>
    $(document).ready(function () {
        const $body = $('body');
        const $ocBd = $('#ocBd');
        let compactModeActive = false;

        const isDesktop = () => window.matchMedia('(min-width: 768px)').matches;

        function smoothTo(id) {
            if (!id) return;
            const el = document.getElementById(id);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        function openPanel($panel, focusInput = null) {
            $panel.addClass('open');
            $ocBd.addClass('show');
            $body.css('overflow', 'hidden');
            if (focusInput) {
                setTimeout(() => $(focusInput).focus(), 260);
            }
        }

        function closeAllPanels() {
            $('.oc-panel, #sPanel').removeClass('open');
            $ocBd.removeClass('show');
            $body.css('overflow', '');
        }

        $('#catPanelBtn, #openMobCat').on('click', () => openPanel($('#catPanel')));
        $('#catMenuPanelBtn, #openMobHome').on('click', () => openPanel($('#catMenuPanel')));
        $('#mobSBtn, #openMobSearch').on('click', () => openPanel($('#sPanel'), '#liveSearchMobile'));
        $('.oc-x, #sPanelX, #ocBd').on('click', closeAllPanels);

        $('.oc-item[data-go]').on('click', function () {
            const targetId = $(this).data('go');
            closeAllPanels();
            setTimeout(() => smoothTo(targetId), 340);
        });

        $('.oc-menu-dropdown-toggle').on('click', function (e) {
            e.preventDefault();
            const $parent = $(this).parent('.oc-menu-dropdown');
            const $content = $parent.find('.oc-menu-dropdown-content');
            const $icon = $(this).find('.toggle-icon');

            $('.oc-menu-dropdown').not($parent).removeClass('open')
                .find('.oc-menu-dropdown-content').slideUp(250);
            $('.oc-menu-dropdown').not($parent)
                .find('.toggle-icon').removeClass('fa-minus').addClass('fa-plus');

            $parent.toggleClass('open');
            $content.slideToggle(250);
            $icon.toggleClass('fa-plus fa-minus');
        });

        function setDesktopMenuState() {
            if (!isDesktop()) {
                $body.removeClass('nav-compact', 'nav-expanded');
                $('#dMenuBtn').removeClass('active is-open');
                compactModeActive = false;
                return;
            }

            const y = window.scrollY;
            if (!compactModeActive && y > 120) compactModeActive = true;
            if (compactModeActive && y < 70) compactModeActive = false;

            $body.toggleClass('nav-compact', compactModeActive);
            $('#dMenuBtn').toggleClass('active', compactModeActive);

            if (!compactModeActive) {
                $body.removeClass('nav-expanded');
                $('#dMenuBtn').removeClass('is-open');
            }
        }

        $('#dMenuBtn').on('click', function () {
            if (!isDesktop() || !$body.hasClass('nav-compact')) return;
            $body.toggleClass('nav-expanded');
            $(this).toggleClass('is-open', $body.hasClass('nav-expanded'));
        });

        window.addEventListener('scroll', () => {
            $('#sHdr').toggleClass('scrolled', window.scrollY > 10);
            setDesktopMenuState();
        }, { passive: true });

        window.addEventListener('resize', setDesktopMenuState);
        setDesktopMenuState();

        // Scroll to Top
        const $scrollTopBtn = $('#scrollToTopBtn');
        $(window).on('scroll', function () {
            if ($(this).scrollTop() > 300) {
                $scrollTopBtn.addClass('show');
            } else {
                $scrollTopBtn.removeClass('show');
            }
        });
        $scrollTopBtn.on('click', function (e) {
            e.preventDefault();
            $('html, body').animate({ scrollTop: 0 }, 'smooth');
        });

        // Live Search AJAX
        var searchTimer;
        function doLiveSearch(inputSelector, resultSelector, containerSelector) {
            $(inputSelector).on('keyup input', function () {
                var query = $(this).val().trim();
                clearTimeout(searchTimer);
                if (query.length < 2) {
                    if (containerSelector) $(containerSelector).removeClass('show');
                    $(resultSelector).html('');
                    return;
                }
                searchTimer = setTimeout(function () {
                    $.ajax({
                        url: window.VelorionRoutes.searchSuggest || '{{ route("search.suggest") }}',
                        data: { query: query },
                        dataType: 'html',
                        success: function (html) {
                            $(resultSelector).html(html);
                            if (containerSelector) $(containerSelector).addClass('show');
                        },
                        error: function () {
                            $(resultSelector).empty();
                            if (containerSelector) $(containerSelector).removeClass('show');
                        }
                    });
                }, 300);
            });
        }

        doLiveSearch('#liveSearchDesktop', '#searchResultDesktop', '#suggestionsDesktop');
        doLiveSearch('#liveSearchMobile', '#searchResultMobile', null);

        $(document).on('click', function (e) {
            if (!$(e.target).closest('.hdr-search').length) {
                $('#suggestionsDesktop').removeClass('show');
            }
        });
    });
</script>
@endpush
