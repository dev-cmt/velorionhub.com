<x-backend-layout title="System Settings">
    @push('css')
        <style>
            .frontend-feature-card {
                position: relative;
                display: flex;
                align-items: center;
                gap: 16px;
                min-height: 112px;
                padding: 18px;
                border: 1px solid #e7eaf0;
                border-radius: 14px;
                background: #fff;
                cursor: pointer;
                transition: border-color .22s ease, box-shadow .22s ease, transform .22s ease, background .22s ease;
            }

            .frontend-feature-card:hover {
                transform: translateY(-2px);
                border-color: #b9c9ff;
                box-shadow: 0 10px 24px rgba(35, 55, 90, .09);
            }

            .frontend-feature-card:has(.frontend-feature-input:checked) {
                border-color: #5b73e8;
                background: linear-gradient(110deg, #f7f8ff, #fff 70%);
                box-shadow: 0 6px 18px rgba(91, 115, 232, .10);
            }

            .frontend-feature-icon {
                display: grid;
                place-items: center;
                flex: 0 0 48px;
                width: 48px;
                height: 48px;
                border-radius: 12px;
                color: #5b73e8;
                background: #eef0ff;
                font-size: 21px;
                transition: transform .3s ease, color .2s ease, background .2s ease;
            }

            .frontend-feature-card:hover .frontend-feature-icon {
                transform: rotate(-6deg) scale(1.06);
            }

            .frontend-feature-copy { flex: 1; min-width: 0; }
            .frontend-feature-title { display: block; margin-bottom: 4px; color: #252b3b; font-weight: 700; }
            .frontend-feature-description { display: block; color: #7b8496; font-size: 12px; line-height: 1.45; }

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
                display: block;
                margin-top: 5px;
                color: #8a91a0;
                font-size: 11px;
                font-weight: 600;
                transition: color .2s ease;
            }

            .frontend-feature-input:checked ~ .frontend-feature-copy .frontend-feature-status { color: #4059cf; }
            @media (prefers-reduced-motion: reduce) {
                .frontend-feature-card, .frontend-feature-icon, .frontend-feature-switch, .frontend-feature-switch::after, .frontend-feature-status { transition: none; }
            }
        </style>
    @endpush

    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">System Settings</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">System Settings</li>
                </ol>
            </nav>
        </div>
    </div>
    <form action="{{ route('setting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-xl-7">
                <div class="card custom-card">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            Frontend Settings
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="frontend-feature-card" for="is_loading">
                                    <span class="frontend-feature-icon" aria-hidden="true"><i class="ri-loader-4-line"></i></span>
                                    <input type="hidden" name="is_loading" value="0">
                                    <input type="checkbox" name="is_loading" id="is_loading" value="1"
                                        class="frontend-feature-input" role="switch" aria-describedby="is-loading-description"
                                        data-setting="is_loading" data-update-url="{{ route('system-settings.feature.update') }}"
                                        {{ $settings ? ($settings->is_loading ? 'checked' : '') : '' }}>
                                    <span class="frontend-feature-switch" aria-hidden="true"></span>
                                    <span class="frontend-feature-copy">
                                        <span class="frontend-feature-title">Enable Pre-Loader</span>
                                        <span class="frontend-feature-description" id="is-loading-description">Show a short loading animation while pages open.</span>
                                        <span class="frontend-feature-status" data-enabled="Enabled" data-disabled="Disabled">{{ $settings?->is_loading ? 'Enabled' : 'Disabled' }}</span>
                                    </span>
                                </label>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="frontend-feature-card" for="is_slider">
                                    <span class="frontend-feature-icon" aria-hidden="true"><i class="ri-slideshow-3-line"></i></span>
                                    <input type="hidden" name="is_slider" value="0">
                                    <input type="checkbox" name="is_slider" id="is_slider" value="1"
                                        class="frontend-feature-input" role="switch" aria-describedby="is-slider-description"
                                        data-setting="is_slider" data-update-url="{{ route('system-settings.feature.update') }}"
                                        {{ $settings ? ($settings->is_slider ? 'checked' : '') : '' }}>
                                    <span class="frontend-feature-switch" aria-hidden="true"></span>
                                    <span class="frontend-feature-copy">
                                        <span class="frontend-feature-title">Enable Frontend Slider</span>
                                        <span class="frontend-feature-description" id="is-slider-description">Display the homepage banner slider.</span>
                                        <span class="frontend-feature-status" data-enabled="Enabled" data-disabled="Disabled">{{ $settings?->is_slider ? 'Enabled' : 'Disabled' }}</span>
                                    </span>
                                </label>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Frontend Theme</label>
                                <div class="row g-3" id="theme-preview-options">
                                    <div class="col-12 col-md-4">
                                        <label class="theme-preview-card border rounded p-2 d-block h-100" for="active_theme_frontend">
                                            <input class="form-check-input me-1" type="radio" name="active_theme_preview" id="active_theme_frontend" value="frontend" {{ ($settings?->active_theme ?? 'frontend') == 'frontend' ? 'checked' : '' }}>
                                            <span class="fw-semibold">Default</span>
                                            <img src="{{ asset('backend/images/theme-defult.png') }}" alt="Default frontend theme preview" class="img-fluid mt-2 rounded">
                                        </label>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label class="theme-preview-card border rounded p-2 d-block h-100" for="active_theme_theme1">
                                            <input class="form-check-input me-1" type="radio" name="active_theme_preview" id="active_theme_theme1" value="theme1" {{ ($settings?->active_theme ?? '') == 'theme1' ? 'checked' : '' }}>
                                            <span class="fw-semibold">Theme 1 — Stitchman</span>
                                            <img src="{{ asset('backend/images/theme1-stichman.png') }}" alt="Stitchman theme preview" class="img-fluid mt-2 rounded">
                                        </label>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label class="theme-preview-card border rounded p-2 d-block h-100" for="active_theme_theme2">
                                            <input class="form-check-input me-1" type="radio" name="active_theme_preview" id="active_theme_theme2" value="theme2" {{ ($settings?->active_theme ?? '') == 'theme2' ? 'checked' : '' }}>
                                            <span class="fw-semibold">Theme 2 — Redparts</span>
                                            <img src="{{ asset('backend/images/theme2-redparts.png') }}" alt="Redparts theme preview" class="img-fluid mt-2 rounded">
                                        </label>
                                    </div>
                                </div>
                                <script>
                                    (function () {
                                        var radios = document.querySelectorAll('[name="active_theme_preview"]');
                                        var csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
                                        var updateUrl = @json(route('system-settings.theme.update'));

                                        function saveTheme(theme) {
                                            radios.forEach(function (radio) { radio.disabled = true; });
                                            fetch(updateUrl, {
                                                method: 'PATCH',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'Accept': 'application/json',
                                                    'X-CSRF-TOKEN': csrfToken,
                                                    'X-Requested-With': 'XMLHttpRequest'
                                                },
                                                body: JSON.stringify({ active_theme: theme })
                                            }).then(function (response) {
                                                if (!response.ok) throw new Error('Theme could not be saved.');
                                                return response.json();
                                            }).then(function () {
                                                radios.forEach(function (radio) { radio.checked = radio.value === theme; });
                                                document.querySelectorAll('.theme-preview-card').forEach(function (card) {
                                                    card.classList.toggle('border-primary', card.querySelector('input').value === theme);
                                                });
                                                if (window.toastr) toastr.success('Frontend theme updated.');
                                            }).catch(function () {
                                                if (window.toastr) toastr.error('Could not update the frontend theme.');
                                            }).finally(function () {
                                                radios.forEach(function (radio) { radio.disabled = false; });
                                            });
                                        }

                                        radios.forEach(function (radio) {
                                            radio.addEventListener('change', function () {
                                                if (this.checked) saveTheme(this.value);
                                            });
                                        });
                                    })();
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card custom-card">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            Others Settings
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="fb_pixel" class="form-label">Facebook Pixel</label>
                                <textarea name="fb_pixel" class="form-control" id="fb_pixel">{{ $settings->fb_pixel ?? '' }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="gtm_head" class="form-label">GTM Head</label>
                                <textarea name="gtm_head" class="form-control" id="gtm_head">{{ $settings->gtm_head ?? '' }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="gtm_body" class="form-label">GTM Body</label>
                                <textarea name="gtm_body" class="form-control" id="gtm_body">{{ $settings->gtm_body ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>

    @push('js')
        <script>
            document.querySelectorAll('.frontend-feature-input').forEach(function (input) {
                input.addEventListener('change', function () {
                    var toggle = this;
                    var card = toggle.closest('.frontend-feature-card');
                    var status = card.querySelector('.frontend-feature-status');
                    var requestedValue = toggle.checked;
                    var previousValue = !requestedValue;

                    toggle.disabled = true;
                    status.textContent = 'Saving…';

                    fetch(toggle.dataset.updateUrl, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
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
