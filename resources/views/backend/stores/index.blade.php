<x-backend-layout title="Stores Management">

<style>
    .store-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .store-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    }
    .store-card-header {
        background: repeating-linear-gradient(
            45deg,
            #02b6d6,
            #02b6d6 14px,
            #009dbd 14px,
            #009dbd 28px
        );
        padding: 10px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .store-type-text {
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin: 0;
    }
    .store-status-pill {
        background: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 12px;
        border-radius: 20px;
        display: inline-block;
    }
    .store-status-pill.active {
        color: #00b894;
    }
    .store-status-pill.inactive {
        color: #ff7675;
    }
    .store-card-body {
        padding: 18px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .store-logo-box {
        width: 84px;
        height: 74px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        flex-shrink: 0;
    }
    .store-logo-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .store-title {
        font-size: 17px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 6px;
        line-height: 1.2;
    }
    .store-id-badge {
        background: #00b894;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
        letter-spacing: 0.3px;
    }
    .store-info-box {
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        background: #fafcff;
        padding: 12px 14px;
        margin: 14px 0 16px 0;
    }
    .store-info-url {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        text-decoration: none;
        word-break: break-all;
        display: block;
        margin-bottom: 4px;
    }
    .store-info-url:hover {
        color: #0984e3;
    }
    .store-prefix-badge {
        border: 1px solid #f59e0b;
        color: #d97706;
        background: #fffbeb;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 5px;
        display: inline-block;
    }
    .store-btn {
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        padding: 8px 10px;
        border: none;
        text-align: center;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.15s ease, transform 0.15s ease;
        flex: 1;
    }
    .store-btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }
    .btn-couriers {
        background: #0984e3;
        color: #ffffff;
    }
    .btn-couriers:hover {
        color: #ffffff;
    }
    .btn-marketplace {
        background: #00cec9;
        color: #ffffff;
    }
    .btn-marketplace:hover {
        color: #ffffff;
    }
    .btn-edit-store {
        background: #00b894;
        color: #ffffff;
    }
    .btn-edit-store:hover {
        color: #ffffff;
    }
    .btn-delete-store {
        background: #ff7675;
        color: #ffffff;
    }
    .btn-delete-store:hover {
        color: #ffffff;
    }
    .store-theme-badge {
        border: 1px solid #818cf8;
        color: #4f46e5;
        background: #eef2ff;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 5px;
        display: inline-block;
    }
    .store-main-badge {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }
    .theme-option-card {
        position: relative;
        display: flex;
        flex-direction: column;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px;
        background: #ffffff;
        cursor: pointer;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease, background 0.18s ease;
        height: 100%;
    }
    .theme-option-card:hover {
        border-color: #93c5fd;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
    }
    .theme-option-card:has(.theme-option-input:checked) {
        border-color: #4f46e5;
        background: #f5f7ff;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.14);
    }
    .theme-option-input {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 16px;
        height: 16px;
        accent-color: #4f46e5;
    }
    .theme-option-thumb {
        height: 76px;
        border-radius: 7px;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 8px;
        border: 1px solid #e2e8f0;
    }
    .theme-option-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<div class="container-fluid px-3 py-3">

    {{-- Page Header --}}
    <div class="d-md-flex d-block align-items-center justify-content-between mb-4">
        <div>
            <h1 class="page-title fw-bold fs-18 mb-1">Stores Management</h1>
            <nav>
                <ol class="breadcrumb mb-0" style="font-size: 12px;">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">Stores</li>
                </ol>
            </nav>
        </div>
        <div class="mt-md-0 mt-3">
            <button type="button" class="btn btn-primary fw-semibold btn-wave px-3" data-bs-toggle="modal" data-bs-target="#createStoreModal">
                <i class="ri-add-line me-1 align-middle"></i>Add New Store
            </button>
        </div>
    </div>

    {{-- Alerts --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stores Grid --}}
    <div class="row g-4">
        @forelse($stores as $store)
        @php
            $storeTheme = $store->themeConfig();
        @endphp
        <div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6 col-12">
            <div class="store-card">

                {{-- Card Top Banner (Striped) --}}
                <div class="store-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="store-type-text">
                            {{ strtoupper($store->store_type ?: 'CUSTOM ECOMMERCE') }}
                        </h5>
                        @if($store->is_main)
                            <span class="store-main-badge">Main</span>
                        @endif
                    </div>
                    <span class="store-status-pill {{ $store->status ? 'active' : 'inactive' }}">
                        {{ $store->status ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                {{-- Card Body --}}
                <div class="store-card-body">

                    {{-- Logo & Store Details --}}
                    <div class="d-flex align-items-center gap-3">
                        <div class="store-logo-box">
                            @if($store->logo)
                                <img src="{{ asset($store->logo) }}" alt="{{ $store->name }}">
                            @else
                                <div class="text-center text-muted">
                                    <i class="ri-store-2-line fs-24 d-block text-primary"></i>
                                    <span style="font-size: 10px; font-weight: 700;">NO LOGO</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="store-title text-truncate" title="{{ $store->name }}">
                                {{ $store->name }}
                            </h4>
                            <span class="store-id-badge">
                                Store ID: #{{ $store->id }}
                            </span>
                        </div>
                    </div>

                    {{-- Middle Dashed Info Box --}}
                    <div class="store-info-box">
                        {{-- Base URL --}}
                        @if($store->base_url)
                            @php
                                $storeUrl = \Illuminate\Support\Str::startsWith($store->base_url, ['http://', 'https://'])
                                    ? $store->base_url
                                    : 'https://' . $store->base_url;
                            @endphp
                            <a href="{{ $storeUrl }}" target="_blank" class="store-info-url text-truncate" title="{{ $store->base_url }}">
                                {{ $store->base_url }}
                            </a>
                        @else
                            <span class="store-info-url text-muted">No base URL set</span>
                        @endif

                        {{-- Prefix & Theme --}}
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1" style="font-size: 12px; color: #475569;">
                            <span>
                                Prefix:
                                <span class="store-prefix-badge">
                                    {{ $store->prefix ?: ($store->code ?: 'N/A') }}
                                </span>
                            </span>
                            <span>
                                Theme:
                                <span class="store-theme-badge">
                                    <i class="ri-palette-line me-1"></i>{{ $storeTheme['name'] ?? 'Primary (Default)' }}
                                </span>
                            </span>
                        </div>

                        {{-- Owner / Contact --}}
                        <div class="mb-1" style="font-size: 12px; color: #64748b;">
                            <span style="color: #6c5ce7; font-weight: 700;">Owner/Contact:</span>
                            @if($store->owner_name && $store->phone)
                                {{ $store->owner_name }} ({{ $store->phone }})
                            @elseif($store->owner_name)
                                {{ $store->owner_name }}
                            @elseif($store->phone)
                                {{ $store->phone }}
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </div>

                        {{-- Theme Sync Status --}}
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1" style="font-size: 11px; color: #64748b;">
                            <span>
                                Sync:
                                @if($store->last_sync_status === 'synced')
                                    <span class="badge bg-success-transparent text-success">
                                        Synced {{ $store->synced_theme_version ? 'v' . $store->synced_theme_version : '' }}
                                    </span>
                                @elseif($store->last_sync_status === 'failed')
                                    <span class="badge bg-danger-transparent text-danger" title="{{ $store->last_sync_message }}">
                                        Failed
                                    </span>
                                @else
                                    <span class="badge bg-secondary-transparent text-muted">Pending</span>
                                @endif
                            </span>
                            @if($store->last_synced_at)
                                <span title="{{ $store->last_synced_at->toDateTimeString() }}">{{ $store->last_synced_at->diffForHumans() }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Bottom Action Buttons --}}
                    <div class="d-flex gap-2 mt-auto">
                        {{-- 1. Couriers --}}
                        <a href="{{ route('stores.couriers', $store->id) }}" class="store-btn btn-couriers" title="Courier Settings">
                            Couriers
                        </a>

                        {{-- 2. Marketplace --}}
                        <a href="{{ route('stores.marketplace', $store) }}" class="store-btn btn-marketplace" title="Marketplace Settings">
                            Marketplace
                        </a>

                        {{-- 3. Edit --}}
                        <button type="button" class="store-btn btn-edit-store edit-store"
                            data-id="{{ $store->id }}"
                            data-name="{{ $store->name }}"
                            data-code="{{ $store->code }}"
                            data-prefix="{{ $store->prefix }}"
                            data-store_type="{{ $store->store_type }}"
                            data-base_url="{{ $store->base_url }}"
                            data-owner_name="{{ $store->owner_name }}"
                            data-phone="{{ $store->phone }}"
                            data-email="{{ $store->email }}"
                            data-address="{{ $store->address }}"
                            data-status="{{ $store->status }}"
                            data-is_main="{{ $store->is_main ? 1 : 0 }}"
                            data-theme_id="{{ $store->theme_id ?? 1 }}"
                            data-logo="{{ $store->logo }}"
                            data-bs-toggle="modal"
                            data-bs-target="#editStoreModal"
                            title="Edit Store">
                            Edit
                        </button>

                        {{-- 4. Delete --}}
                        <form action="{{ route('stores.destroy', $store->id) }}" method="POST" class="d-inline flex-grow-1 d-flex delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="store-btn btn-delete-store w-100 delete-btn" title="Delete Store">
                                Delete
                            </button>
                        </form>
                    </div>

                    {{-- Theme Distribution / Sync Row --}}
                    <div class="d-flex gap-2 mt-2">
                        <form action="{{ route('stores.sync-theme', $store) }}" method="POST" class="flex-grow-1 d-flex">
                            @csrf
                            <button type="submit" class="store-btn w-100" style="background: #4f46e5; color: #fff;" title="Package & Push Theme to Store">
                                <i class="ri-refresh-line me-1"></i> Sync Theme
                            </button>
                        </form>
                        <button type="button" class="store-btn view-sync-keys"
                            style="background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1;"
                            data-store_id="{{ $store->id }}"
                            data-store_name="{{ $store->name }}"
                            data-sync_token="{{ $store->sync_token }}"
                            data-regen_url="{{ route('stores.sync-credentials', $store) }}"
                            data-bs-toggle="modal"
                            data-bs-target="#syncCredentialsModal"
                            title="View Remote Store Sync Token">
                            <i class="ri-key-2-line me-1"></i> Sync Key
                        </button>
                    </div>

                </div>

            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card custom-card text-center py-5">
                <div class="avatar avatar-xl bg-primary-transparent avatar-rounded mx-auto mb-3">
                    <i class="ri-store-line fs-28 text-primary"></i>
                </div>
                <h5 class="fw-bold mb-1">No Stores Found</h5>
                <p class="text-muted fs-13 mb-3">Get started by creating your first store.</p>
                <div>
                    <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#createStoreModal">
                        <i class="ri-add-line me-1"></i>Add New Store
                    </button>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($stores->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $stores->links() }}
    </div>
    @endif

</div>

{{-- ═══════════════════════════════════════════════════════════════
     CREATE STORE MODAL
═══════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="createStoreModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">Add New Store</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stores.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Store Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" placeholder="e.g. Unisale Mart" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Store Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="code" placeholder="e.g. USM01" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Store Type</label>
                            <input type="text" class="form-control" name="store_type" placeholder="e.g. Custom Ecommerce, WooCommerce, Shopify" value="Custom Ecommerce">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prefix</label>
                            <input type="text" class="form-control" name="prefix" placeholder="e.g. USM">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Base URL</label>
                            <input type="text" class="form-control" name="base_url" placeholder="https://example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Owner / Contact Person</label>
                            <input type="text" class="form-control" name="owner_name" placeholder="Owner Name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" class="form-control" name="phone" placeholder="017XXXXXXXX">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="store@example.com">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea class="form-control" name="address" rows="2" placeholder="Store Address"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Store Logo</label>
                            <input type="file" class="form-control" name="logo" accept="image/*">
                            <small class="text-muted">PNG or JPG (200x150)</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" required>
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Main Store</label>
                            <select class="form-select" name="is_main">
                                <option value="1">Yes (Primary)</option>
                                <option value="0" selected>No</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold mb-2">Choose Theme <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                @foreach($themes as $themeKey => $theme)
                                    <div class="col-6 col-md-3">
                                        <label class="theme-option-card" for="create_theme_{{ $theme['id'] }}">
                                            <input class="theme-option-input" type="radio" name="theme_id"
                                                id="create_theme_{{ $theme['id'] }}" value="{{ $theme['id'] }}"
                                                {{ $loop->first ? 'checked' : '' }} required>
                                            <div class="theme-option-thumb">
                                                @if(!empty($theme['image']) && file_exists(public_path($theme['image'])))
                                                    <img src="{{ asset($theme['image']) }}" alt="{{ $theme['name'] }}">
                                                @else
                                                    <i class="ri-layout-4-line fs-24 text-primary mb-1"></i>
                                                    <span class="badge bg-light text-dark border" style="font-size: 10px;">{{ $theme['file_path'] }}</span>
                                                @endif
                                            </div>
                                            <span class="fw-bold fs-12 text-dark">{{ $theme['name'] }}</span>
                                            <span class="text-muted" style="font-size: 11px;">#{{ $theme['id'] }} &middot; {{ $themeKey }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Save Store</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════
     EDIT STORE MODAL
═══════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="editStoreModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">Edit Store</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stores.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Store Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Store Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_code" name="code" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Store Type</label>
                            <input type="text" class="form-control" id="edit_store_type" name="store_type">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prefix</label>
                            <input type="text" class="form-control" id="edit_prefix" name="prefix">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Base URL</label>
                            <input type="text" class="form-control" id="edit_base_url" name="base_url" placeholder="https://example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Owner / Contact Person</label>
                            <input type="text" class="form-control" id="edit_owner_name" name="owner_name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" class="form-control" id="edit_phone" name="phone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea class="form-control" id="edit_address" name="address" rows="2"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Store Logo</label>
                            <input type="file" class="form-control" id="edit_logo" name="logo" accept="image/*">
                            <small class="text-muted">Leave empty to keep existing logo</small>
                            <div id="current-logo" class="mt-2"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_status" name="status" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Main Store</label>
                            <select class="form-select" id="edit_is_main" name="is_main">
                                <option value="1">Yes (Primary)</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold mb-2">Choose Theme <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                @foreach($themes as $themeKey => $theme)
                                    <div class="col-6 col-md-3">
                                        <label class="theme-option-card" for="edit_theme_{{ $theme['id'] }}">
                                            <input class="theme-option-input edit-theme-radio" type="radio" name="theme_id"
                                                id="edit_theme_{{ $theme['id'] }}" value="{{ $theme['id'] }}" required>
                                            <div class="theme-option-thumb">
                                                @if(!empty($theme['image']) && file_exists(public_path($theme['image'])))
                                                    <img src="{{ asset($theme['image']) }}" alt="{{ $theme['name'] }}">
                                                @else
                                                    <i class="ri-layout-4-line fs-24 text-primary mb-1"></i>
                                                    <span class="badge bg-light text-dark border" style="font-size: 10px;">{{ $theme['file_path'] }}</span>
                                                @endif
                                            </div>
                                            <span class="fw-bold fs-12 text-dark">{{ $theme['name'] }}</span>
                                            <span class="text-muted" style="font-size: 11px;">#{{ $theme['id'] }} &middot; {{ $themeKey }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Update Store</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('js')
<script>
    $(document).on('click', '.edit-store', function() {
        const id         = $(this).data('id');
        const name       = $(this).data('name');
        const code       = $(this).data('code');
        const prefix     = $(this).data('prefix');
        const storeType  = $(this).data('store_type');
        const baseUrl    = $(this).data('base_url');
        const ownerName  = $(this).data('owner_name');
        const phone      = $(this).data('phone');
        const email      = $(this).data('email');
        const address    = $(this).data('address');
        const status     = $(this).data('status');
        const isMain     = $(this).data('is_main');
        const themeId    = $(this).data('theme_id') || 1;
        const logo       = $(this).data('logo');

        $('#edit_id').val(id);
        $('#edit_name').val(name);
        $('#edit_code').val(code);
        $('#edit_prefix').val(prefix || code);
        $('#edit_store_type').val(storeType || 'Custom Ecommerce');
        $('#edit_base_url').val(baseUrl || '');
        $('#edit_owner_name').val(ownerName || '');
        $('#edit_phone').val(phone || '');
        $('#edit_email').val(email || '');
        $('#edit_address').val(address || '');
        $('#edit_status').val(status);
        $('#edit_is_main').val(isMain);

        $('.edit-theme-radio').prop('checked', false);
        $(`#edit_theme_${themeId}`).prop('checked', true);
        if (!$('.edit-theme-radio:checked').length) {
            $('.edit-theme-radio').first().prop('checked', true);
        }

        if (logo) {
            $('#current-logo').html(`<img src="{{ asset('/') }}${logo}" class="rounded border p-1" style="max-height:50px;">`);
        } else {
            $('#current-logo').html('<span class="text-muted fs-12">No logo uploaded</span>');
        }
        $('#edit_logo').val('');
    });

    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Delete this store?',
                text: 'All associated settings for this store may be affected!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff7675',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        } else {
            if (confirm('Are you sure you want to delete this store?')) {
                form.submit();
            }
        }
    });

    $('#createStoreModal').on('hidden.bs.modal', function () {
        $(this).find('form').trigger('reset');
    });

    $(document).on('click', '.view-sync-keys', function () {
        const storeId = $(this).data('store_id');
        const name = $(this).data('store_name');
        const token = $(this).data('sync_token') || '(not generated yet — click Generate Token)';
        const regenUrl = $(this).data('regen_url');

        $('#sync_modal_store_name').text(name);
        $('#sync_modal_token').val(token);
        $('#sync_modal_env').val([
            'THEME_IS_REMOTE=true',
            'THEME_MASTER_URL={{ rtrim(config("app.url"), "/") }}',
            `THEME_STORE_ID=${storeId}`,
            `THEME_SYNC_TOKEN=${token}`,
        ].join('\n'));
        $('#sync_modal_regen_form').attr('action', regenUrl);
    });
</script>
@endpush

{{-- ═══════════════════════════════════════════════════════════════
     SYNC TOKEN MODAL
═══════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="syncCredentialsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">
                    <i class="ri-key-2-line me-1 text-primary"></i> Theme Sync Token — <span id="sync_modal_store_name"></span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Store Sync Token (<code>X-Sync-Token</code>)</label>
                    <input type="text" class="form-control font-monospace fs-12" id="sync_modal_token" readonly>
                </div>
                <div>
                    <label class="form-label fw-semibold">Remote Store <code>.env</code></label>
                    <textarea class="form-control font-monospace fs-12 bg-light" id="sync_modal_env" rows="4" readonly></textarea>
                    <small class="text-muted">Paste these into the remote store's <code>.env</code> so it uses <code>ThemeService</code> (API) and accepts theme ZIP uploads at <code>POST /api/v1/theme/sync</code>.</small>
                </div>
            </div>
            <div class="modal-footer bg-light justify-content-between">
                <form id="sync_modal_regen_form" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning btn-sm fw-semibold">
                        <i class="ri-refresh-line me-1"></i> Generate / Rotate Token
                    </button>
                </form>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

</x-backend-layout>
