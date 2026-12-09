<aside class="app-sidebar sticky" id="sidebar">
    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="{{ route('dashboard') }}" class="header-logo">
            <img src="{{ asset($settings ? $settings->logo_light : '') }}" alt="logo" class="desktop-logo">
            <img src="{{ asset($settings ? $settings->logo_dark : '') }}" alt="logo" class="toggle-logo">
            <img src="{{ asset($settings ? $settings->logo_light : '') }}" alt="logo" class="desktop-dark">
            <img src="{{ asset($settings ? $settings->logo_light : '') }}" alt="logo" class="toggle-dark">
            <img src="{{ asset($settings ? $settings->logo_dark : '') }}" alt="logo" class="desktop-white">
            <img src="{{ asset($settings ? $settings->logo_dark : '') }}" alt="logo" class="toggle-white">
        </a>
        <!-- Sidebar toggle button -->
        <button type="button" aria-label="Toggle Sidebar" title="Toggle Sidebar" class="sidebar-edge-toggle" id="sidebarEdgeToggle">
            <span class="sidebar-edge-toggle__lines" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </button>
    </div>
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">

        <!-- Menu Search -->
        <div class="sidebar-menu-search px-3 pt-3 pb-2">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 ps-2 pe-1">
                    <i class="bx bx-search text-muted fs-16"></i>
                </span>
                <input type="text" id="sidebarMenuSearch" class="form-control border-start-0 ps-1" placeholder="Search menu...">
            </div>
        </div>

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>

            <ul class="main-menu">

                {{-- ========================================================================= --}}
                {{-- 1. CORE & POS --}}
                {{-- ========================================================================= --}}

                <!-- Dashboard -->
                @can('view dashboard')
                <li class="slide">
                    <a href="{{ route('dashboard') }}" class="side-menu__item {{ Request::is('dashboard') ? 'active' : '' }}">
                        <i class="bx bxs-dashboard side-menu__icon"></i>
                        <span class="side-menu__label">Dashboard</span>
                    </a>
                </li>
                @endcan

                <!-- Stores / Warehouses -->
                @can('view stores')
                <li class="slide">
                    <a href="{{ route('stores.index') }}" class="side-menu__item {{ Request::is('stores*') ? 'active' : '' }}">
                        <i class="bx bx-store side-menu__icon"></i>
                        <span class="side-menu__label">Store Config</span>
                    </a>
                </li>
                @endcan

                <!-- POS Dropdown -->
                <li class="slide has-sub {{ Request::is('pos*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('pos*') ? 'active' : '' }}">
                        <i class="bx bx-desktop side-menu__icon"></i>
                        <span class="side-menu__label">POS</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide {{ Request::is('pos/counter*') ? 'active' : '' }}">
                            <a href="{{ Route::has('pos.create') ? route('pos.create') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('pos/counter*') ? 'active' : '' }}">Counter Sale</a>
                        </li>
                        <li class="slide {{ Request::is('pos/held-bills*') ? 'active' : '' }}">
                            <a href="{{ Route::has('pos.held-bills') ? route('pos.held-bills') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('pos/held-bills*') ? 'active' : '' }}">Held Bills</a>
                        </li>
                        <li class="slide {{ Request::is('pos/shifts*') ? 'active' : '' }}">
                            <a href="{{ Route::has('pos.shifts') ? route('pos.shifts') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('pos/shifts*') ? 'active' : '' }}">Shifts & Cash Drawer</a>
                        </li>
                        <li class="slide {{ Request::is('pos/history*') ? 'active' : '' }}">
                            <a href="{{ Route::has('pos.history') ? route('pos.history') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('pos/history*') ? 'active' : '' }}">POS Sales History</a>
                        </li>
                        <li class="slide {{ Request::is('pos/settings*') ? 'active' : '' }}">
                            <a href="{{ Route::has('pos.settings') ? route('pos.settings') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('pos/settings*') ? 'active' : '' }}">POS Settings</a>
                        </li>
                    </ul>
                </li>

                {{-- ========================================================================= --}}
                {{-- 2. SALES & ORDERS --}}
                {{-- ========================================================================= --}}

                <li class="slide has-sub {{ Request::is('orders*') || Request::is('skip-orders*') || Request::is('sale-requisitions*') || Request::is('sale-approve*') || Request::is('handover*') || Request::is('return_receive*') || Request::is('customers*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('orders*') || Request::is('skip-orders*') || Request::is('sale-requisitions*') || Request::is('sale-approve*') || Request::is('handover*') || Request::is('return_receive*') || Request::is('customers*') ? 'active' : '' }}">
                        <i class="bx bx-cart side-menu__icon"></i>
                        <span class="side-menu__label">Sales & Orders</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        @can('view orders')
                        <li class="slide {{ Request::is('orders*') ? 'active' : '' }}">
                            <a href="{{ route('orders.index') }}" class="side-menu__item {{ Request::is('orders*') ? 'active' : '' }}">Orders</a>
                        </li>
                        @endcan

                        <li class="slide {{ Request::is('skip-orders*') ? 'active' : '' }}">
                            <a href="{{ Route::has('skip.orders') ? route('skip.orders') : (Route::has('incomplete.orders') ? route('incomplete.orders') : 'javascript:void(0);') }}" class="side-menu__item {{ Request::is('skip-orders*') ? 'active' : '' }}">Incomplete Orders</a>
                        </li>

                        <li class="slide {{ Request::is('orders/duplicates*') ? 'active' : '' }}">
                            <a href="{{ Route::has('orders.duplicates') ? route('orders.duplicates') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('orders/duplicates*') ? 'active' : '' }}">Duplicate Orders</a>
                        </li>

                        @can('view sale requisition')
                        <li class="slide {{ Request::is('sale-requisitions*') ? 'active' : '' }}">
                            <a href="{{ route('sale-requisitions.index') }}" class="side-menu__item {{ Request::is('sale-requisitions*') ? 'active' : '' }}">Sale Quotation</a>
                        </li>
                        @endcan

                        @can('view sale approve')
                        <li class="slide {{ Request::is('sale-approve*') ? 'active' : '' }}">
                            <a href="{{ route('sale-approve.index') }}" class="side-menu__item {{ Request::is('sale-approve*') ? 'active' : '' }}">Sale Approve</a>
                        </li>
                        @endcan

                        @can('view parcel handling')
                        <li class="slide {{ Request::is('handover*') ? 'active' : '' }}">
                            <a href="{{ route('handover') }}" class="side-menu__item {{ Request::is('handover*') ? 'active' : '' }}">Parcel Handover</a>
                        </li>
                        @endcan

                        @can('view return received')
                        <li class="slide {{ Request::is('return_receive*') ? 'active' : '' }}">
                            <a href="{{ route('return.receive') }}" class="side-menu__item {{ Request::is('return_receive*') ? 'active' : '' }}">Return Receive</a>
                        </li>
                        @endcan

                        @can('view customers')
                        <li class="slide {{ Request::is('customers*') ? 'active' : '' }}">
                            <a href="{{ route('customers.index') }}" class="side-menu__item {{ Request::is('customers*') ? 'active' : '' }}">Customers</a>
                        </li>
                        @endcan
                    </ul>
                </li>

                {{-- ========================================================================= --}}
                {{-- 3. CATALOG --}}
                {{-- ========================================================================= --}}

                <li class="slide has-sub {{ Request::is('products*') || Request::is('categories*') || Request::is('attributes*') || Request::is('brands*') || Request::is('units*') || Request::is('warranties*') || Request::is('shipping-classes*') || Request::is('expired-products*') || Request::is('low-stocks*') || Request::is('label-print*') || Request::is('combo-product*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('products*') || Request::is('categories*') || Request::is('attributes*') || Request::is('brands*') || Request::is('units*') || Request::is('warranties*') || Request::is('shipping-classes*') || Request::is('expired-products*') || Request::is('low-stocks*') || Request::is('label-print*') || Request::is('combo-product*') ? 'active' : '' }}">
                        <i class="bx bx-cube side-menu__icon"></i>
                        <span class="side-menu__label">Catalog</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        @can('view products')
                        <li class="slide {{ Request::is('products*') && !Request::is('products/create') ? 'active' : '' }}">
                            <a href="{{ route('products.index') }}" class="side-menu__item {{ Request::is('products*') && !Request::is('products/create') ? 'active' : '' }}">Products List</a>
                        </li>
                        @endcan

                        @can('create products')
                        <li class="slide {{ Request::is('products/create') ? 'active' : '' }}">
                            <a href="{{ route('products.create') }}" class="side-menu__item {{ Request::is('products/create') ? 'active' : '' }}">Create Product</a>
                        </li>

                        <li class="slide {{ Request::is('combo-product*') ? 'active' : '' }}">
                            <a href="{{ Route::has('combo-product.index') ? route('combo-product.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('combo-product*') ? 'active' : '' }}">Combo Products</a>
                        </li>
                        @endcan

                        @can('view expired products')
                        <li class="slide {{ Request::is('expired-products*') ? 'active' : '' }}">
                            <a href="{{ route('expired-products.index') }}" class="side-menu__item {{ Request::is('expired-products*') ? 'active' : '' }}">Expired Products</a>
                        </li>
                        @endcan

                        @can('view low stocks')
                        <li class="slide {{ Request::is('low-stocks*') ? 'active' : '' }}">
                            <a href="{{ route('low-stocks.index') }}" class="side-menu__item {{ Request::is('low-stocks*') ? 'active' : '' }}">Low Stocks</a>
                        </li>
                        @endcan

                        @can('view categories')
                        <li class="slide {{ Request::is('categories*') ? 'active' : '' }}">
                            <a href="{{ route('categories.index') }}" class="side-menu__item {{ Request::is('categories*') ? 'active' : '' }}">Categories</a>
                        </li>
                        @endcan

                        @can('view attributes')
                        <li class="slide {{ Request::is('attributes*') ? 'active' : '' }}">
                            <a href="{{ route('attributes.index') }}" class="side-menu__item {{ Request::is('attributes*') ? 'active' : '' }}">Attributes</a>
                        </li>
                        @endcan

                        @can('view brands')
                        <li class="slide {{ Request::is('brands*') ? 'active' : '' }}">
                            <a href="{{ route('brands.index') }}" class="side-menu__item {{ Request::is('brands*') ? 'active' : '' }}">Brands</a>
                        </li>
                        @endcan

                        @can('view units')
                        <li class="slide {{ Request::is('units*') ? 'active' : '' }}">
                            <a href="{{ route('units.index') }}" class="side-menu__item {{ Request::is('units*') ? 'active' : '' }}">Units</a>
                        </li>
                        @endcan

                        @can('view warranties')
                        <li class="slide {{ Request::is('warranties*') ? 'active' : '' }}">
                            <a href="{{ route('warranties.index') }}" class="side-menu__item {{ Request::is('warranties*') ? 'active' : '' }}">Warranties</a>
                        </li>
                        @endcan

                        @can('view shipping classes')
                        <li class="slide {{ Request::is('shipping-classes*') ? 'active' : '' }}">
                            <a href="{{ route('shipping-classes.index') }}" class="side-menu__item {{ Request::is('shipping-classes*') ? 'active' : '' }}">Shipping Class</a>
                        </li>
                        @endcan

                        @can('view label print')
                        <li class="slide {{ Request::is('label-print*') ? 'active' : '' }}">
                            <a href="{{ route('label-print.index') }}" class="side-menu__item {{ Request::is('label-print*') ? 'active' : '' }}">Label Print</a>
                        </li>
                        @endcan
                    </ul>
                </li>

                {{-- ========================================================================= --}}
                {{-- 4. WAREHOUSE & STOCK --}}
                {{-- ========================================================================= --}}

                <li class="slide has-sub {{ Request::is('suppliers*') || Request::is('purchases*') || Request::is('stock*') || Request::is('damages*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('suppliers*') || Request::is('purchases*') || Request::is('stock*') || Request::is('damages*') ? 'active' : '' }}">
                        <i class="bx bx-buildings side-menu__icon"></i>
                        <span class="side-menu__label">Warehouse</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide {{ Request::is('suppliers*') ? 'active' : '' }}">
                            <a href="{{ route('supplier.index') }}" class="side-menu__item {{ Request::is('suppliers*') ? 'active' : '' }}">Suppliers</a>
                        </li>
                        <li class="slide {{ Request::is('purchases') || (Request::is('purchases*') && !Request::is('purchases/receive*')) ? 'active' : '' }}">
                            <a href="{{ route('purchase.index') }}" class="side-menu__item {{ Request::is('purchases') || (Request::is('purchases*') && !Request::is('purchases/receive*')) ? 'active' : '' }}">Purchases List</a>
                        </li>
                        <li class="slide {{ Request::is('purchases/receive*') ? 'active' : '' }}">
                            <a href="{{ route('purchase.receive.index') }}" class="side-menu__item {{ Request::is('purchases/receive*') ? 'active' : '' }}">Purchase Receive</a>
                        </li>
                        @can('view stock manage')
                        <li class="slide {{ Request::is('stock-manage*') ? 'active' : '' }}">
                            <a href="{{ route('stock-manage.index') }}" class="side-menu__item {{ Request::is('stock-manage*') ? 'active' : '' }}">Stock Control</a>
                        </li>
                        @endcan
                        @can('view stock adjustments')
                        <li class="slide {{ Request::is('stock-adjustment*') ? 'active' : '' }}">
                            <a href="{{ route('stock-adjustment.index') }}" class="side-menu__item {{ Request::is('stock-adjustment*') ? 'active' : '' }}">Stock Adjustments</a>
                        </li>
                        @endcan
                        @can('view stock transfers')
                        <li class="slide {{ Request::is('stock-transfer*') ? 'active' : '' }}">
                            <a href="{{ route('stock-transfer.index') }}" class="side-menu__item {{ Request::is('stock-transfer*') ? 'active' : '' }}">Stock Transfer</a>
                        </li>
                        @endcan
                        <li class="slide {{ Request::is('stock-count*') ? 'active' : '' }}">
                            <a href="{{ Route::has('stock.count.index') ? route('stock.count.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('stock-count*') ? 'active' : '' }}">Stock Count</a>
                        </li>
                        @can('view damages')
                        <li class="slide {{ Request::is('damages*') ? 'active' : '' }}">
                            <a href="{{ route('damages.index') }}" class="side-menu__item {{ Request::is('damages*') ? 'active' : '' }}">Damages</a>
                        </li>
                        @endcan
                    </ul>
                </li>

                {{-- ========================================================================= --}}
                {{-- 5. STOREFRONT CMS --}}
                {{-- ========================================================================= --}}

                <li class="slide has-sub {{ Request::is('page-builder*') || Request::is('home-slides*') || Request::is('promotion-banners*') || Request::is('seo-pages*') || Request::is('blogs*') || Request::is('media*') || Request::is('reviews*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('page-builder*') || Request::is('home-slides*') || Request::is('promotion-banners*') || Request::is('seo-pages*') || Request::is('blogs*') || Request::is('media*') || Request::is('reviews*') ? 'active' : '' }}">
                        <i class="bx bx-globe side-menu__icon"></i>
                        <span class="side-menu__label">Storefront CMS</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        @can('view pages')
                        <li class="slide {{ Request::is('page-builder*') ? 'active' : '' }}">
                            <a href="{{ route('page-builder.admin.pages.index') }}" class="side-menu__item {{ Request::is('page-builder*') ? 'active' : '' }}">Pages & Landing Pages</a>
                        </li>
                        @endcan
                        @if(auth()->user()?->can('view sliders') || auth()->user()?->can('view banners'))
                        <li class="slide {{ Request::is('home-slides*') || Request::is('promotion-banners*') ? 'active' : '' }}">
                            <a href="{{ route('home-slides.index') }}" class="side-menu__item {{ Request::is('home-slides*') || Request::is('promotion-banners*') ? 'active' : '' }}">Sliders &amp; Banners</a>
                        </li>
                        @endif
                        <li class="slide {{ Request::is('cms/themes*') ? 'active' : '' }}">
                            <a href="{{ Route::has('cms.themes') ? route('cms.themes') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('cms/themes*') ? 'active' : '' }}">Themes</a>
                        </li>
                        <li class="slide {{ Request::is('media*') ? 'active' : '' }}">
                            <a href="{{ Route::has('media.index') ? route('media.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('media*') ? 'active' : '' }}">Media</a>
                        </li>
                        @can('view blogs')
                        <li class="slide {{ Request::is('blogs*') ? 'active' : '' }}">
                            <a href="{{ route('blogs.index') }}" class="side-menu__item {{ Request::is('blogs*') ? 'active' : '' }}">Blog Posts</a>
                        </li>
                        @endcan
                        @can('view seo')
                        <li class="slide {{ Request::is('seo-pages*') ? 'active' : '' }}">
                            <a href="{{ route('settings.seo.index') }}" class="side-menu__item {{ Request::is('seo-pages*') ? 'active' : '' }}">SEO Pages</a>
                        </li>
                        @endcan
                        <li class="slide {{ Request::is('reviews*') ? 'active' : '' }}">
                            <a href="{{ Route::has('review.ratings.index') ? route('review.ratings.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('reviews*') ? 'active' : '' }}">Reviews & Testimonials</a>
                        </li>
                        <li class="slide {{ Request::is('newsletter*') ? 'active' : '' }}">
                            <a href="{{ Route::has('newsletter.subscribers') ? route('newsletter.subscribers') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('newsletter*') ? 'active' : '' }}">Newsletter</a>
                        </li>
                    </ul>
                </li>

                {{-- ========================================================================= --}}
                {{-- 6. MARKETING --}}
                {{-- ========================================================================= --}}

                <li class="slide has-sub {{ Request::is('marketing*') || Request::is('coupons*') || Request::is('campaigns*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('marketing*') || Request::is('coupons*') || Request::is('campaigns*') ? 'active' : '' }}">
                        <i class="bx bx-broadcast side-menu__icon"></i>
                        <span class="side-menu__label">Marketing</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide {{ Request::is('coupons*') ? 'active' : '' }}">
                            <a href="{{ Route::has('coupons.index') ? route('coupons.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('coupons*') ? 'active' : '' }}">Coupons</a>
                        </li>
                        <li class="slide {{ Request::is('flash-deals*') ? 'active' : '' }}">
                            <a href="{{ Route::has('flash-deals.index') ? route('flash-deals.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('flash-deals*') ? 'active' : '' }}">Flash Deals</a>
                        </li>
                        <li class="slide {{ Request::is('campaigns*') ? 'active' : '' }}">
                            <a href="{{ Route::has('campaigns.index') ? route('campaigns.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('campaigns*') ? 'active' : '' }}">Campaigns</a>
                        </li>
                        <li class="slide {{ Request::is('marketing/templates*') ? 'active' : '' }}">
                            <a href="{{ Route::has('templates.index') ? route('templates.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('marketing/templates*') ? 'active' : '' }}">Templates</a>
                        </li>
                        <li class="slide {{ Request::is('marketing/sms*') ? 'active' : '' }}">
                            <a href="{{ Route::has('marketing.sms') ? route('marketing.sms') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('marketing/sms*') ? 'active' : '' }}">SMS (History, Config)</a>
                        </li>
                        <li class="slide {{ Request::is('marketing/email*') ? 'active' : '' }}">
                            <a href="{{ Route::has('marketing.email') ? route('marketing.email') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('marketing/email*') ? 'active' : '' }}">Email (History, Config)</a>
                        </li>
                        <li class="slide {{ Request::is('affiliate*') ? 'active' : '' }}">
                            <a href="{{ Route::has('affiliate.index') ? route('affiliate.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('affiliate*') ? 'active' : '' }}">Affiliate</a>
                        </li>
                    </ul>
                </li>

                {{-- ========================================================================= --}}
                {{-- 7. FINANCE --}}
                {{-- ========================================================================= --}}

                <li class="slide has-sub {{ Request::is('finance*') || Request::is('accounts*') || Request::is('expenses*') || Request::is('journals*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('finance*') || Request::is('accounts*') || Request::is('expenses*') || Request::is('journals*') ? 'active' : '' }}">
                        <i class="bx bx-dollar-circle side-menu__icon"></i>
                        <span class="side-menu__label">Finance</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide {{ Request::is('accounts*') ? 'active' : '' }}">
                            <a href="{{ Route::has('account.index') ? route('account.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('accounts*') ? 'active' : '' }}">Payment Accounts</a>
                        </li>
                        <li class="slide {{ Request::is('chart-of-accounts*') ? 'active' : '' }}">
                            <a href="{{ Route::has('chart-of-accounts.index') ? route('chart-of-accounts.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('chart-of-accounts*') ? 'active' : '' }}">Chart of Accounts</a>
                        </li>
                        <li class="slide {{ Request::is('journals*') ? 'active' : '' }}">
                            <a href="{{ Route::has('journal.index') ? route('journal.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('journals*') ? 'active' : '' }}">Journal Entries</a>
                        </li>
                        <li class="slide {{ Request::is('transactions*') ? 'active' : '' }}">
                            <a href="{{ Route::has('transactions.index') ? route('transactions.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('transactions*') ? 'active' : '' }}">Transactions</a>
                        </li>
                        <li class="slide {{ Request::is('expenses') ? 'active' : '' }}">
                            <a href="{{ Route::has('expense.index') ? route('expense.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('expenses') ? 'active' : '' }}">Expenses</a>
                        </li>
                        <li class="slide {{ Request::is('expense_categories*') ? 'active' : '' }}">
                            <a href="{{ Route::has('expense_categories.index') ? route('expense_categories.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('expense_categories*') ? 'active' : '' }}">Expense Categories</a>
                        </li>
                        <li class="slide {{ Request::is('finance/revenue*') ? 'active' : '' }}">
                            <a href="{{ Route::has('finance.revenue') ? route('finance.revenue') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('finance/revenue*') ? 'active' : '' }}">Sales & Revenue</a>
                        </li>
                        <li class="slide {{ Request::is('finance/customer-due*') ? 'active' : '' }}">
                            <a href="{{ Route::has('finance.customer-due') ? route('finance.customer-due') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('finance/customer-due*') ? 'active' : '' }}">Customer Due</a>
                        </li>
                    </ul>
                </li>

                {{-- ========================================================================= --}}
                {{-- 8. HR / CRM --}}
                {{-- ========================================================================= --}}

                <li class="slide has-sub {{ Request::is('employees*') || Request::is('crm*') || Request::is('payroll*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('employees*') || Request::is('crm*') || Request::is('payroll*') ? 'active' : '' }}">
                        <i class="bx bx-group side-menu__icon"></i>
                        <span class="side-menu__label">HR / CRM</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide {{ Request::is('crm/overview*') ? 'active' : '' }}">
                            <a href="{{ Route::has('crm.overview') ? route('crm.overview') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('crm/overview*') ? 'active' : '' }}">CRM Overview</a>
                        </li>
                        <li class="slide {{ Request::is('crm/commission-tiers*') ? 'active' : '' }}">
                            <a href="{{ Route::has('commission.tiers') ? route('commission.tiers') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('crm/commission-tiers*') ? 'active' : '' }}">Commission Tiers</a>
                        </li>
                        @can('view employees')
                        <li class="slide {{ Request::is('employees*') ? 'active' : '' }}">
                            <a href="{{ route('employees.index') }}" class="side-menu__item {{ Request::is('employees*') ? 'active' : '' }}">Employees</a>
                        </li>
                        @endcan
                        <li class="slide {{ Request::is('payroll*') ? 'active' : '' }}">
                            <a href="{{ Route::has('payroll.salary') ? route('payroll.salary') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('payroll*') ? 'active' : '' }}">Employee Salary</a>
                        </li>
                    </ul>
                </li>

                {{-- ========================================================================= --}}
                {{-- 9. REPORTS & ANALYTICS --}}
                {{-- ========================================================================= --}}

                <!-- Reports Dropdown -->
                <li class="slide has-sub {{ Request::is('report*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('report*') ? 'active' : '' }}">
                        <i class="bx bxs-report side-menu__icon"></i>
                        <span class="side-menu__label">Reports</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide {{ Request::is('report/product_wise_sales*') || Request::is('report/sales*') ? 'active' : '' }}">
                            <a href="{{ Route::has('report.product.wise.sales') ? route('report.product.wise.sales') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('report/product_wise_sales*') || Request::is('report/sales*') ? 'active' : '' }}">Sales (Order / Product)</a>
                        </li>
                        <li class="slide {{ Request::is('report/profit_loss*') ? 'active' : '' }}">
                            <a href="{{ Route::has('report.profit_loss') ? route('report.profit_loss') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('report/profit_loss*') ? 'active' : '' }}">Profit / Loss</a>
                        </li>
                        <li class="slide {{ Request::is('report/stocks*') ? 'active' : '' }}">
                            <a href="{{ Route::has('report.stocks') ? route('report.stocks') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('report/stocks*') ? 'active' : '' }}">Stock Report</a>
                        </li>
                        <li class="slide {{ Request::is('report/expenses*') ? 'active' : '' }}">
                            <a href="{{ Route::has('report.expenses') ? route('report.expenses') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('report/expenses*') ? 'active' : '' }}">Expense Report</a>
                        </li>
                        <li class="slide {{ Request::is('report/due*') ? 'active' : '' }}">
                            <a href="{{ Route::has('report.due') ? route('report.due') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('report/due*') ? 'active' : '' }}">Due Report</a>
                        </li>
                        <li class="slide {{ Request::is('report/parcel-handover*') || Request::is('report/return-received*') ? 'active' : '' }}">
                            <a href="{{ Route::has('report.parcel.handover') ? route('report.parcel.handover') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('report/parcel-handover*') || Request::is('report/return-received*') ? 'active' : '' }}">Courier / Parcel / Return</a>
                        </li>
                        <li class="slide {{ Request::is('report/transactions*') ? 'active' : '' }}">
                            <a href="{{ Route::has('report.account.transactions') ? route('report.account.transactions') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('report/transactions*') ? 'active' : '' }}">Account Transactions</a>
                        </li>
                        <li class="slide {{ Request::is('report/employees*') ? 'active' : '' }}">
                            <a href="{{ Route::has('report.employees.status.source') ? route('report.employees.status.source') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('report/employees*') ? 'active' : '' }}">Employees</a>
                        </li>
                    </ul>
                </li>

                <!-- Analytics Dropdown -->
                <li class="slide has-sub {{ Request::is('analytics*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('analytics*') ? 'active' : '' }}">
                        <i class="bx bx-line-chart side-menu__icon"></i>
                        <span class="side-menu__label">Analytics</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide {{ Request::is('analytics/visitors*') ? 'active' : '' }}">
                            <a href="{{ Route::has('analytics.visitors') ? route('analytics.visitors') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('analytics/visitors*') ? 'active' : '' }}">Visitors</a>
                        </li>
                        <li class="slide {{ Request::is('analytics/ip*') ? 'active' : '' }}">
                            <a href="{{ Route::has('analytics.ip') ? route('analytics.ip') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('analytics/ip*') ? 'active' : '' }}">IP Address</a>
                        </li>
                        <li class="slide {{ Request::is('analytics/devices*') ? 'active' : '' }}">
                            <a href="{{ Route::has('analytics.devices') ? route('analytics.devices') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('analytics/devices*') ? 'active' : '' }}">Devices</a>
                        </li>
                    </ul>
                </li>

                <!-- Customer Service (Tickets) -->
                @can('view tickets')
                <li class="slide has-sub {{ Request::is('service-tickets*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('service-tickets*') ? 'active' : '' }}">
                        <i class="bx bx-support side-menu__icon"></i>
                        <span class="side-menu__label">Service Tickets</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide {{ Request::is('service-tickets') ? 'active' : '' }}">
                            <a href="{{ route('service-tickets.index') }}" class="side-menu__item {{ Request::is('service-tickets') ? 'active' : '' }}">Tickets List</a>
                        </li>
                        <li class="slide {{ Request::is('service-tickets/create') ? 'active' : '' }}">
                            <a href="{{ route('service-tickets.create') }}" class="side-menu__item {{ Request::is('service-tickets/create') ? 'active' : '' }}">Add Ticket</a>
                        </li>
                    </ul>
                </li>
                @endcan

                {{-- ========================================================================= --}}
                {{-- 10. SETTINGS --}}
                {{-- ========================================================================= --}}


                <li class="slide has-sub {{ Request::is('general-settings*') || Request::is('system-settings*') || Request::is('system-settings*') || Request::is('financial-settings*') || Request::is('other-settings*') || Request::is('shipping_methods*') || Request::is('payment_methods*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('general-settings*') || Request::is('system-settings*') || Request::is('system-settings*') || Request::is('financial-settings*') || Request::is('other-settings*') || Request::is('shipping_methods*') || Request::is('payment_methods*') ? 'active' : '' }}">
                        <i class="bx bx-cog side-menu__icon"></i>
                        <span class="side-menu__label">Settings</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        @can('view settings')
                        <li class="slide {{ Request::is('general-settings*') ? 'active' : '' }}">
                            <a href="{{ route('setting.index') }}" class="side-menu__item {{ Request::is('general-settings*') ? 'active' : '' }}">General Settings</a>
                        </li>
                        @endcan
                        @can('view settings website')
                        <li class="slide {{ Request::is('system-settings*') ? 'active' : '' }}">
                            <a href="{{ route('system-settings.index') }}" class="side-menu__item {{ Request::is('system-settings*') ? 'active' : '' }}">System Settings</a>
                        </li>
                        @endcan
                        <li class="slide {{ Request::is('print-settings*') ? 'active' : '' }}">
                            <a href="{{ Route::has('print-settings.index') ? route('print-settings.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('print-settings*') ? 'active' : '' }}">Print Layout</a>
                        </li>
                        @can('view settings financial')
                        <li class="slide {{ Request::is('financial-settings*') ? 'active' : '' }}">
                            <a href="{{ route('financial-settings.index') }}" class="side-menu__item {{ Request::is('financial-settings*') ? 'active' : '' }}">Payment Method</a>
                        </li>
                        @endcan
                        <li class="slide {{ Request::is('shipping_methods*') ? 'active' : '' }}">
                            <a href="{{ Route::has('shipping_methods.index') ? route('shipping_methods.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('shipping_methods*') ? 'active' : '' }}">Shipping Method</a>
                        </li>
                        <li class="slide {{ Request::is('email-notification*') ? 'active' : '' }}">
                            <a href="{{ Route::has('email-settings.index') ? route('email-settings.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('email-notification*') ? 'active' : '' }}">Email Notification</a>
                        </li>
                        @can('view settings other')
                        <li class="slide {{ Request::is('other-settings*') ? 'active' : '' }}">
                            <a href="{{ route('other-settings.index') }}" class="side-menu__item {{ Request::is('other-settings*') ? 'active' : '' }}">Store Type / Other</a>
                        </li>
                        @endcan
                    </ul>
                </li>

                {{-- ========================================================================= --}}
                {{-- 11. ADMINISTRATION --}}
                {{-- ========================================================================= --}}


                <li class="slide has-sub {{ Request::is('users*') || Request::is('roles*') || Request::is('developer-api*') || Request::is('couriers*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('users*') || Request::is('roles*') || Request::is('developer-api*') || Request::is('couriers*') ? 'active' : '' }}">
                        <i class="bx bx-shield-quarter side-menu__icon"></i>
                        <span class="side-menu__label">Administration</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        @can('view users')
                        <li class="slide {{ Request::is('users*') ? 'active' : '' }}">
                            <a href="{{ route('users.index') }}" class="side-menu__item {{ Request::is('users*') ? 'active' : '' }}">Users / Staff</a>
                        </li>
                        @endcan
                        @can('view roles')
                        <li class="slide {{ Request::is('roles*') ? 'active' : '' }}">
                            <a href="{{ route('roles.index') }}" class="side-menu__item {{ Request::is('roles*') ? 'active' : '' }}">Roles & Permissions</a>
                        </li>
                        @endcan
                        <li class="slide {{ Request::is('admin/devices-block*') ? 'active' : '' }}">
                            <a href="{{ Route::has('admin.devices.block') ? route('admin.devices.block') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('admin/devices-block*') ? 'active' : '' }}">Devices Block</a>
                        </li>
                        <li class="slide {{ Request::is('admin/numbers-block*') ? 'active' : '' }}">
                            <a href="{{ Route::has('admin.numbers.block') ? route('admin.numbers.block') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('admin/numbers-block*') ? 'active' : '' }}">Numbers Block</a>
                        </li>
                        <li class="slide {{ Request::is('couriers*') ? 'active' : '' }}">
                            <a href="{{ Route::has('couriers.index') ? route('couriers.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('couriers*') ? 'active' : '' }}">Courier API</a>
                        </li>
                        @can('view developer api')
                        <li class="slide {{ Request::is('developer-api*') ? 'active' : '' }}">
                            <a href="{{ route('developer-api.index') }}" class="side-menu__item {{ Request::is('developer-api*') ? 'active' : '' }}">Developer API</a>
                        </li>
                        @endcan
                        <li class="slide {{ Request::is('recycle-bin*') ? 'active' : '' }}">
                            <a href="{{ Route::has('recycle-bin.index') ? route('recycle-bin.index') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('recycle-bin*') ? 'active' : '' }}">Recycle Bin</a>
                        </li>
                    </ul>
                </li>

                {{-- ========================================================================= --}}
                {{-- 12. SAAS (OPTIONAL) --}}
                {{-- ========================================================================= --}}
                <li class="slide has-sub {{ Request::is('saas*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ Request::is('saas*') ? 'active' : '' }}">
                        <i class="bx bx-cloud side-menu__icon"></i>
                        <span class="side-menu__label">SaaS <small class="text-muted">(optional)</small></span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide {{ Request::is('saas/pricing-tier*') ? 'active' : '' }}">
                            <a href="{{ Route::has('saas.pricing-tier') ? route('saas.pricing-tier') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('saas/pricing-tier*') ? 'active' : '' }}">Pricing Tier</a>
                        </li>
                        <li class="slide {{ Request::is('saas/billings*') ? 'active' : '' }}">
                            <a href="{{ Route::has('saas.billings') ? route('saas.billings') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('saas/billings*') ? 'active' : '' }}">Billings</a>
                        </li>
                        <li class="slide {{ Request::is('saas/recharge*') ? 'active' : '' }}">
                            <a href="{{ Route::has('saas.recharge') ? route('saas.recharge') : 'javascript:void(0);' }}" class="side-menu__item {{ Request::is('saas/recharge*') ? 'active' : '' }}">Recharge</a>
                        </li>
                    </ul>
                </li>

            </ul>

            <div class="slide-right" id="slide-right">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg>
            </div>
        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>


<style>
    .sidebar-menu-search .input-group {
        background: rgba(255, 255, 255, .07);
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, .1)
    }

    .sidebar-menu-search .input-group-text,
    .sidebar-menu-search .form-control {
        background: transparent;
        color: #adb5bd;
        border-color: transparent;
        font-size: 13px;
        box-shadow: none
    }

    .sidebar-menu-search .form-control::placeholder {
        color: rgba(255, 255, 255, .3)
    }

    .sidebar-menu-search .form-control:focus {
        background: transparent;
        color: #fff;
        box-shadow: none
    }

    .sidebar-search-no-results {
        display: none;
        text-align: center;
        color: rgba(255, 255, 255, .3);
        font-size: 12px;
        padding: 12px 0 6px
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const edgeToggle = document.getElementById('sidebarEdgeToggle');
        if (edgeToggle) {
            edgeToggle.addEventListener('click', function() {
                if (typeof toggleSidemenu === 'function') {
                    toggleSidemenu();
                } else {
                    const fallbackToggle = document.querySelector('.sidemenu-toggle');
                    if (fallbackToggle) fallbackToggle.click();
                }
                const html = document.documentElement;
                if (html.getAttribute('data-toggled') !== 'icon-overlay-close') {
                    html.removeAttribute('data-icon-overlay');
                }
            });
        }

        const s = document.getElementById('sidebarMenuSearch');
        if (!s) return;
        s.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase(),
                m = document.querySelector('.main-menu');
            if (!m) return;
            let v = false;
            m.querySelectorAll(':scope>li').forEach(function(li) {
                if (!q) {
                    li.style.display = '';
                    const sub = li.querySelector('.slide-menu');
                    if (sub && !li.classList.contains('active')) sub.style.display = '';
                    return;
                }
                const pt = (li.querySelector('.side-menu__label') || {}).textContent || '';
                const cl = li.querySelectorAll('.slide-menu a');
                let cm = false;
                cl.forEach(l => {
                    if (l.textContent.trim().toLowerCase().includes(q)) cm = true;
                });
                if (pt.toLowerCase().includes(q) || cm) {
                    li.style.display = '';
                    v = true;
                    if (cm) {
                        const sub = li.querySelector('.slide-menu');
                        if (sub) {
                            sub.style.display = 'block';
                            li.classList.add('open');
                        }
                        cl.forEach(l => {
                            const p = l.closest('li');
                            if (p && p !== li) p.style.display = l.textContent.trim()
                                .toLowerCase().includes(q) ? '' : 'none';
                        });
                    }
                } else {
                    li.style.display = 'none';
                }
            });
            let nr = m.parentElement.querySelector('.sidebar-search-no-results');
            if (!nr) {
                nr = document.createElement('p');
                nr.className = 'sidebar-search-no-results';
                nr.textContent = 'No menu items found.';
                m.parentElement.insertBefore(nr, m.nextSibling);
            }
            nr.style.display = (q && !v) ? 'block' : 'none';
        });
    });
</script>
