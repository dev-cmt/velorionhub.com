<x-backend-layout title="Courier Settings - {{ $store->name }}">
    @push('css')
    <style>
        .courier-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            background: #ffffff;
            margin-bottom: 24px;
        }
        .courier-card-header {
            background: #f8fafc;
            border-bottom: 1px solid #edf2f7;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .courier-logo-badge {
            height: 40px;
            max-width: 120px;
            object-fit: contain;
        }
    </style>
    @endpush

    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div>
            <h1 class="page-title fw-semibold fs-18 mb-1">
                Courier Settings &mdash; <span class="text-primary">{{ $store->name }}</span>
            </h1>
            <nav>
                <ol class="breadcrumb mb-0" style="font-size: 12px;">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('stores.index') }}" class="text-muted">Stores</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">{{ $store->name }} Couriers</li>
                </ol>
            </nav>
        </div>
        <div class="mt-md-0 mt-3 d-flex align-items-center gap-2">
            <a href="{{ route('stores.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="ri-arrow-left-line me-1"></i> Back to Stores
            </a>
            <a href="{{ route('couriers.index') }}" class="btn btn-primary-light btn-sm px-3">
                <i class="ri-settings-3-line me-1"></i> All Couriers List
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ri-check-line me-1 align-middle fs-16"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Couriers List --}}
    <div class="row">
        <div class="col-12">
            @forelse($couriers as $courier)
                @php
                    $setting = $courier->setting;
                @endphp

                <div class="courier-card">
                    <div class="courier-card-header">
                        <div class="d-flex align-items-center gap-3">
                            <span class="fs-16 fw-bold text-dark">{{ $courier->name }}</span>

                            @if($courier->slug == 'pathao')
                                <img class="courier-logo-badge" src="{{ asset('backend/images/courier-logo/pathao.jpg') }}" alt="Pathao">
                            @elseif($courier->slug == 'steadfast')
                                <img class="courier-logo-badge" src="{{ asset('backend/images/courier-logo/steadfast.jpg') }}" alt="Steadfast">
                            @elseif($courier->slug == 'carrybee')
                                <img class="courier-logo-badge" src="{{ asset('backend/images/courier-logo/carrybee.png') }}" alt="Carrybee">
                            @elseif($courier->slug == 'redx')
                                <img class="courier-logo-badge" src="{{ asset('backend/images/courier-logo/redx.jpg') }}" alt="RedX">
                            @endif
                        </div>

                        <div>
                            @if($setting && $setting->status)
                                <span class="badge bg-success-transparent text-success fw-bold px-3 py-2 rounded-pill fs-12">
                                    <i class="ri-checkbox-circle-line me-1"></i> Enabled for this Store
                                </span>
                            @else
                                <span class="badge bg-danger-transparent text-danger fw-bold px-3 py-2 rounded-pill fs-12">
                                    <i class="ri-close-circle-line me-1"></i> Disabled
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-4">

                            {{-- Dynamic courier webhook URL --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">Webhook URL</label>
                                <div class="input-group">
                                    <input type="text" class="form-control bg-white" readonly
                                        id="webhook-url-{{ $courier->id }}"
                                        value="{{ route('couriers.webhook', ['courier' => $courier->slug]) }}">
                                    <button type="button" class="btn btn-outline-primary px-4"
                                        onclick="copyWebhookUrl('webhook-url-{{ $courier->id }}', this)">
                                        <i class="ri-file-copy-line me-1"></i> <span>Copy</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Form --}}
                            <div class="col-lg-7">
                                <form action="{{ route('store.couriers.update') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="courier_id" value="{{ $courier->id }}">
                                    <input type="hidden" name="store_id"   value="{{ $storeId }}">

                                    <div class="p-3 rounded-3 bg-light border mb-3">
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" value="1"
                                                name="status" id="status_{{ $courier->id }}"
                                                {{ $setting && $setting->status ? 'checked' : '' }}>
                                            <label class="form-check-label fw-bold text-dark ms-2" for="status_{{ $courier->id }}">
                                                Enable {{ $courier->name }} for {{ $store->name }}
                                            </label>
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        {{-- Pathao specific fields --}}
                                        @if ($courier->slug == 'pathao')
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Email</label>
                                                <input type="email" class="form-control" name="email" placeholder="store@example.com" value="{{ $setting->email ?? $store->email }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Phone</label>
                                                <input type="text" class="form-control" name="phone" placeholder="017XXXXXXXX"
                                                    value="{{ $setting->phone ?? $store->phone }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Password</label>
                                                <input type="password" class="form-control" name="password"
                                                    placeholder="{{ !empty($setting->password) ? '•••••••• (Leave blank to keep)' : 'Enter password' }}"
                                                    autocomplete="new-password">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Pathao Store ID</label>
                                                <input type="text" class="form-control" name="store_code"
                                                    placeholder="e.g. {{ $courier->slug == 'pathao' ? '12345' : ($store->code ?? 'USM') }}"
                                                    value="{{ $setting->store_code ?? '' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Client ID</label>
                                                <input type="text" class="form-control" name="client_id"
                                                    value="{{ $setting->client_id ?? '' }}">
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Client Secret</label>
                                                <input type="password" class="form-control" name="client_secret"
                                                    placeholder="{{ !empty($setting->client_secret) ? '•••••••• (Leave blank to keep)' : 'Enter secret' }}">
                                            </div>
                                        {{-- Steadfast specific fields --}}
                                        @elseif ($courier->slug == 'steadfast')
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Email</label>
                                                <input type="email" class="form-control" name="email" placeholder="store@example.com" value="{{ $setting->email ?? $store->email }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Phone</label>
                                                <input type="text" class="form-control" name="phone"
                                                    placeholder="017XXXXXXXX"
                                                    value="{{ $setting->phone ?? $store->phone }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Password</label>
                                                <input type="password" class="form-control" name="password"
                                                    placeholder="{{ !empty($setting->password) ? '•••••••• (Leave blank to keep)' : 'Enter password' }}"
                                                    autocomplete="new-password">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">API Key <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="api_key" placeholder="Steadfast API Key" value="{{ $setting->api_key ?? '' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Secret Key <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="secret_key"
                                                    placeholder="Steadfast Secret Key"
                                                    value="{{ $setting->secret_key ?? '' }}">
                                            </div>
                                        {{-- Carrybee specific fields --}}
                                        @elseif ($courier->slug == 'carrybee')
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Phone</label>
                                                <input type="text" class="form-control" name="phone"
                                                    placeholder="017XXXXXXXX"
                                                    value="{{ $setting->phone ?? $store->phone }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Password</label>
                                                <input type="password" class="form-control" name="password"
                                                    placeholder="{{ !empty($setting->password) ? '•••••••• (Leave blank to keep)' : 'Enter password' }}"
                                                    autocomplete="new-password">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">
                                                    Carrybee Store ID
                                                </label>
                                                <input type="text" class="form-control" name="store_code"
                                                    placeholder="e.g. {{ $courier->slug == 'pathao' ? '12345' : ($store->code ?? 'USM') }}"
                                                    value="{{ $setting->store_code ?? '' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Client Context</label>
                                                <input type="text" class="form-control" name="client_context"
                                                    placeholder="e.g. 206"
                                                    value="{{ $setting->client_context ?? '' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Client ID</label>
                                                <input type="text" class="form-control" name="client_id"
                                                    value="{{ $setting->client_id ?? '' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Client Secret</label>
                                                <input type="password" class="form-control" name="client_secret"
                                                    placeholder="{{ !empty($setting->client_secret) ? '•••••••• (Leave blank to keep)' : 'Enter secret' }}">
                                            </div>
                                        {{-- seventon specific fields --}}
                                        @elseif ($courier->slug == 'seventon')
                                        <div class="col-md-6">
                                                <label class="form-label fw-semibold">Email</label>
                                                <input type="email" class="form-control" name="email" placeholder="store@example.com" value="{{ $setting->email ?? $store->email }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Phone</label>
                                                <input type="text" class="form-control" name="phone"
                                                    placeholder="017XXXXXXXX"
                                                    value="{{ $setting->phone ?? $store->phone }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Password</label>
                                                <input type="password" class="form-control" name="password"
                                                    placeholder="{{ !empty($setting->password) ? '•••••••• (Leave blank to keep)' : 'Enter password' }}"
                                                    autocomplete="new-password">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">API Key <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="api_key" placeholder="Steadfast API Key" value="{{ $setting->api_key ?? '' }}">
                                            </div>
                                        {{-- RedX specific fields --}}
                                        @elseif ($courier->slug == 'redx')
                                            <div class="col-md-12">
                                                <label class="form-label fw-semibold">API Token / Key</label>
                                                <input type="text" class="form-control" name="api_key"
                                                    placeholder="RedX API Token"
                                                    value="{{ $setting->api_key ?? '' }}">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-success fw-semibold px-4">
                                            <i class="ri-save-line me-1"></i> Save {{ $courier->name }} Settings
                                        </button>
                                    </div>
                                </form>
                            </div>

                            {{-- Tokens & Info Column --}}
                            <div class="col-lg-5">
                                <div class="bg-light p-3 rounded-3 border h-100 d-flex flex-column justify-content-between">

                                    @if($courier->slug == 'pathao' || $courier->slug == 'Jhatpot' || $courier->slug == 'seventon' )
                                        <div>
                                            <h6 class="fw-bold mb-3 fs-13 text-muted text-uppercase">
                                                <i class="ri-key-2-line me-1 text-primary"></i> Token Information
                                            </h6>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold fs-12">Access Token</label>
                                                <textarea readonly class="form-control bg-white font-monospace" rows="4"
                                                    style="font-size:0.75rem" placeholder="Token will appear here once generated">{{ $setting->access_token ?? '' }}</textarea>
                                            </div>
                                        </div>
                                        @if($courier->slug == 'pathao')
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold fs-12">Refresh Token</label>
                                                <textarea readonly class="form-control bg-white font-monospace" rows="2"
                                                    style="font-size:0.75rem" placeholder="Refresh token (if applicable)">{{ $setting->refresh_token ?? '' }}</textarea>
                                            </div>
                                            <div class="mt-3 border-top">
                                                <form action="{{ route('generate.courier.token') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="courier_id" value="{{ $courier->id }}">
                                                    <input type="hidden" name="store_id"   value="{{ $storeId }}">
                                                    <button class="btn btn-info w-100 py-2 fw-semibold text-white">
                                                        <i class="ri-refresh-line me-1"></i> Generate Pathao Access Token
                                                    </button>
                                                </form>
                                                <small class="text-muted d-block text-center mt-1">
                                                    Ensure Client ID, Secret, Email and Password are saved first.
                                                </small>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="card custom-card text-center py-5">
                    <i class="ri-truck-line fs-32 text-muted mb-2 d-block"></i>
                    <h5 class="fw-bold mb-1">No Couriers Available</h5>
                    <p class="text-muted fs-13 mb-3">Please configure at least one courier in System Settings first.</p>
                    <div>
                        <a href="{{ route('system-settings.index') }}" class="btn btn-primary btn-sm px-3">
                            <i class="ri-add-line me-1"></i> Go to Courier Management
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    @push('js')
    <script>
        function copyWebhookUrl(inputId, button) {
            const input = document.getElementById(inputId);
            navigator.clipboard.writeText(input.value).then(() => {
                const label = button.querySelector('span');
                label.textContent = 'Copied';
                setTimeout(() => label.textContent = 'Copy', 1500);
            }).catch(() => {
                input.select();
                document.execCommand('copy');
            });
        }
    </script>
    @endpush
</x-backend-layout>
