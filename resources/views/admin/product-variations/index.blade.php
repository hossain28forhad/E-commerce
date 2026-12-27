@extends('layouts.admin')

@section('page_title', 'Product Variations')
@section('content_width', 'max-w-7xl')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('admin.dashboard') }}"
                class="mb-2 inline-flex items-center text-sm font-medium text-gray-500 hover:text-red-600">
                &larr; Back to Dashboard
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Product Variations</h1>
            <p class="mt-1 text-sm text-gray-500">Manage product sizes, colors, prices and stock.</p>
        </div>

        <button type="button" id="addVariationBtn"
            class="rounded-lg bg-brand px-5 py-3 font-semibold text-white hover:bg-brand-dark">
            + Add Variation
        </button>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto p-4">
            <table id="variationTable" class="display w-full">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Price</th>
                        <th>Discount</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

{{-- Add/Edit Modal --}}
<div id="variationModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-3">
    <div class="my-3 flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-xl bg-white shadow-xl">

        <div class="flex shrink-0 items-center justify-between border-b px-5 py-3">
            <h2 id="modalTitle" class="text-lg font-bold text-gray-900">Add Variation</h2>
            <button type="button" id="closeVariationModal"
                class="text-2xl text-gray-500 hover:text-red-600">&times;</button>
        </div>

        <form id="variationForm" enctype="multipart/form-data" class="space-y-4 overflow-y-auto p-5">
            @csrf
            <input type="hidden" id="variationId">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="sm:col-span-2">
                    <label class="mb-1 block text-sm font-semibold">Product *</label>
                    <select name="product_id" id="product_id" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->name }} ({{ $product->sku }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold">Variation SKU *</label>
                    <input type="text" name="sku" id="sku" required maxlength="100"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold">Size</label>
                    <input type="text" name="size" id="size" placeholder="S, M, L, XL"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold">Color</label>
                    <input type="text" name="color" id="color" placeholder="Red, Black, Blue"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold">Price *</label>
                    <input type="number" name="price" id="price" required min="0.01" step="0.01"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold">Discount Price</label>
                    <input type="number" name="discount_price" id="discount_price" min="0.01" step="0.01"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold">Stock Quantity *</label>
                    <input type="number" name="stock_quantity" id="stock_quantity" required min="0"
                        value="0" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1 block text-sm font-semibold">Variation Image</label>
                    <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                    <img id="currentImage" src="" alt="Variation image"
                        class="mt-2 hidden h-20 w-20 rounded-lg border object-cover">
                </div>

                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="is_active" value="1" checked
                            class="rounded border-gray-300 text-red-600">
                        <span class="text-sm font-medium">Active</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t pt-4">
                <button type="button" id="cancelVariation"
                    class="rounded-lg border border-gray-300 px-5 py-2 font-semibold text-gray-700 hover:bg-gray-100">
                    Cancel
                </button>
                <button type="submit" id="saveVariation"
                    class="rounded-lg bg-brand px-5 py-2 font-semibold text-white hover:bg-brand-dark">
                    Save Variation
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function initWhenReady() {
    if (!window.jQuery || !window.DataTable || !window.Swal || !window.toastr) {
        window.addEventListener('jquery:ready', initWhenReady, { once: true });
        return;
    }

    const $ = window.jQuery;

    const table = new window.DataTable('#variationTable', {
        processing: true,
        ajax: '{{ route("admin.product-variations.data") }}',
        order: [],
        columns: [
            {
                data: 'image',
                orderable: false,
                render: function (data) {
                    return data
                        ? `<img src="${data}" class="h-12 w-12 rounded-lg object-cover">`
                        : '<span class="text-gray-400">No image</span>';
                }
            },
            { data: 'product', defaultContent: '-' },
            { data: 'sku' },
            { data: 'size', defaultContent: '-' },
            { data: 'color', defaultContent: '-' },
            {
                data: 'price',
                render: data => Number(data).toFixed(2)
            },
            {
                data: 'discount_price',
                render: data => data ? Number(data).toFixed(2) : '-'
            },
            { data: 'stock_quantity' },
            {
                data: 'is_active',
                render: data => data
                    ? '<span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Active</span>'
                    : '<span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Inactive</span>'
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: row => `
                    <div class="flex gap-2">
                        <button type="button"
                            class="editVariation rounded bg-blue-600 px-3 py-1 text-xs font-semibold text-white"
                            data-id="${row.id}">Edit</button>
                        <button type="button"
                            class="deleteVariation rounded bg-red-600 px-3 py-1 text-xs font-semibold text-white"
                            data-id="${row.id}">Delete</button>
                    </div>`
            }
        ]
    });

    const modal = $('#variationModal');

    function openModal() {
        modal.removeClass('hidden').addClass('flex');
    }

    function closeModal() {
        modal.addClass('hidden').removeClass('flex');
        $('#variationForm')[0].reset();
        $('#variationId').val('');
        $('#currentImage').addClass('hidden').attr('src', '');
        $('#is_active').prop('checked', true);
    }

    $('#addVariationBtn').on('click', function () {
        closeModal();
        $('#modalTitle').text('Add Variation');
        openModal();
    });

    $('#closeVariationModal, #cancelVariation').on('click', closeModal);

    // Save / Update
    $('#variationForm').on('submit', function (e) {
        e.preventDefault();

        const id = $('#variationId').val();
        const url = id
            ? `/admin/product-variations/${id}`
            : '{{ route("admin.product-variations.store") }}';

        const formData = new FormData(this);

        if (id) {
            formData.append('_method', 'PUT');
        }

        formData.set('is_active', $('#is_active').is(':checked') ? '1' : '0');

        $('#saveVariation').prop('disabled', true).text('Saving...');

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function (response) {
                toastr.success(response.message);
                closeModal();
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    Object.values(xhr.responseJSON.errors).forEach(errors => {
                        errors.forEach(error => toastr.error(error));
                    });
                } else {
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                }
            },
            complete: function () {
                $('#saveVariation').prop('disabled', false).text('Save Variation');
            }
        });
    });

    // Edit
    $('#variationTable').on('click', '.editVariation', function () {
        const id = $(this).data('id');

        $.get('{{ route("admin.product-variations.data") }}', function (response) {
            const row = response.data.find(item => Number(item.id) === Number(id));

            if (!row) {
                toastr.error('Variation not found.');
                return;
            }

            $('#variationForm')[0].reset();
            $('#variationId').val(row.id);
            $('#product_id').val(row.product_id);
            $('#sku').val(row.sku);
            $('#size').val(row.size);
            $('#color').val(row.color);
            $('#price').val(row.price);
            $('#discount_price').val(row.discount_price);
            $('#stock_quantity').val(row.stock_quantity);
            $('#is_active').prop('checked', Boolean(row.is_active));

            if (row.image) {
                $('#currentImage').attr('src', row.image).removeClass('hidden');
            } else {
                $('#currentImage').addClass('hidden');
            }

            $('#modalTitle').text('Edit Variation');
            openModal();
        });
    });

    // Delete
    $('#variationTable').on('click', '.deleteVariation', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Delete Variation?',
            text: 'This variation will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Yes, delete it'
        }).then(result => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: `/admin/product-variations/${id}`,
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (response) {
                    toastr.success(response.message);
                    table.ajax.reload(null, false);
                },
                error: function (xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Delete failed.');
                }
            });
        });
    });
})();
</script>
@endpush
