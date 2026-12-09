<x-backend-layout title="Sliders & Banners">

    @push('css')
    <style>
        .img-preview-box {
            width: 100%;
            height: 130px;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            overflow: hidden;
            background: #f8f9fa;
            transition: border-color 0.2s;
            position: relative;
        }
        .img-preview-box:hover { border-color: #6c5ce7; }
        .img-preview-box img { width: 100%; height: 100%; object-fit: cover; }
        .img-preview-box .placeholder-icon { font-size: 1.75rem; color: #adb5bd; }
        .img-remove-btn {
            position: absolute;
            top: 5px; right: 5px;
            background: rgba(220,53,69,0.85);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 22px; height: 22px;
            font-size: 11px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            z-index: 10;
        }
        .slider-banner-tabs .nav-link {
            font-weight: 600;
            padding: 0.6rem 1.15rem;
            border-radius: 8px;
        }
        .slider-banner-tabs .nav-link.active {
            background: var(--primary-color, #5b73e8);
            color: #fff;
        }
    </style>
    @endpush

    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div>
            <h1 class="page-title fw-semibold fs-18 mb-1">Sliders &amp; Promotion Banners</h1>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Sliders &amp; Banners</li>
                </ol>
            </nav>
        </div>
        <div class="mt-md-0 mt-3 d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('home-slides.index') }}" method="GET" id="storeFilterForm" class="d-flex align-items-center gap-2">
                <input type="hidden" name="tab" id="filter_tab_input" value="{{ $activeTab }}">
                <select name="store_id" class="form-select form-select-sm" style="min-width: 190px;" onchange="this.form.submit()">
                    <option value="">All Stores</option>
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}" {{ $selectedStoreId === (int) $store->id ? 'selected' : '' }}>
                            {{ $store->name }}
                        </option>
                    @endforeach
                </select>
            </form>
            <button type="button" class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#createSlideModal">
                <i class="ri-add-line me-1 align-middle"></i>Add Slide
            </button>
            <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#createBannerModal">
                <i class="ri-add-line me-1 align-middle"></i>Add Banner
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card custom-card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <ul class="nav nav-pills slider-banner-tabs gap-2" id="sliderBannerTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'slides' ? 'active' : '' }}" id="slides-tab"
                        data-bs-toggle="tab" data-bs-target="#slides-pane" data-tab-name="slides" type="button" role="tab">
                        <i class="ri-slideshow-3-line me-1"></i> Home Slides
                        <span class="badge bg-light text-dark ms-1">{{ $slides->total() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'banners' ? 'active' : '' }}" id="banners-tab"
                        data-bs-toggle="tab" data-bs-target="#banners-pane" data-tab-name="banners" type="button" role="tab">
                        <i class="ri-advertisement-line me-1"></i> Promotion Banners
                        <span class="badge bg-light text-dark ms-1">{{ $banners->total() }}</span>
                    </button>
                </li>
            </ul>
            @if($selectedStoreId)
                @php $filteredStore = $stores->firstWhere('id', $selectedStoreId); @endphp
                <div class="d-flex align-items-center gap-2 fs-12 text-muted">
                    <span>Filtering by: <strong class="text-primary">{{ $filteredStore->name ?? 'Store' }}</strong></span>
                    <a href="{{ route('home-slides.index', ['tab' => $activeTab]) }}" class="btn btn-sm btn-light border py-0 px-2">Reset</a>
                </div>
            @endif
        </div>

        <div class="card-body p-0">
            <div class="tab-content" id="sliderBannerTabContent">
                {{-- ═══════════════════════════════════════════════════════════════
                     TAB 1: HOME SLIDES
                ═══════════════════════════════════════════════════════════════ --}}
                <div class="tab-pane fade {{ $activeTab === 'slides' ? 'show active' : '' }}" id="slides-pane" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Desktop Image</th>
                                    <th>Mobile Image</th>
                                    <th>Title / Offer Text</th>
                                    <th>Stores</th>
                                    <th>Button</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($slides as $key => $slide)
                                    @php
                                        $slideStoreIds = is_array($slide->store_ids) ? $slide->store_ids : [];
                                        $slideStores = !empty($slideStoreIds) ? $stores->whereIn('id', $slideStoreIds) : collect();
                                    @endphp
                                    <tr>
                                        <td>{{ $slides->firstItem() + $key }}</td>
                                        <td>
                                            @if($slide->desktop_image)
                                                <img src="{{ asset($slide->desktop_image) }}" alt="desktop"
                                                    class="rounded" style="width:80px;height:50px;object-fit:cover;">
                                            @else
                                                <span class="badge bg-secondary-transparent">No Image</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($slide->mobile_image)
                                                <img src="{{ asset($slide->mobile_image) }}" alt="mobile"
                                                    class="rounded" style="width:50px;height:50px;object-fit:cover;">
                                            @else
                                                <span class="badge bg-secondary-transparent">No Image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $slide->title ?: '—' }}</div>
                                            @if($slide->offer_text)
                                                <small class="text-muted">{{ $slide->offer_text }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($slideStores->isNotEmpty())
                                                @foreach($slideStores as $st)
                                                    <span class="badge bg-primary-transparent me-1">{{ $st->name }}</span>
                                                @endforeach
                                            @else
                                                <span class="badge bg-secondary-transparent">All Stores</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($slide->button_text)
                                                <a href="{{ $slide->button_url }}" target="_blank"
                                                    class="badge bg-primary-transparent text-decoration-none">
                                                    {{ $slide->button_text }}
                                                </a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-light text-dark border">{{ $slide->sort_order }}</span></td>
                                        <td>
                                            <span class="badge bg-{{ $slide->status ? 'success' : 'danger' }}-transparent">
                                                {{ $slide->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-list">
                                                <button type="button"
                                                    class="btn btn-sm btn-warning-light btn-icon edit-slide-btn"
                                                    title="Edit Slide"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editSlideModal"
                                                    data-id="{{ $slide->id }}"
                                                    data-title="{{ $slide->title }}"
                                                    data-offer_text="{{ $slide->offer_text }}"
                                                    data-details="{{ $slide->details }}"
                                                    data-button_text="{{ $slide->button_text }}"
                                                    data-button_url="{{ $slide->button_url }}"
                                                    data-sort_order="{{ $slide->sort_order }}"
                                                    data-status="{{ $slide->status ? 1 : 0 }}"
                                                    data-store_ids="{{ json_encode($slideStoreIds) }}"
                                                    data-desktop_image="{{ $slide->desktop_image ? asset($slide->desktop_image) : '' }}"
                                                    data-mobile_image="{{ $slide->mobile_image ? asset($slide->mobile_image) : '' }}"
                                                    data-has_desktop="{{ $slide->desktop_image ? 1 : 0 }}"
                                                    data-has_mobile="{{ $slide->mobile_image ? 1 : 0 }}"
                                                    data-update_url="{{ route('home-slides.update', $slide) }}">
                                                    <i class="ri-pencil-line"></i>
                                                </button>
                                                <form action="{{ route('home-slides.destroy', $slide) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Delete this slide?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="filter_store_id" value="{{ $selectedStoreId }}">
                                                    <button type="submit" class="btn btn-sm btn-danger-light btn-icon" title="Delete">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">
                                            <i class="ri-image-line fs-24 d-block mb-2"></i>
                                            No home slides found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($slides->hasPages())
                        <div class="d-flex justify-content-center p-3">
                            {{ $slides->appends(['tab' => 'slides', 'store_id' => $selectedStoreId])->links() }}
                        </div>
                    @endif
                </div>

                {{-- ═══════════════════════════════════════════════════════════════
                     TAB 2: PROMOTION BANNERS
                ═══════════════════════════════════════════════════════════════ --}}
                <div class="tab-pane fade {{ $activeTab === 'banners' ? 'show active' : '' }}" id="banners-pane" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Price</th>
                                    <th>Details</th>
                                    <th>Stores</th>
                                    <th>Button / URL</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($banners as $key => $banner)
                                    @php
                                        $bannerStoreIds = is_array($banner->store_ids) ? $banner->store_ids : [];
                                        $bannerStores = !empty($bannerStoreIds) ? $stores->whereIn('id', $bannerStoreIds) : collect();
                                    @endphp
                                    <tr>
                                        <td>{{ $banners->firstItem() + $key }}</td>
                                        <td>
                                            @if($banner->image)
                                                <img src="{{ asset($banner->image) }}" alt="banner"
                                                    class="rounded" style="width:80px;height:50px;object-fit:cover;">
                                            @else
                                                <span class="badge bg-secondary-transparent">No Image</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">{{ $banner->title ?: '—' }}</td>
                                        <td>
                                            @if($banner->price)
                                                <span class="badge bg-info-transparent">{{ number_format($banner->price, 2) }}</span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-muted" style="max-width:180px;display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                                {{ $banner->details ?: '—' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($bannerStores->isNotEmpty())
                                                @foreach($bannerStores as $st)
                                                    <span class="badge bg-primary-transparent me-1">{{ $st->name }}</span>
                                                @endforeach
                                            @else
                                                <span class="badge bg-secondary-transparent">All Stores</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($banner->button_text)
                                                <a href="{{ $banner->url }}" target="_blank"
                                                    class="badge bg-primary-transparent text-decoration-none">
                                                    {{ $banner->button_text }}
                                                </a>
                                            @elseif($banner->url)
                                                <a href="{{ $banner->url }}" target="_blank" class="text-primary fs-12">Link</a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-light text-dark border">{{ $banner->sort_order }}</span></td>
                                        <td>
                                            <span class="badge bg-{{ $banner->status ? 'success' : 'danger' }}-transparent">
                                                {{ $banner->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-list">
                                                <button type="button"
                                                    class="btn btn-sm btn-warning-light btn-icon edit-banner-btn"
                                                    title="Edit Banner"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editBannerModal"
                                                    data-id="{{ $banner->id }}"
                                                    data-title="{{ $banner->title }}"
                                                    data-price="{{ $banner->price }}"
                                                    data-details="{{ $banner->details }}"
                                                    data-button_text="{{ $banner->button_text }}"
                                                    data-url="{{ $banner->url }}"
                                                    data-sort_order="{{ $banner->sort_order }}"
                                                    data-status="{{ $banner->status ? 1 : 0 }}"
                                                    data-store_ids="{{ json_encode($bannerStoreIds) }}"
                                                    data-image="{{ $banner->image ? asset($banner->image) : '' }}"
                                                    data-has_image="{{ $banner->image ? 1 : 0 }}"
                                                    data-update_url="{{ route('promotion-banners.update', $banner) }}">
                                                    <i class="ri-pencil-line"></i>
                                                </button>
                                                <form action="{{ route('promotion-banners.destroy', $banner) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Delete this banner?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="filter_store_id" value="{{ $selectedStoreId }}">
                                                    <button type="submit" class="btn btn-sm btn-danger-light btn-icon" title="Delete">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4 text-muted">
                                            <i class="ri-image-2-line fs-24 d-block mb-2"></i>
                                            No promotion banners found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($banners->hasPages())
                        <div class="d-flex justify-content-center p-3">
                            {{ $banners->appends(['tab' => 'banners', 'store_id' => $selectedStoreId])->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Create Slide Modal -->
    <div class="modal fade" id="createSlideModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('home-slides.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="filter_store_id" value="{{ $selectedStoreId }}">
                    <div class="modal-header">
                        <h6 class="modal-title">Add New Home Slide</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Assign Stores <small class="text-muted">(leave empty for All Stores)</small></label>
                                <select name="store_ids[]" id="create_slide_store_ids" class="form-select store-multi-select" multiple>
                                    @foreach($stores as $store)
                                        <option value="{{ $store->id }}" {{ $selectedStoreId === (int) $store->id ? 'selected' : '' }}>
                                            {{ $store->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Offer Text</label>
                                <input type="text" class="form-control" name="offer_text" placeholder="e.g. UP TO 50% OFF">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" placeholder="Main Headline">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="details" rows="2" placeholder="Short description..."></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Button Text</label>
                                <input type="text" class="form-control" name="button_text" placeholder="Shop Now">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Button URL</label>
                                <input type="text" class="form-control" name="button_url" placeholder="https://...">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Desktop Image <small class="text-muted">(1920x700)</small></label>
                                <div class="img-preview-box" onclick="document.getElementById('create_desktop_image').click()">
                                    <img id="create_desktop_preview" src="" class="d-none" alt="preview">
                                    <i class="ri-image-add-line placeholder-icon" id="create_desktop_icon"></i>
                                </div>
                                <input type="file" id="create_desktop_image" name="desktop_image" class="d-none" accept="image/*" onchange="previewImg(this, 'create_desktop_preview', 'create_desktop_icon')">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Image <small class="text-muted">(768x500)</small></label>
                                <div class="img-preview-box" onclick="document.getElementById('create_mobile_image').click()">
                                    <img id="create_mobile_preview" src="" class="d-none" alt="preview">
                                    <i class="ri-smartphone-line placeholder-icon" id="create_mobile_icon"></i>
                                </div>
                                <input type="file" id="create_mobile_image" name="mobile_image" class="d-none" accept="image/*" onchange="previewImg(this, 'create_mobile_preview', 'create_mobile_icon')">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sort Order</label>
                                <input type="number" class="form-control" name="sort_order" value="0" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block">Status</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="status" value="1" checked>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Slide</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Slide Modal -->
    <div class="modal fade" id="editSlideModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editSlideForm" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="filter_store_id" value="{{ $selectedStoreId }}">
                    <div class="modal-header">
                        <h6 class="modal-title">Edit Home Slide</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Assign Stores <small class="text-muted">(leave empty for All Stores)</small></label>
                                <select name="store_ids[]" id="edit_slide_store_ids" class="form-select store-multi-select" multiple>
                                    @foreach($stores as $store)
                                        <option value="{{ $store->id }}">{{ $store->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_offer_text" class="form-label">Offer Text</label>
                                <input type="text" class="form-control" id="edit_offer_text" name="offer_text">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_slide_title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="edit_slide_title" name="title">
                            </div>
                            <div class="col-12 mb-3">
                                <label for="edit_slide_details" class="form-label">Description</label>
                                <textarea class="form-control" id="edit_slide_details" name="details" rows="2"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_slide_button_text" class="form-label">Button Text</label>
                                <input type="text" class="form-control" id="edit_slide_button_text" name="button_text">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_button_url" class="form-label">Button URL</label>
                                <input type="text" class="form-control" id="edit_button_url" name="button_url">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Desktop Image</label>
                                <div class="img-preview-box">
                                    <img id="edit_desktop_preview" src="" class="d-none" alt="preview">
                                    <i class="ri-image-add-line placeholder-icon" id="edit_desktop_icon"></i>
                                    <button type="button" class="img-remove-btn d-none" id="edit_desktop_remove" onclick="removeImage('edit_desktop_image', 'edit_desktop_preview', 'edit_desktop_icon', 'remove_desktop_image', 'edit_desktop_remove')">
                                        <i class="ri-close-line"></i>
                                    </button>
                                </div>
                                <input type="hidden" name="remove_desktop_image" id="remove_desktop_image" value="0">
                                <div class="mt-2">
                                    <label for="edit_desktop_image" class="btn btn-sm btn-outline-secondary">Change Image</label>
                                    <input type="file" id="edit_desktop_image" name="desktop_image" class="d-none" accept="image/*" onchange="previewImg(this, 'edit_desktop_preview', 'edit_desktop_icon', 'edit_desktop_remove')">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Image</label>
                                <div class="img-preview-box">
                                    <img id="edit_mobile_preview" src="" class="d-none" alt="preview">
                                    <i class="ri-smartphone-line placeholder-icon" id="edit_mobile_icon"></i>
                                    <button type="button" class="img-remove-btn d-none" id="edit_mobile_remove" onclick="removeImage('edit_mobile_image', 'edit_mobile_preview', 'edit_mobile_icon', 'remove_mobile_image', 'edit_mobile_remove')">
                                        <i class="ri-close-line"></i>
                                    </button>
                                </div>
                                <input type="hidden" name="remove_mobile_image" id="remove_mobile_image" value="0">
                                <div class="mt-2">
                                    <label for="edit_mobile_image" class="btn btn-sm btn-outline-secondary">Change Image</label>
                                    <input type="file" id="edit_mobile_image" name="mobile_image" class="d-none" accept="image/*" onchange="previewImg(this, 'edit_mobile_preview', 'edit_mobile_icon', 'edit_mobile_remove')">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_slide_sort_order" class="form-label">Sort Order</label>
                                <input type="number" class="form-control" id="edit_slide_sort_order" name="sort_order" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block">Status</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="edit_slide_status" name="status" value="1">
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Slide</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Banner Modal -->
    <div class="modal fade" id="createBannerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('promotion-banners.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="filter_store_id" value="{{ $selectedStoreId }}">
                    <div class="modal-header">
                        <h6 class="modal-title">Add New Promotion Banner</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Assign Stores <small class="text-muted">(leave empty for All Stores)</small></label>
                                <select name="store_ids[]" id="create_banner_store_ids" class="form-select store-multi-select" multiple>
                                    @foreach($stores as $store)
                                        <option value="{{ $store->id }}" {{ $selectedStoreId === (int) $store->id ? 'selected' : '' }}>
                                            {{ $store->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" placeholder="e.g. New Arrivals">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" class="form-control" name="price" placeholder="0.00" step="0.01" min="0">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Details / Caption</label>
                                <textarea class="form-control" name="details" rows="2" placeholder="Short description..."></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Button Text</label>
                                <input type="text" class="form-control" name="button_text" placeholder="Shop Now">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">URL / Link</label>
                                <input type="text" class="form-control" name="url" placeholder="https://...">
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Banner Image <small class="text-muted">(600x400)</small></label>
                                <div class="img-preview-box" onclick="document.getElementById('create_banner_image').click()">
                                    <img id="create_banner_preview" src="" class="d-none" alt="preview">
                                    <i class="ri-image-add-line placeholder-icon" id="create_banner_icon"></i>
                                </div>
                                <input type="file" id="create_banner_image" name="image" class="d-none" accept="image/*" onchange="previewImg(this, 'create_banner_preview', 'create_banner_icon')">
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="mb-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" class="form-control" name="sort_order" value="0" min="0">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label d-block">Status</label>
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" name="status" value="1" checked>
                                        <label class="form-check-label">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Banner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Banner Modal -->
    <div class="modal fade" id="editBannerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editBannerForm" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="filter_store_id" value="{{ $selectedStoreId }}">
                    <div class="modal-header">
                        <h6 class="modal-title">Edit Promotion Banner</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Assign Stores <small class="text-muted">(leave empty for All Stores)</small></label>
                                <select name="store_ids[]" id="edit_banner_store_ids" class="form-select store-multi-select" multiple>
                                    @foreach($stores as $store)
                                        <option value="{{ $store->id }}">{{ $store->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_banner_title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="edit_banner_title" name="title">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_price" class="form-label">Price</label>
                                <input type="number" class="form-control" id="edit_price" name="price" placeholder="0.00" step="0.01" min="0">
                            </div>
                            <div class="col-12 mb-3">
                                <label for="edit_banner_details" class="form-label">Details / Caption</label>
                                <textarea class="form-control" id="edit_banner_details" name="details" rows="2"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_banner_button_text" class="form-label">Button Text</label>
                                <input type="text" class="form-control" id="edit_banner_button_text" name="button_text">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_url" class="form-label">URL / Link</label>
                                <input type="text" class="form-control" id="edit_url" name="url">
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Banner Image</label>
                                <div class="img-preview-box">
                                    <img id="edit_banner_preview" src="" class="d-none" alt="preview">
                                    <i class="ri-image-add-line placeholder-icon" id="edit_banner_icon"></i>
                                    <button type="button" class="img-remove-btn d-none" id="edit_banner_remove" onclick="removeImage('edit_banner_image', 'edit_banner_preview', 'edit_banner_icon', 'remove_banner_image', 'edit_banner_remove')">
                                        <i class="ri-close-line"></i>
                                    </button>
                                </div>
                                <input type="hidden" name="remove_image" id="remove_banner_image" value="0">
                                <div class="mt-2">
                                    <label for="edit_banner_image" class="btn btn-sm btn-outline-secondary">Change Image</label>
                                    <input type="file" id="edit_banner_image" name="image" class="d-none" accept="image/*" onchange="previewImg(this, 'edit_banner_preview', 'edit_banner_icon', 'edit_banner_remove')">
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="mb-3">
                                    <label for="edit_banner_sort_order" class="form-label">Sort Order</label>
                                    <input type="number" class="form-control" id="edit_banner_sort_order" name="sort_order" min="0">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label d-block">Status</label>
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" id="edit_banner_status" name="status" value="1">
                                        <label class="form-check-label">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Banner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('js')
    <script>
        function previewImg(input, previewId, iconId, removeBtnId) {
            const preview = document.getElementById(previewId);
            const icon = document.getElementById(iconId);
            const removeBtn = removeBtnId ? document.getElementById(removeBtnId) : null;

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    if (icon) icon.classList.add('d-none');
                    if (removeBtn) removeBtn.classList.remove('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeImage(inputId, previewId, iconId, hiddenId, removeBtnId) {
            const preview = document.getElementById(previewId);
            const icon = document.getElementById(iconId);
            const hidden = document.getElementById(hiddenId);
            const fileInput = document.getElementById(inputId);
            const removeBtn = document.getElementById(removeBtnId);

            if (fileInput) fileInput.value = '';
            if (preview) { preview.src = ''; preview.classList.add('d-none'); }
            if (icon) { icon.classList.remove('d-none'); }
            if (hidden) hidden.value = '1';
            if (removeBtn) removeBtn.classList.add('d-none');
        }

        function parseStoreIds(raw) {
            if (Array.isArray(raw)) return raw.map(String);
            if (typeof raw === 'string' && raw.length) {
                try {
                    const parsed = JSON.parse(raw);
                    return Array.isArray(parsed) ? parsed.map(String) : [];
                } catch (e) {
                    return [];
                }
            }
            return [];
        }

        $(function () {
            $('.store-multi-select').each(function () {
                const $select = $(this);
                $select.select2({
                    width: '100%',
                    allowClear: true,
                    placeholder: 'All Stores',
                    dropdownParent: $select.closest('.modal')
                });
            });

            $('#sliderBannerTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                const tabName = $(e.target).data('tab-name');
                $('#filter_tab_input').val(tabName);
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tabName);
                window.history.replaceState({}, '', url.toString());
            });

            $(document).on('click', '.edit-slide-btn', function () {
                const data = this.dataset;
                const editForm = document.getElementById('editSlideForm');

                editForm.action = data.update_url;
                document.getElementById('edit_slide_title').value = data.title || '';
                document.getElementById('edit_offer_text').value = data.offer_text || '';
                document.getElementById('edit_slide_details').value = data.details || '';
                document.getElementById('edit_slide_button_text').value = data.button_text || '';
                document.getElementById('edit_button_url').value = data.button_url || '';
                document.getElementById('edit_slide_sort_order').value = data.sort_order || 0;
                document.getElementById('edit_slide_status').checked = data.status == 1;

                $('#edit_slide_store_ids').val(parseStoreIds(data.store_ids)).trigger('change');

                document.getElementById('remove_desktop_image').value = '0';
                document.getElementById('remove_mobile_image').value = '0';

                const desktopPreview = document.getElementById('edit_desktop_preview');
                const desktopIcon = document.getElementById('edit_desktop_icon');
                const desktopRemove = document.getElementById('edit_desktop_remove');
                if (data.has_desktop == 1) {
                    desktopPreview.src = data.desktop_image;
                    desktopPreview.classList.remove('d-none');
                    desktopIcon.classList.add('d-none');
                    desktopRemove.classList.remove('d-none');
                } else {
                    desktopPreview.classList.add('d-none');
                    desktopIcon.classList.remove('d-none');
                    desktopRemove.classList.add('d-none');
                }

                const mobilePreview = document.getElementById('edit_mobile_preview');
                const mobileIcon = document.getElementById('edit_mobile_icon');
                const mobileRemove = document.getElementById('edit_mobile_remove');
                if (data.has_mobile == 1) {
                    mobilePreview.src = data.mobile_image;
                    mobilePreview.classList.remove('d-none');
                    mobileIcon.classList.add('d-none');
                    mobileRemove.classList.remove('d-none');
                } else {
                    mobilePreview.classList.add('d-none');
                    mobileIcon.classList.remove('d-none');
                    mobileRemove.classList.add('d-none');
                }
            });

            $(document).on('click', '.edit-banner-btn', function () {
                const data = this.dataset;
                const editForm = document.getElementById('editBannerForm');

                editForm.action = data.update_url;
                document.getElementById('edit_banner_title').value = data.title || '';
                document.getElementById('edit_price').value = data.price || '';
                document.getElementById('edit_banner_details').value = data.details || '';
                document.getElementById('edit_banner_button_text').value = data.button_text || '';
                document.getElementById('edit_url').value = data.url || '';
                document.getElementById('edit_banner_sort_order').value = data.sort_order || 0;
                document.getElementById('edit_banner_status').checked = data.status == 1;

                $('#edit_banner_store_ids').val(parseStoreIds(data.store_ids)).trigger('change');

                document.getElementById('remove_banner_image').value = '0';

                const preview = document.getElementById('edit_banner_preview');
                const icon = document.getElementById('edit_banner_icon');
                const remove = document.getElementById('edit_banner_remove');
                if (data.has_image == 1) {
                    preview.src = data.image;
                    preview.classList.remove('d-none');
                    icon.classList.add('d-none');
                    remove.classList.remove('d-none');
                } else {
                    preview.classList.add('d-none');
                    icon.classList.remove('d-none');
                    remove.classList.add('d-none');
                }
            });
        });
    </script>
    @endpush

</x-backend-layout>
