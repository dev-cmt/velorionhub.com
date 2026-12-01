<x-backend-layout title="Shipping Classes">
    <div class="d-md-flex align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div>
            <h1 class="page-title fw-semibold fs-18 mb-1">Shipping Classes</h1>
            <p class="text-muted mb-0">Manage shipping rates used by products.</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createShippingClassModal">
            <i class="bx bx-plus-circle me-1"></i> Add Shipping Class
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card custom-card">
        <div class="card-header"><div class="card-title">Shipping Class List</div></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th class="ps-4">#</th><th>Name</th><th>Description</th><th>Inside Rate</th><th>Outside Rate</th><th>Status</th><th class="text-center">Actions</th></tr></thead>
                <tbody>
                    @forelse($shippingClasses as $key => $shippingClass)
                        <tr>
                            <td class="ps-4">{{ $shippingClasses->firstItem() + $key }}</td>
                            <td class="fw-semibold">{{ $shippingClass->name }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($shippingClass->description, 70) }}</td>
                            <td>{{ number_format($shippingClass->inside_rate, 2) }}</td>
                            <td>{{ number_format($shippingClass->outside_rate, 2) }}</td>
                            <td><span class="badge {{ $shippingClass->status ? 'bg-success-transparent text-success' : 'bg-danger-transparent text-danger' }}">{{ $shippingClass->status ? 'Active' : 'Inactive' }}</span></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-info-light edit-shipping-class"
                                    data-id="{{ $shippingClass->id }}" data-name="{{ $shippingClass->name }}"
                                    data-description="{{ $shippingClass->description }}" data-inside-rate="{{ $shippingClass->inside_rate }}"
                                    data-outside-rate="{{ $shippingClass->outside_rate }}" data-status="{{ (int) $shippingClass->status }}"
                                    data-bs-toggle="modal" data-bs-target="#editShippingClassModal">
                                    <i class="bx bx-edit-alt"></i>
                                </button>
                                <form action="{{ route('shipping-classes.destroy', $shippingClass) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this shipping class?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger-light"><i class="bx bx-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-5">No shipping classes found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-center">{{ $shippingClasses->links() }}</div>
    </div>

    <div class="modal fade" id="createShippingClassModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
            <form action="{{ route('shipping-classes.store') }}" method="POST">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Add Shipping Class</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required maxlength="255"></div>
                    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Inside Rate</label><input name="inside_rate" type="number" min="0" step="0.01" class="form-control" value="0" required></div><div class="col-md-6 mb-3"><label class="form-label">Outside Rate</label><input name="outside_rate" type="number" min="0" step="0.01" class="form-control" value="0" required></div></div>
                    <div><label class="form-label">Status</label><select name="status" class="form-select"><option value="1">Active</option><option value="0">Inactive</option></select></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save</button></div>
            </form>
        </div></div>
    </div>

    <div class="modal fade" id="editShippingClassModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
            <form id="editShippingClassForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-header"><h5 class="modal-title">Edit Shipping Class</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Name</label><input id="edit_shipping_name" name="name" class="form-control" required maxlength="255"></div>
                    <div class="mb-3"><label class="form-label">Description</label><textarea id="edit_shipping_description" name="description" class="form-control" rows="2"></textarea></div>
                    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Inside Rate</label><input id="edit_inside_rate" name="inside_rate" type="number" min="0" step="0.01" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Outside Rate</label><input id="edit_outside_rate" name="outside_rate" type="number" min="0" step="0.01" class="form-control" required></div></div>
                    <div><label class="form-label">Status</label><select id="edit_shipping_status" name="status" class="form-select"><option value="1">Active</option><option value="0">Inactive</option></select></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Update</button></div>
            </form>
        </div></div>
    </div>

    @push('js')
    <script>
        $(document).on('click', '.edit-shipping-class', function () {
            const button = $(this);
            $('#editShippingClassForm').attr('action', @json(url('/shipping-classes')) + '/' + button.data('id'));
            $('#edit_shipping_name').val(button.data('name'));
            $('#edit_shipping_description').val(button.data('description'));
            $('#edit_inside_rate').val(button.data('inside-rate'));
            $('#edit_outside_rate').val(button.data('outside-rate'));
            $('#edit_shipping_status').val(button.data('status'));
        });
    </script>
    @endpush
</x-backend-layout>
