<x-backend-layout title="System Settings">
    @push('css')
        <style>
            .system-setting-hero {
                background: linear-gradient(135deg, #f8faff 0%, #eef2ff 100%);
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                padding: 18px 22px;
                margin-bottom: 20px;
            }

            .system-card {
                border: 1px solid #e7eaf0;
                border-radius: 14px;
                box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
                overflow: hidden;
                height: 100%;
                background: #fff;
            }

            .system-card-header {
                padding: 16px 20px;
                border-bottom: 1px solid #eef2f6;
                background: #fafcff;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            .system-card-icon {
                width: 40px;
                height: 40px;
                border-radius: 10px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                flex-shrink: 0;
            }

            .frontend-feature-card {
                position: relative;
                display: flex;
                align-items: center;
                gap: 16px;
                min-height: 104px;
                padding: 16px 18px;
                border: 1px solid #e7eaf0;
                border-radius: 12px;
                background: #fff;
                cursor: pointer;
                transition: border-color .22s ease, box-shadow .22s ease, transform .22s ease, background .22s ease;
            }

            .frontend-feature-card:hover {
                transform: translateY(-2px);
                border-color: #b9c9ff;
                box-shadow: 0 10px 24px rgba(35, 55, 90, .08);
            }

            .frontend-feature-card:has(.frontend-feature-input:checked) {
                border-color: #5b73e8;
                background: linear-gradient(110deg, #f7f8ff, #fff 70%);
                box-shadow: 0 6px 18px rgba(91, 115, 232, .10);
            }

            .frontend-feature-icon {
                display: grid;
                place-items: center;
                flex: 0 0 46px;
                width: 46px;
                height: 46px;
                border-radius: 12px;
                color: #5b73e8;
                background: #eef0ff;
                font-size: 20px;
                transition: transform .3s ease, color .2s ease, background .2s ease;
            }

            .frontend-feature-card:hover .frontend-feature-icon {
                transform: rotate(-6deg) scale(1.06);
            }

            .frontend-feature-copy { flex: 1; min-width: 0; }
            .frontend-feature-title { display: block; margin-bottom: 3px; color: #1e293b; font-weight: 700; font-size: 14px; }
            .frontend-feature-description { display: block; color: #64748b; font-size: 12px; line-height: 1.45; }

            .frontend-feature-input {
                position: absolute;
                width: 1px;
                height: 1px;
                opacity: 0;
            }

            .frontend-feature-switch {
                position: relative;
                flex: 0 0 48px;
                width: 48px;
                height: 27px;
                border-radius: 99px;
                background: #d9dee8;
                transition: background .25s ease;
            }

            .frontend-feature-switch::after {
                position: absolute;
                top: 3px;
                left: 3px;
                width: 21px;
                height: 21px;
                border-radius: 50%;
                background: #fff;
                box-shadow: 0 2px 5px rgba(20, 30, 50, .2);
                content: '';
                transition: transform .25s cubic-bezier(.2,.8,.2,1);
            }

            .frontend-feature-input:checked + .frontend-feature-switch { background: #536de5; }
            .frontend-feature-input:checked + .frontend-feature-switch::after { transform: translateX(21px); }
            .frontend-feature-input:focus-visible + .frontend-feature-switch { outline: 3px solid rgba(83, 109, 229, .25); outline-offset: 3px; }

            .frontend-feature-status {
                display: inline-block;
                margin-top: 6px;
                color: #64748b;
                font-size: 11px;
                font-weight: 600;
                transition: color .2s ease;
            }

            .frontend-feature-input:checked ~ .frontend-feature-copy .frontend-feature-status { color: #4059cf; }

            .store-theme-callout {
                border: 1px dashed #cbd5e1;
                border-radius: 12px;
                background: #f8fafc;
                padding: 16px 18px;
            }

            .tracking-textarea {
                font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
                font-size: 12px;
                line-height: 1.5;
                background: #fcfdff;
            }

            @media (prefers-reduced-motion: reduce) {
                .frontend-feature-card, .frontend-feature-icon, .frontend-feature-switch, .frontend-feature-switch::after, .frontend-feature-status { transition: none; }
            }
        </style>
    @endpush

    @php
        $resolvedTheme = $currentStore?->themeConfig() ?? \App\Models\Store::findThemeById(null);
    @endphp

    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div>
            <h1 class="page-title fw-semibold fs-18 mb-1">System Settings</h1>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">System Settings</li>
                </ol>
            </nav>
        </div>
        <div class="mt-md-0 mt-3 d-flex gap-2">
            <a href="{{ route('stores.index') }}" class="btn btn-outline-primary btn-sm px-3 fw-semibold">
                <i class="ri-store-2-line me-1"></i> Stores &amp; Themes
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="ri-checkbox-circle-line me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="system-setting-hero d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="system-card-icon bg-primary text-white">
                <i class="ri-settings-4-line"></i>
            </span>
            <div>
                <h2 class="fs-15 fw-bold text-dark mb-1">Storefront Behavior &amp; Global Scripts</h2>
                <p class="text-muted fs-12 mb-0">Toggle live UI features instantly and configure global tracking snippets. Store themes are managed per store.</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 bg-white border rounded-pill px-3 py-2">
            <span class="badge bg-primary-transparent text-primary">Active Store</span>
            <span class="fw-semibold fs-12 text-dark">{{ $currentStore->name ?? 'Default' }}</span>
            <span class="text-muted fs-12">&bull;</span>
            <span class="badge bg-indigo-transparent text-indigo">{{ $resolvedTheme['name'] ?? 'Primary (Default)' }}</span>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Frontend Toggles & Store Theme Notice --}}
        <div class="col-xl-6">
            <div class="system-card d-flex flex-column">
                <div class="system-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="system-card-icon bg-primary-transparent text-primary">
                            <i class="ri-layout-masonry-line"></i>
                        </span>
                        <div>
                            <h3 class="fs-15 fw-bold mb-0 text-dark">Frontend Features</h3>
                            <span class="text-muted fs-12">Changes are saved automatically when toggled</span>
                        </div>
                    </div>
                    <span class="badge bg-success-transparent text-success">Auto-Save</span>
                </div>

                <div class="card-body p-4 d-flex flex-column gap-3 flex-grow-1">
                    <label class="frontend-feature-card" for="is_loading">
                        <span class="frontend-feature-icon" aria-hidden="true"><i class="ri-loader-4-line"></i></span>
                        <input type="checkbox" name="is_loading" id="is_loading" value="1"
                            class="frontend-feature-input" role="switch" aria-describedby="is-loading-description"
                            data-setting="is_loading" data-update-url="{{ route('system-settings.feature.update') }}"
                            {{ $settings?->is_loading ? 'checked' : '' }}>
                        <span class="frontend-feature-switch" aria-hidden="true"></span>
                        <span class="frontend-feature-copy">
                            <span class="frontend-feature-title">Enable Pre-Loader</span>
                            <span class="frontend-feature-description" id="is-loading-description">Show a smooth loading animation while storefront pages open.</span>
                            <span class="frontend-feature-status" data-enabled="Enabled" data-disabled="Disabled">{{ $settings?->is_loading ? 'Enabled' : 'Disabled' }}</span>
                        </span>
                    </label>

                    <label class="frontend-feature-card" for="is_slider">
                        <span class="frontend-feature-icon" aria-hidden="true"><i class="ri-slideshow-3-line"></i></span>
                        <input type="checkbox" name="is_slider" id="is_slider" value="1"
                            class="frontend-feature-input" role="switch" aria-describedby="is-slider-description"
                            data-setting="is_slider" data-update-url="{{ route('system-settings.feature.update') }}"
                            {{ $settings?->is_slider ? 'checked' : '' }}>
                        <span class="frontend-feature-switch" aria-hidden="true"></span>
                        <span class="frontend-feature-copy">
                            <span class="frontend-feature-title">Enable Frontend Slider</span>
                            <span class="frontend-feature-description" id="is-slider-description">Display the homepage hero banner slider on supported themes.</span>
                            <span class="frontend-feature-status" data-enabled="Enabled" data-disabled="Disabled">{{ $settings?->is_slider ? 'Enabled' : 'Disabled' }}</span>
                        </span>
                    </label>

                    <div class="store-theme-callout mt-auto">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div>
                                <div class="fw-bold fs-13 text-dark mb-1">
                                    <i class="ri-palette-line text-primary me-1"></i> Store-Based Theme Selection
                                </div>
                                <p class="text-muted fs-12 mb-0">
                                    Each store chooses its own storefront theme from <code>config/theme.php</code>.
                                </p>
                            </div>
                            <a href="{{ route('stores.index') }}" class="btn btn-sm btn-primary fw-semibold">
                                Manage Store Themes <i class="ri-arrow-right-line ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Tracking & Analytics Scripts --}}
        <div class="col-xl-6">
            <form action="{{ route('setting.update') }}" method="POST" class="h-100">
                @csrf
                <div class="system-card d-flex flex-column">
                    <div class="system-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <span class="system-card-icon bg-success-transparent text-success">
                                <i class="ri-code-s-slash-line"></i>
                            </span>
                            <div>
                                <h3 class="fs-15 fw-bold mb-0 text-dark">Global Tracking &amp; Scripts</h3>
                                <span class="text-muted fs-12">Fallback pixel and Google Tag Manager snippets</span>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4 flex-grow-1">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="fb_pixel" class="form-label fw-semibold">Facebook Pixel Script / ID</label>
                                <textarea name="fb_pixel" class="form-control tracking-textarea" id="fb_pixel" rows="4"
                                    placeholder="Paste Facebook Pixel base code or pixel snippet...">{{ $settings->fb_pixel ?? '' }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="gtm_head" class="form-label fw-semibold">GTM Head Snippet</label>
                                <textarea name="gtm_head" class="form-control tracking-textarea" id="gtm_head" rows="5"
                                    placeholder="<!-- Google Tag Manager (head) -->">{{ $settings->gtm_head ?? '' }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="gtm_body" class="form-label fw-semibold">GTM Body Snippet</label>
                                <textarea name="gtm_body" class="form-control tracking-textarea" id="gtm_body" rows="5"
                                    placeholder="<!-- Google Tag Manager (noscript) -->">{{ $settings->gtm_body ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light border-top px-4 py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span class="text-muted fs-12">
                            <i class="ri-information-line me-1"></i> Per-store pixels can be configured under Stores &rarr; Marketplace.
                        </span>
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="ri-save-line me-1"></i> Save Settings
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('js')
        <script>
            document.querySelectorAll('.frontend-feature-input').forEach(function (input) {
                input.addEventListener('change', function () {
                    var toggle = this;
                    var card = toggle.closest('.frontend-feature-card');
                    var status = card.querySelector('.frontend-feature-status');
                    var requestedValue = toggle.checked;
                    var previousValue = !requestedValue;
                    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                        || document.querySelector('input[name="_token"]')?.value
                        || '{{ csrf_token() }}';

                    toggle.disabled = true;
                    status.textContent = 'Saving…';

                    fetch(toggle.dataset.updateUrl, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            setting: toggle.dataset.setting,
                            enabled: requestedValue
                        })
                    }).then(function (response) {
                        if (!response.ok) throw new Error('Could not save setting.');
                        return response.json();
                    }).then(function () {
                        status.textContent = requestedValue ? status.dataset.enabled : status.dataset.disabled;
                        if (window.toastr) toastr.success('Setting saved.');
                    }).catch(function () {
                        toggle.checked = previousValue;
                        status.textContent = previousValue ? status.dataset.enabled : status.dataset.disabled;
                        if (window.toastr) toastr.error('Could not save setting. Please try again.');
                    }).finally(function () {
                        toggle.disabled = false;
                    });
                });
            });
        </script>
    @endpush
</x-backend-layout>
