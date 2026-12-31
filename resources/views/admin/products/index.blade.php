@extends('layouts.admin')

@section('page_title', 'Products')
@section('content_width', 'max-w-7xl')

@section('content')

<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-red-600">
                Store Management
            </p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900">
                Products
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage your store products, prices and inventory.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('admin.dashboard') }}"
                class="rounded-xl border border-gray-300 bg-white px-5 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
                ← Back to Dashboard
            </a>

            <button id="addProductBtn"
                class="rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700">
                + Add Product
            </button>
        </div>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ([
            ['Total Products', 'totalProducts', 'text-gray-900'],
            ['Active', 'activeProducts', 'text-green-600'],
            ['Inactive', 'inactiveProducts', 'text-red-600'],
            ['Low Stock', 'lowStockProducts', 'text-orange-600'],
        ] as [$label, $id, $color])
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p id="{{ $id }}" class="mt-2 text-3xl font-bold {{ $color }}">0</p>
            </div>
        @endforeach
    </div>

    {{-- Product Table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-6 py-5">
            <h2 class="text-lg font-bold text-gray-900">All Products</h2>
            <p class="mt-1 text-sm text-gray-500">Your product inventory.</p>
        </div>

        <div class="overflow-x-auto p-5">
            <table id="productsTable" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>

{{-- Product Modal --}}
<div id="productModal"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/60 p-4">

    <div class="my-3 flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">

        {{-- Modal Header --}}
        <div class="flex shrink-0 items-center justify-between border-b border-gray-200 px-5 py-3">
            <div>
                <h2 id="modalTitle" class="text-xl font-bold text-gray-900">Add Product</h2>
                <p class="mt-1 text-sm text-gray-500">Enter product information.</p>
            </div>

            <button type="button" id="closeProductModal"
                class="rounded-lg px-3 py-2 text-xl text-gray-500 hover:bg-gray-100">
                &times;
            </button>
        </div>

        <form id="productForm" enctype="multipart/form-data" class="space-y-4 overflow-y-auto p-5">

            <input type="hidden" id="productId">

            {{-- Basic Information --}}
            <div>
                <h3 class="mb-4 font-bold text-gray-900">Basic Information</h3>

                <div class="grid gap-5 sm:grid-cols-2">

                    {{-- Product Name --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Product Name *
                        </label>
                        <input type="text" name="name" id="name" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2 focus:border-red-500 focus:outline-none">
                    </div>

                    {{-- SKU --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            SKU *
                        </label>
                        <input type="text" name="sku" id="sku" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2 focus:border-red-500 focus:outline-none">
                    </div>

                    {{-- Category --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Category *
                        </label>
                        <select name="category_id" id="category_id" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Brand --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Brand
                        </label>
                        <select name="brand_id" id="brand_id"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                            <option value="">Select Brand (Optional)</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">
                            Select a brand or leave it empty.
                        </p>
                    </div>

                    {{-- Short Description --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Short Description
                        </label>
                        <textarea name="short_description" id="short_description" rows="2"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2"></textarea>
                    </div>

                    {{-- Full Description --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Full Description
                        </label>
                        <textarea name="description" id="description" rows="2"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2"></textarea>
                    </div>

                </div>
            </div>

            {{-- Pricing & Stock --}}
            <div>
                <h3 class="mb-4 font-bold text-gray-900">Pricing & Inventory</h3>

                <div class="grid gap-5 sm:grid-cols-3">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Regular Price *
                        </label>
                        <input type="number" name="price" id="price" min="0.01"
                            step="0.01" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Discount Price
                        </label>
                        <input type="number" name="discount_price" id="discount_price"
                            min="0.01" step="0.01"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Stock Quantity *
                        </label>
                        <input type="number" name="stock_quantity" id="stock_quantity"
                            min="0" step="1" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    </div>

                </div>
            </div>

            {{-- Image --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Product Image
                </label>

                <input type="file" name="image" id="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full rounded-xl border border-gray-300 p-3">

                <img id="imagePreview" src="" alt="Product Preview"
                    class="mt-3 hidden h-28 w-28 rounded-xl border border-gray-200 object-cover">
            </div>

            {{-- Options --}}
            <div class="flex flex-wrap gap-6">
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked
                        class="h-4 w-4 accent-red-600">
                    Active
                </label>

                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1"
                        class="h-4 w-4 accent-red-600">
                    Featured Product
                </label>
            </div>

            {{-- Footer --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-200 pt-5 sm:flex-row">
                <button type="button" id="cancelProductModal"
                    class="rounded-xl border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-700">
                    Cancel
                </button>

                <button type="submit" id="saveProductBtn"
                    class="rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white hover:bg-red-700">
                    Save Product
                </button>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
window.addEventListener('jquery:ready', function () {

    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    let table = null;
    let isEdit = false;

    const urls = {
        data: @json(route('admin.products.data')),
        store: @json(route('admin.products.store')),
        update: @json(route('admin.products.update', ['product' => '__ID__'])),
        destroy: @json(route('admin.products.destroy', ['product' => '__ID__']))
    };

    function modal(show = true) {
        $('#productModal')
            .toggleClass('hidden', !show)
            .toggleClass('flex', show);
    }

    function updateSummary(products) {
        $('#totalProducts').text(products.length);
        $('#activeProducts').text(products.filter(p => p.is_active).length);
        $('#inactiveProducts').text(products.filter(p => !p.is_active).length);

        $('#lowStockProducts').text(
            products.filter(p => Number(p.stock_quantity) <= 5).length
        );
    }

    function refreshTable() {
        if (table) {
            table.ajax.reload(null, false);
        }
    }

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    // DataTable
    table = new window.DataTable('#productsTable', {
        processing: true,

        ajax: {
            url: urls.data,
            dataSrc: function (json) {
                updateSummary(json.data || []);
                return json.data || [];
            }
        },

        order: [],

        columns: [
            {
                data: 'image',
                orderable: false,
                render: function (value) {
                    return value
                        ? `<img src="${escapeHtml(value)}" class="h-12 w-12 rounded-lg object-cover" alt="Product">`
                        : '<div class="flex h-12 w-12 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-400">No image</div>';
                }
            },
            {
                data: 'name',
                render: function (value, type, row) {
                    return `<div class="font-semibold text-gray-900">${escapeHtml(value)}</div>
                        <div class="text-xs text-gray-500">${escapeHtml(row.slug)}</div>`;
                }
            },
            {
                data: 'sku'
            },
            {
                data: 'category',
                defaultContent: '-'
            },
            {
                data: 'brand',
                defaultContent: '-',
                render: function (value) {
                    return value
                        ? `<span class="rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700">${escapeHtml(value)}</span>`
                        : '<span class="text-gray-400">—</span>';
                }
            },
            {
                data: 'price',
                render: function (value, type, row) {
                    let price = `৳${Number(value).toFixed(2)}`;

                    if (
                        row.discount_price !== null &&
                        Number(row.discount_price) < Number(value)
                    ) {
                        price += `<div class="text-xs font-semibold text-red-600">৳${Number(row.discount_price).toFixed(2)}</div>`;
                    }

                    return price;
                }
            },
            {
                data: 'stock_quantity',
                render: function (value) {
                    const color = Number(value) <= 5
                        ? 'text-red-600'
                        : 'text-gray-700';

                    return `<span class="font-semibold ${color}">${value}</span>`;
                }
            },
            {
                data: 'is_active',
                render: function (value) {
                    return value
                        ? '<span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Active</span>'
                        : '<span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Inactive</span>';
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function () {
                    return `
                        <div class="flex gap-2">
                            <button type="button"
                                class="editProduct rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                                Edit
                            </button>

                            <button type="button"
                                class="deleteProduct rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">
                                Delete
                            </button>
                        </div>`;
                }
            }
        ]
    });

    // Reset Form
    function resetForm() {
        $('#productForm')[0].reset();

        $('#productId').val('');

        $('#imagePreview')
            .attr('src', '')
            .addClass('hidden');

        $('#is_active').prop('checked', true);

        $('#brand_id').val('');
    }

    // Open Create Modal
    $('#addProductBtn').on('click', function () {
        isEdit = false;

        resetForm();

        $('#modalTitle').text('Add Product');
        $('#saveProductBtn').text('Save Product');

        modal();
    });

    // Close Modal
    $('#closeProductModal, #cancelProductModal').on('click', function () {
        modal(false);
    });

    // Image Preview
    $('#image').on('change', function () {
        const file = this.files[0];

        if (file) {
            $('#imagePreview')
                .attr('src', URL.createObjectURL(file))
                .removeClass('hidden');
        }
    });

    // Edit Product
    $('#productsTable').on('click', '.editProduct', function () {
        const row = table.row($(this).closest('tr')).data();

        if (!row) return;

        isEdit = true;

        resetForm();

        $('#productId').val(row.id);
        $('#name').val(row.name);
        $('#sku').val(row.sku);
        $('#category_id').val(row.category_id);

        // Select existing brand
        $('#brand_id').val(row.brand_id || '');

        $('#short_description').val(row.short_description);
        $('#description').val(row.description);

        $('#price').val(row.price);
        $('#discount_price').val(row.discount_price);
        $('#stock_quantity').val(row.stock_quantity);

        $('#is_active').prop('checked', row.is_active);
        $('#is_featured').prop('checked', row.is_featured);

        if (row.image) {
            $('#imagePreview')
                .attr('src', row.image)
                .removeClass('hidden');
        }

        $('#modalTitle').text('Edit Product');
        $('#saveProductBtn').text('Update Product');

        modal();
    });

    // Create / Update Product
    $('#productForm').on('submit', function (e) {
        e.preventDefault();

        const id = $('#productId').val();

        const url = isEdit
            ? urls.update.replace('__ID__', id)
            : urls.store;

        const formData = new FormData(this);

        if (isEdit) {
            formData.append('_method', 'PUT');
        }

        $('#saveProductBtn')
            .prop('disabled', true)
            .text('Saving...');

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,

            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },

            success: function (response) {
                toastr.success(response.message);

                modal(false);
                resetForm();
                refreshTable();
            },

            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors || {};

                    Object.values(errors).flat().forEach(message => {
                        toastr.error(message);
                    });
                } else {
                    toastr.error(
                        xhr.responseJSON?.message || 'Something went wrong.'
                    );
                }
            },

            complete: function () {
                $('#saveProductBtn')
                    .prop('disabled', false)
                    .text(isEdit ? 'Update Product' : 'Save Product');
            }
        });
    });

    // Delete Product
    $('#productsTable').on('click', '.deleteProduct', function () {
        const row = table.row($(this).closest('tr')).data();

        if (!row) return;

        Swal.fire({
            title: 'Delete Product?',
            text: `Are you sure you want to delete ${row.name}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Yes, Delete'

        }).then(result => {

            if (!result.isConfirmed) return;

            $.ajax({
                url: urls.destroy.replace('__ID__', row.id),
                method: 'DELETE',

                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },

                success: function (response) {
                    toastr.success(response.message);
                    refreshTable();
                },

                error: function (xhr) {
                    toastr.error(
                        xhr.responseJSON?.message || 'Delete failed.'
                    );
                }
            });
        });
    });

});
</script>
@endpush
