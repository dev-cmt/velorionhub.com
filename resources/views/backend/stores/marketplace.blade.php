<x-backend-layout title="Marketplace Settings - {{ $store->name }}">

    @php
        $pixels = $store->fb_pixels ?? [];
        $googleTrackings = $store->google_trackings ?? [];
        if (empty($pixels)) $pixels = [['pixel_id' => '', 'access_token' => '', 'status' => '1']];
        if (empty($googleTrackings)) $googleTrackings = [['tracking_id' => '', 'status' => '1']];
    @endphp

    <div>
        <div class="p-3 card custom-card mt-4">
            <div class="d-flex align-items-start justify-content-between gap-2">
                <div>
                    <div class="text-primary fs-11 fw-semibold text-uppercase">Store integrations</div>
                    <h1 class="mb-1 fs-4">Marketplace settings</h1>
                </div>
                <a href="{{ route('stores.index') }}" class="btn btn-light border flex-shrink-0"><i class="ti ti-chevron-left me-1"></i> Back to stores</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">Please review the marketplace settings and try again.</div>
        @endif

        <form action="{{ route('stores.marketplace.update', $store) }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-xxl-7">
                    <section class="h-100 card custom-card mt-0">
                        <div class="card-header d-flex align-items-start justify-content-between gap-2">
                            <div class="d-flex align-items-start gap-2"><span class="p-2 rounded bg-primary text-white"><i class="ri-facebook-fill"></i></span><div><h2 class="mb-1 fs-6">Facebook Pixel & CAPI</h2><p class="mb-0 text-muted fs-12">Send browser and server-side conversion events.</p></div></div>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="add-pixel-row"><i class="ri-add-line me-1"></i> Add pixel</button>
                        </div>
                        <div class="card-body" id="pixel-rows-container">
                            @foreach ($pixels as $index => $pixel)
                                <div class="p-2 mb-2 border rounded pixel-item bg-light">
                                    <span class="badge bg-primary mb-1">{{ $index + 1 }}</span>
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-4"><label class="form-label">Pixel ID</label><input type="text" class="form-control" name="fb_pixels[{{ $index }}][pixel_id]" value="{{ $pixel['pixel_id'] ?? '' }}" placeholder="1234567890987"></div>
                                        <div class="col-md-5"><label class="form-label">CAPI access token</label><input type="text" class="form-control" name="fb_pixels[{{ $index }}][access_token]" value="{{ $pixel['access_token'] ?? '' }}" placeholder="Conversion API token"></div>
                                        <div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="fb_pixels[{{ $index }}][status]"><option value="1" {{ ($pixel['status'] ?? '1') == '1' ? 'selected' : '' }}>Active</option><option value="0" {{ ($pixel['status'] ?? '') == '0' ? 'selected' : '' }}>Inactive</option></select></div>
                                        <div class="col-md-1"><button type="button" class="btn btn-outline-danger remove-pixel-row" title="Remove pixel" aria-label="Remove pixel"><i class="ri-delete-bin-line"></i></button></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <div class="col-12 col-xxl-5">
                    <section class="h-100 card custom-card mt-0">
                        <div class="card-header d-flex align-items-start justify-content-between gap-2">
                            <div class="d-flex align-items-start gap-2"><span class="p-2 rounded bg-success text-white"><i class="ri-google-fill"></i></span><div><h2 class="mb-1 fs-6">Google Tag Manager</h2><p class="mb-0 text-muted fs-12">Manage container IDs for storefront tracking.</p></div></div>
                            <button type="button" class="btn btn-sm btn-outline-success" id="add-google-row"><i class="ri-add-line me-1"></i> Add GTM</button>
                        </div>
                        <div class="card-body" id="google-rows-container">
                            @foreach ($googleTrackings as $gIndex => $gTrack)
                                <div class="p-2 mb-2 border rounded google-item bg-light">
                                    <span class="badge bg-success mb-1">{{ $gIndex + 1 }}</span>
                                    <div class="row g-2 align-items-end">
                                        <div class="col-sm-7"><label class="form-label">Container ID</label><input type="text" class="form-control font-monospace" name="google_trackings[{{ $gIndex }}][tracking_id]" value="{{ $gTrack['tracking_id'] ?? '' }}" placeholder="GTM-XXXXXXX"></div>
                                        <div class="col-sm-3"><label class="form-label">Status</label><select class="form-select" name="google_trackings[{{ $gIndex }}][status]"><option value="1" {{ ($gTrack['status'] ?? '1') == '1' ? 'selected' : '' }}>Active</option><option value="0" {{ ($gTrack['status'] ?? '') == '0' ? 'selected' : '' }}>Inactive</option></select></div>
                                        <div class="col-sm-2"><button type="button" class="btn btn-outline-danger remove-google-row" title="Remove GTM" aria-label="Remove GTM"><i class="ri-delete-bin-line"></i></button></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>
            </div>
            <div class="d-flex justify-content-between py-2">
                <span class="text-muted fs-12 text-center text-sm-start"><i class="ri-information-line me-1"></i> Empty rows are ignored when saved.</span>
                <button type="submit" class="btn btn-primary px-3 flex-shrink-0"><i class="ri-save-line me-1"></i> Save settings</button>
            </div>
        </form>
    </div>

@push('js')
    <script>
        let pixelIndex = {{ count($pixels) }};
        let googleIndex = {{ count($googleTrackings) }};

        $('#add-pixel-row').on('click', function() {
            $('#pixel-rows-container').append(`<div class="p-2 mb-2 border rounded pixel-item bg-light"><span class="badge bg-primary mb-1">${pixelIndex + 1}</span><div class="row g-2 align-items-end"><div class="col-md-4"><label class="form-label">Pixel ID</label><input type="text" class="form-control" name="fb_pixels[${pixelIndex}][pixel_id]" placeholder="1234567890987"></div><div class="col-md-5"><label class="form-label">CAPI access token</label><input type="text" class="form-control" name="fb_pixels[${pixelIndex}][access_token]" placeholder="Conversion API token"></div><div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="fb_pixels[${pixelIndex}][status]"><option value="1" selected>Active</option><option value="0">Inactive</option></select></div><div class="col-md-1"><button type="button" class="btn btn-outline-danger remove-pixel-row" title="Remove pixel" aria-label="Remove pixel"><i class="ri-delete-bin-line"></i></button></div></div></div>`);
            pixelIndex++;
        });
        $('#add-google-row').on('click', function() {
            $('#google-rows-container').append(`<div class="p-2 mb-2 border rounded google-item bg-light"><span class="badge bg-success mb-1">${googleIndex + 1}</span><div class="row g-2 align-items-end"><div class="col-sm-7"><label class="form-label">Container ID</label><input type="text" class="form-control font-monospace" name="google_trackings[${googleIndex}][tracking_id]" placeholder="GTM-XXXXXXX"></div><div class="col-sm-3"><label class="form-label">Status</label><select class="form-select" name="google_trackings[${googleIndex}][status]"><option value="1" selected>Active</option><option value="0">Inactive</option></select></div><div class="col-sm-2"><button type="button" class="btn btn-outline-danger remove-google-row" title="Remove GTM" aria-label="Remove GTM"><i class="ri-delete-bin-line"></i></button></div></div></div>`);
            googleIndex++;
        });
        $(document).on('click', '.remove-pixel-row', function() { $(this).closest('.pixel-item').remove(); });
        $(document).on('click', '.remove-google-row', function() { $(this).closest('.google-item').remove(); });
    </script>
@endpush
</x-backend-layout>
