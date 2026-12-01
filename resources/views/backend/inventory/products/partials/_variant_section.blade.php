@php
    $hasVariant = old('has_variant', $hasVariant ?? false);
    $productId = $productId ?? null;
    $selectedAttributeIds = $selectedAttributeIds ?? [];
    $selectedItems = $selectedItems ?? [];
    $existingImages = $existingImages ?? [];
    $attributes = $attributes ?? collect();
    if ($attributes->isNotEmpty() && !$attributes->first()->relationLoaded('items')) {
        $attributes->load('items');
    }
@endphp

<style>
    .attr-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fafcff;
        padding: 12px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .attr-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }
    .attr-card.active {
        background: #ffffff;
        border-color: #c7d2fe;
    }
    .btn-add-item {
        background: #6c5ce7;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 10px;
        line-height: 1.2;
        display: inline-flex;
        align-items: center;
        transition: background .15s ease;
    }
    .btn-add-item:hover {
        background: #5b4bc4;
        color: #ffffff;
    }
    .attr-card .choices__inner {
        border: 1px solid #e2e8f0 !important;
        border-radius: 6px !important;
        background: #ffffff !important;
        min-height: 38px !important;
        padding: 3px 8px !important;
        font-size: 13px !important;
    }
    .attr-card .choices__input {
        font-size: 13px !important;
        margin-bottom: 0 !important;
    }
    .attr-card .choices__list--multiple .choices__item {
        background: #6c5ce7 !important;
        border: 1px solid #6c5ce7 !important;
        border-radius: 4px !important;
        font-size: 12px !important;
        padding: 2px 7px !important;
    }
</style>

<!-- Product Variants Card -->
<div class="card custom-card">
    <div class="card-header justify-content-between align-items-center">
        <div class="card-title d-flex align-items-center gap-2 mb-0">
            <i class="ri-equalizer-line fs-18 text-primary"></i>
            <span class="fw-bold">Attributes</span>
        </div>
        <div class="custom-toggle-switch d-flex align-items-center">
            <input type="hidden" name="has_variant" value="0">
            <input id="hasVariantToggle" name="has_variant" type="checkbox" value="1" {{ $hasVariant ? 'checked' : '' }}>
            <label for="hasVariantToggle" class="label-primary mb-0"></label>
        </div>
    </div>

    <div class="card-body" id="variant_card_body" style="{{ $hasVariant ? '' : 'display:none;' }}">
        {{-- Attributes Grid (Cards with Checkbox, Name, + Add Item, and Multi-Select) --}}
        <div class="row g-3" id="attributes_grid">
            @forelse($attributes as $attribute)
                @php
                    $itemsSelected = $selectedItems[$attribute->id] ?? [];
                    $isChecked = !empty($itemsSelected) || in_array($attribute->id, $selectedAttributeIds);
                @endphp
                <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-12 attribute-col" data-attr-id="{{ $attribute->id }}">
                    <div class="attr-card h-100 {{ $isChecked ? 'active' : '' }}">
                        {{-- Card Header: Checkbox + Name + Add Item Button --}}
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-check-label d-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                                <input type="checkbox"
                                       class="form-check-input attr-checkbox mt-0"
                                       data-id="{{ $attribute->id }}"
                                       {{ $isChecked ? 'checked' : '' }}>
                                <span class="fw-bold text-dark fs-13">{{ $attribute->name }}</span>
                            </label>

                            <button type="button"
                                    class="btn-add-item"
                                    data-id="{{ $attribute->id }}"
                                    data-name="{{ $attribute->name }}"
                                    title="Add new {{ $attribute->name }} item">
                                + Add Item
                            </button>
                        </div>

                        {{-- Multi-Select Dropdown --}}
                        <div>
                            <select class="form-select attribute-item"
                                    id="attr_select_{{ $attribute->id }}"
                                    data-id="{{ $attribute->id }}"
                                    data-name="{{ $attribute->name }}"
                                    data-has-image="{{ $attribute->has_image ? 1 : 0 }}"
                                    name="attribute_items[{{ $attribute->id }}][]"
                                    multiple>
                                @foreach ($attribute->items as $item)
                                    <option value="{{ $item->id }}" {{ in_array($item->id, $itemsSelected) ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Image Upload Fields for Attributes with Images (e.g. Color) --}}
                        @if ($attribute->has_image)
                            <div class="image-upload-container mt-2 {{ empty($itemsSelected) ? 'd-none' : '' }}" data-attr-id="{{ $attribute->id }}">
                                <label class="form-label fw-semibold fs-11 text-muted mb-1">
                                    <i class="ri-image-line me-1"></i> Images for {{ $attribute->name }}
                                </label>
                                <div class="image-upload-fields border rounded p-2 bg-white">
                                    @foreach ($itemsSelected as $itemId)
                                        @php
                                            $itemName = optional($attribute->items->firstWhere('id', $itemId))->name ?? 'N/A';
                                            $imagePath = $existingImages[$attribute->id][$itemId] ?? null;
                                        @endphp
                                        <div class="d-flex align-items-center mb-2 single-upload-field" data-item-id="{{ $itemId }}" data-existing="1">
                                            <span class="me-2 fw-semibold text-secondary fs-11 attribute-image-label text-truncate" style="min-width: 65px; max-width: 90px;" title="{{ $itemName }}">{{ $itemName }}</span>
                                            <input type="file" name="attribute_images[{{ $attribute->id }}][{{ $itemId }}]" class="form-control form-control-sm attribute-image-input" accept="image/*">
                                            <img src="{{ $imagePath ? asset($imagePath) : '' }}" alt="{{ $itemName }}" class="attribute-image-preview ms-2 {{ $imagePath ? '' : 'd-none' }}" style="height:32px;width:32px;object-fit:cover;border-radius:4px;border:1px solid #e2e8f0;">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-3">
                    No attributes found. <a href="{{ route('attributes.index') }}" target="_blank">Create attributes</a> first.
                </div>
            @endforelse
        </div>

        {{-- Variant Combinations Table Preview --}}
        <div id="variant_combinations_container" class="mt-4"></div>
    </div>
</div>

@push('js')
<script>
    $(function() {
        const productId = @json($productId);
        const variantCombinationsUrl = @json(route('products.getItemsCombo'));
        const addItemUrl = @json(route('attribute-items.store'));
        const choicesMap = {};

        // 1. Initialize Choices.js for each attribute select
        $('.attribute-item').each(function() {
            const attrId = $(this).data('id');
            choicesMap[attrId] = new Choices(this, {
                removeItemButton: true,
                searchEnabled: true,
                placeholderValue: 'Select attribute',
                itemSelectText: '',
                shouldSort: false
            });
        });

        // 2. Load Combinations from active attributes
        function loadVariantCombinations() {
            const attrs = [];

            $('.attr-checkbox:checked').each(function() {
                const attrId = $(this).data('id');
                const val = $(`#attr_select_${attrId}`).val();
                if (val && val.length) {
                    attrs.push({ id: attrId, items: val.map(Number) });
                }
            });

            if (!attrs.length) {
                return $('#variant_combinations_container').html('');
            }

            const currentVariants = $('#variant_combinations_container table tbody tr').map(function() {
                const $tr = $(this);
                const itemIdsStr = $tr.find('input[name="variants[attribute_item_ids][]"]').val();
                return itemIdsStr ? {
                    id: $tr.find('input[name="variants[id][]"]').val() || null,
                    items: itemIdsStr.split(',').map(Number),
                    variant_sku: $tr.find('input[name="variants[variant_sku][]"]').val(),
                    variant_price: $tr.find('input[name="variants[variant_price][]"]').val(),
                    purchase_cost: $tr.find('input[name="variants[purchase_cost][]"]').val(),
                    variant_stock: $tr.find('input[name="variants[variant_stock][]"]').val()
                } : null;
            }).get().filter(Boolean);

            $.get(variantCombinationsUrl, {
                sku: $('#sku').val(),
                sale_price: $('#sale_price').val(),
                purchase_price: $('#purchase_price').val(),
                total_stock: $('#total_stock').val(),
                attributes: attrs,
                product_id: productId,
                current_variants: currentVariants
            }, html => $('#variant_combinations_container').html(html));
        }

        // 3. Sync Image Upload Fields for attributes with images (e.g. Color)
        function syncImageUploadFields(attrId) {
            const $select = $(`#attr_select_${attrId}`);
            if (!$select.data('has-image')) return;

            const container = $(`.image-upload-container[data-attr-id="${attrId}"]`);
            const fieldsWrap = container.find('.image-upload-fields');
            const selectedIds = ($select.val() || []).map(String);

            if (!selectedIds.length) {
                container.addClass('d-none');
                return;
            }
            container.removeClass('d-none');

            // Remove unselected fields
            fieldsWrap.find('.single-upload-field').each(function() {
                const fieldItemId = String($(this).data('item-id'));
                if (!selectedIds.includes(fieldItemId)) $(this).remove();
            });

            // Add new fields
            selectedIds.forEach(itemId => {
                if (fieldsWrap.find(`[data-item-id="${itemId}"]`).length) return;
                const itemName = $select.find(`option[value="${itemId}"]`).text() || 'Item';
                fieldsWrap.append(`
                    <div class="d-flex align-items-center mb-2 single-upload-field" data-item-id="${itemId}">
                        <span class="me-2 fw-semibold text-secondary fs-11 attribute-image-label text-truncate" style="min-width: 65px; max-width: 90px;" title="${itemName}">${itemName}</span>
                        <input type="file" name="attribute_images[${attrId}][${itemId}]" class="form-control form-control-sm attribute-image-input" accept="image/*">
                        <img src="" alt="${itemName}" class="attribute-image-preview ms-2 d-none" style="height:32px;width:32px;object-fit:cover;border-radius:4px;border:1px solid #e2e8f0;">
                    </div>
                `);
            });
        }

        // 4. File input preview
        function setAttributeImagePreview(input) {
            const $field = $(input).closest('.single-upload-field');
            const $img = $field.find('.attribute-image-preview');
            const file = input.files?.[0];
            if (!file) return $img.attr('src', '').addClass('d-none');
            const url = URL.createObjectURL(file);
            $img.attr('src', url).removeClass('d-none');
        }

        // Toggle variant section visibility
        $('#hasVariantToggle').on('change', function() {
            $('#variant_card_body').toggle(this.checked);
        });

        // Checkbox change handler
        $(document).on('change', '.attr-checkbox', function() {
            const attrId = $(this).data('id');
            const $card = $(this).closest('.attr-card');
            if (this.checked) {
                $card.addClass('active');
            } else {
                $card.removeClass('active');
                if (choicesMap[attrId]) choicesMap[attrId].removeActiveItems();
                syncImageUploadFields(attrId);
            }
            loadVariantCombinations();
        });

        // Multi-select change handler
        $(document).on('change', '.attribute-item', function() {
            const attrId = $(this).data('id');
            const vals = $(this).val();
            const $chk = $(`.attr-checkbox[data-id="${attrId}"]`);
            const $card = $chk.closest('.attr-card');

            if (vals && vals.length) {
                $chk.prop('checked', true);
                $card.addClass('active');
            } else {
                $chk.prop('checked', false);
                $card.removeClass('active');
            }

            syncImageUploadFields(attrId);
            loadVariantCombinations();
        });

        // "+ Add Item" Button click
        $(document).on('click', '.btn-add-item', function(e) {
            e.preventDefault();
            const attrId = $(this).data('id');
            const attrName = $(this).data('name');

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: `Add item to ${attrName}`,
                    input: 'text',
                    inputPlaceholder: `Enter new ${attrName} (e.g. Red, XL, etc.)`,
                    showCancelButton: true,
                    confirmButtonText: 'Add Item',
                    confirmButtonColor: '#6c5ce7',
                    cancelButtonColor: '#64748b',
                    inputValidator: (val) => {
                        if (!val || !val.trim()) return 'Item name is required!';
                    }
                }).then((res) => {
                    if (res.isConfirmed && res.value) {
                        saveNewAttributeItem(attrId, res.value.trim());
                    }
                });
            } else {
                const val = prompt(`Enter new item for ${attrName}:`);
                if (val && val.trim()) saveNewAttributeItem(attrId, val.trim());
            }
        });

        function saveNewAttributeItem(attrId, name) {
            $.post(addItemUrl, {
                attribute_id: attrId,
                name: name,
                _token: '{{ csrf_token() }}'
            }, function(res) {
                if (res && res.success && res.item) {
                    const choice = choicesMap[attrId];
                    if (choice) {
                        choice.setChoices([{
                            value: String(res.item.id),
                            label: res.item.name,
                            selected: true
                        }], 'value', 'label', false);
                    }
                    $(`.attr-checkbox[data-id="${attrId}"]`).prop('checked', true);
                    $(`.attribute-col[data-attr-id="${attrId}"] .attr-card`).addClass('active');
                    syncImageUploadFields(attrId);
                    loadVariantCombinations();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Item Added!',
                            text: `"${res.item.name}" has been added and selected.`,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                }
            }).fail(function(xhr) {
                const msg = xhr.responseJSON?.message || 'Failed to add item.';
                if (typeof Swal !== 'undefined') Swal.fire('Error', msg, 'error');
                else alert(msg);
            });
        }

        // Live refresh on price / stock / sku change
        $(document)
            .on('change', '.attribute-image-input', function() { setAttributeImagePreview(this); })
            .on('keyup change', '#sku, #sale_price, #purchase_price, #total_stock', loadVariantCombinations)
            .on('click', '.remove-variant', function() { $(this).closest('tr').remove(); });

        // Initial combinations load (e.g. edit mode)
        loadVariantCombinations();
    });
</script>
@endpush
