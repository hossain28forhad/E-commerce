@extends('layouts.admin')

@section('page_title', 'Products')
@section('content_width', 'max-w-7xl')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-red-600">Store Management</p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900">Products</h1>
            <p class="mt-1 text-sm text-gray-500">Manage your store products, prices and inventory.</p>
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

            {{-- Import / Export --}}
            <div class="mt-4 flex flex-wrap gap-3">

                <button type="button" id="exportAllProducts"
                    class="rounded-lg border border-green-600 bg-white px-4 py-2 text-sm font-semibold text-green-700 hover:bg-green-50">
                    ↓ Export All CSV
                </button>

                <button type="button" id="exportSelectedProducts"
                    disabled
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50">
                    ↓ Export Selected CSV
                </button>

                <input
                    type="file"
                    id="importProductsFile"
                    accept=".csv,.txt,text/csv"
                    class="hidden">

                <button type="button" id="importProductsButton"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                    ↑ Import CSV
                </button>
            </div>

            {{-- Import Progress --}}
            <div id="importProgress" class="mt-4 hidden">
                <div class="flex items-center justify-between text-sm">
                    <span class="font-semibold text-blue-700">Importing products...</span>
                    <span class="text-gray-500">Please wait</span>
                </div>
                <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-200">
                    <div class="h-full w-full animate-pulse rounded-full bg-blue-600"></div>
                </div>
            </div>

            {{-- Bulk Action Toolbar --}}
            <div class="mt-4 flex flex-col gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4 sm:flex-row sm:items-center">

                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-gray-700">Selected:</span>

                    <span id="selectedProductCount"
                        class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                        0
                    </span>
                </div>

                <select id="bulkAction"
                    class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                    <option value="">Choose Action</option>
                    <option value="activate">Activate Selected</option>
                    <option value="deactivate">Deactivate Selected</option>
                    <option value="delete">Delete Selected</option>
                </select>

                <button type="button" id="applyBulkAction"
                    disabled
                    class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50">
                    Apply Action
                </button>
            </div>
        </div>

        <div class="overflow-x-auto p-5">
            <table id="productsTable" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="selectAllProducts"
                                class="h-4 w-4 cursor-pointer accent-red-600"
                                aria-label="Select all products on current page">
                        </th>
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

        <form id="productForm" enctype="multipart/form-data" class="space-y-5 overflow-y-auto p-5">

            <input type="hidden" id="productId">

            {{-- Basic Information --}}
            <div>
                <h3 class="mb-4 font-bold text-gray-900">Basic Information</h3>

                <div class="grid gap-5 sm:grid-cols-2">

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Product Name *</label>
                        <input type="text" name="name" id="name" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2 focus:border-red-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">SKU *</label>
                        <input type="text" name="sku" id="sku" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Category *</label>
                        <select name="category_id" id="category_id" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Brand</label>
                        <select name="brand_id" id="brand_id"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                            <option value="">Select Brand (Optional)</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Short Description</label>
                        <textarea name="short_description" id="short_description" rows="2"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2"></textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Full Description</label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2"></textarea>
                    </div>
                </div>
            </div>

            {{-- Pricing & Stock --}}
            <div>
                <h3 class="mb-4 font-bold text-gray-900">Pricing & Inventory</h3>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Regular Price *</label>
                        <input type="number" name="price" id="price" min="0.01"
                            step="0.01" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Discount Price</label>
                        <input type="number" name="discount_price" id="discount_price"
                            min="0.01" step="0.01"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Stock Quantity *</label>
                        <input type="number" name="stock_quantity" id="stock_quantity"
                            min="0" step="1" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    </div>
                </div>
            </div>

            {{-- Main Product Image --}}
            <div class="border-t border-gray-200 pt-5">
                <label class="mb-2 block text-sm font-semibold text-gray-700">Main Product Image</label>

                <input type="file" name="image" id="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full rounded-xl border border-gray-300 p-3">

                <img id="imagePreview" src="" alt="Product Preview"
                    class="mt-3 hidden h-28 w-28 rounded-xl border border-gray-200 object-cover">
            </div>

            {{-- Product Gallery --}}
            <div class="border-t border-gray-200 pt-5">
                <h3 class="mb-2 font-bold text-gray-900">Product Gallery Images</h3>

                <p class="mb-3 text-xs text-gray-500">
                    Save the product first. Upload up to 10 images per upload, maximum 5MB each.
                </p>

                <input type="file" id="galleryImages"
                    multiple accept="image/jpeg,image/png,image/webp"
                    class="w-full rounded-xl border border-gray-300 p-3">

                <div id="galleryPreview" class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-5"></div>

                <button type="button" id="uploadGalleryBtn"
                    class="mt-3 hidden rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Upload Gallery Images
                </button>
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
window.addEventListener('jquery:ready', function() {

    const $ = window.jQuery;
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    let table = null;
    let isEdit = false;
    let draggedGalleryItem = null;
    let galleryReorderRequest = null;
    let importRequest = null;

    const selectedProductIds = new Set();

    const urls = {
        data: @json(route('admin.products.data')),
        store: @json(route('admin.products.store')),
        update: @json(route('admin.products.update', ['product' => '__ID__'])),
        destroy: @json(route('admin.products.destroy', ['product' => '__ID__'])),
        bulkAction: @json(route('admin.products.bulk-action')),
        export: @json(route('admin.products.export')),
        import: @json(route('admin.products.import')),

        galleryStore: @json(route('admin.products.images.store', ['product' => '__ID__'])),
        galleryDestroy: @json(route('admin.products.images.destroy', [
            'product' => '__PRODUCT__',
            'image' => '__IMAGE__'
        ])),
        galleryReorder: @json(route('admin.products.images.reorder', [
            'product' => '__ID__'
        ]))
    };

    function modal(show = true) {
        $('#productModal')
            .toggleClass('hidden', !show)
            .toggleClass('flex', show);
    }

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function updateSummary(products) {
        $('#totalProducts').text(products.length);
        $('#activeProducts').text(products.filter(p => p.is_active).length);
        $('#inactiveProducts').text(products.filter(p => !p.is_active).length);

        $('#lowStockProducts').text(
            products.filter(p => Number(p.stock_quantity) <= 5).length
        );
    }

    function updateBulkSelection() {
        $('#selectedProductCount').text(selectedProductIds.size);

        $('#applyBulkAction').prop(
            'disabled',
            selectedProductIds.size === 0
        );

        $('#exportSelectedProducts').prop(
            'disabled',
            selectedProductIds.size === 0
        );

        if (!table) return;

        const checkboxes = table.rows({
            page: 'current'
        }).nodes().to$().find('.product-checkbox');

        const checkedCount = checkboxes.filter(':checked').length;

        $('#selectAllProducts').prop(
            'checked',
            checkboxes.length > 0 && checkedCount === checkboxes.length
        );

        $('#selectAllProducts').prop(
            'indeterminate',
            checkedCount > 0 && checkedCount < checkboxes.length
        );
    }

    function refreshTable(callback = null) {
        if (table) {
            table.ajax.reload(callback, false);
        }
    }

    function getProduct(productId) {
        return table.rows().data().toArray().find(
            item => Number(item.id) === Number(productId)
        );
    }

    // --------------------------------------------------
    // Gallery Rendering
    // --------------------------------------------------

    function renderGalleryImages(images, productId) {
        const container = $('#galleryPreview');
        container.empty();

        if (!images || images.length === 0) {
            container.html(
                '<p class="col-span-full text-sm text-gray-400">No gallery images uploaded yet.</p>'
            );
            return;
        }

        images.forEach(image => {
            container.append(`
                <div class="gallery-sort-item relative cursor-grab overflow-hidden rounded-lg border border-gray-200 bg-white"
                    draggable="true"
                    data-image-id="${Number(image.id)}">

                    <img src="${escapeHtml(image.image)}"
                        class="pointer-events-none h-24 w-full object-cover"
                        alt="Gallery image">

                    <div class="flex items-center justify-between gap-1 px-2 py-1">
                        <span class="text-xs text-gray-500">↕ Drag</span>

                        <button type="button"
                            class="deleteGalleryImage rounded bg-red-600 px-2 py-1 text-xs font-semibold text-white hover:bg-red-700"
                            data-image-id="${Number(image.id)}"
                            data-product-id="${Number(productId)}">
                            Delete
                        </button>
                    </div>
                </div>
            `);
        });
    }

    function loadGalleryImages(productId) {
        const product = getProduct(productId);
        renderGalleryImages(product?.gallery_images || [], productId);
    }

    // --------------------------------------------------
    // DataTable
    // --------------------------------------------------

    table = new window.DataTable('#productsTable', {
        processing: true,

        ajax: {
            url: urls.data,

            dataSrc: function(json) {
                const products = json.data || [];

                updateSummary(products);

                const existingIds = new Set(
                    products.map(product => Number(product.id))
                );

                selectedProductIds.forEach(id => {
                    if (!existingIds.has(id)) {
                        selectedProductIds.delete(id);
                    }
                });

                return products;
            }
        },

        order: [],

        columns: [
            {
                data: 'id',
                orderable: false,
                searchable: false,

                render: function(id) {
                    return `
                        <input type="checkbox"
                            class="product-checkbox h-4 w-4 cursor-pointer accent-red-600"
                            value="${Number(id)}"
                            aria-label="Select product">
                    `;
                }
            },
            {
                data: 'image',
                orderable: false,

                render: function(value) {
                    return value
                        ? `<img src="${escapeHtml(value)}" class="h-12 w-12 rounded-lg object-cover" alt="Product">`
                        : '<div class="flex h-12 w-12 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-400">No image</div>';
                }
            },
            {
                data: 'name',

                render: function(value, type, row) {
                    return `
                        <div class="font-semibold text-gray-900">${escapeHtml(value)}</div>
                        <div class="text-xs text-gray-500">${escapeHtml(row.slug)}</div>
                    `;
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

                render: function(value) {
                    return value
                        ? `<span class="rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700">${escapeHtml(value)}</span>`
                        : '<span class="text-gray-400">—</span>';
                }
            },
            {
                data: 'price',

                render: function(value, type, row) {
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

                render: function(value) {
                    const color = Number(value) <= 5
                        ? 'text-red-600'
                        : 'text-gray-700';

                    return `<span class="font-semibold ${color}">${value}</span>`;
                }
            },
            {
                data: 'is_active',

                render: function(value) {
                    return value
                        ? '<span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Active</span>'
                        : '<span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Inactive</span>';
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,

                render: function() {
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
                        </div>
                    `;
                }
            }
        ]
    });

    // Restore selection after redraw
    table.on('draw', function() {
        table.rows({
            page: 'current'
        }).nodes().to$()
        .find('.product-checkbox')
        .each(function() {
            $(this).prop(
                'checked',
                selectedProductIds.has(Number($(this).val()))
            );
        });

        updateBulkSelection();
    });

    // Individual Selection
    $('#productsTable').on('change', '.product-checkbox', function() {
        const id = Number($(this).val());

        if (this.checked) {
            selectedProductIds.add(id);
        } else {
            selectedProductIds.delete(id);
        }

        updateBulkSelection();
    });

    // Select Current Page
    $('#selectAllProducts').on('change', function() {
        const checked = this.checked;

        table.rows({
            page: 'current'
        }).nodes().to$()
        .find('.product-checkbox')
        .each(function() {
            const id = Number($(this).val());

            $(this).prop('checked', checked);

            if (checked) {
                selectedProductIds.add(id);
            } else {
                selectedProductIds.delete(id);
            }
        });

        updateBulkSelection();
    });

    // --------------------------------------------------
    // Bulk Actions
    // --------------------------------------------------

    $('#applyBulkAction').on('click', function() {
        const action = $('#bulkAction').val();
        const ids = Array.from(selectedProductIds);

        if (!ids.length) {
            toastr.warning('Please select at least one product.');
            return;
        }

        if (!action) {
            toastr.warning('Please choose a bulk action.');
            return;
        }

        const labels = {
            activate: 'activate',
            deactivate: 'deactivate',
            delete: 'permanently delete'
        };

        Swal.fire({
            title: 'Confirm Bulk Action',
            text: `Are you sure you want to ${labels[action]} ${ids.length} selected product(s)?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: action === 'delete' ? '#dc2626' : '#2563eb',
            confirmButtonText: 'Yes, Continue'

        }).then(result => {
            if (!result.isConfirmed) return;

            const button = $('#applyBulkAction');

            button.prop('disabled', true).text('Processing...');

            $.ajax({
                url: urls.bulkAction,
                method: 'POST',

                data: {
                    ids: ids,
                    action: action
                },

                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },

                success: function(response) {
                    toastr.success(response.message);

                    selectedProductIds.clear();
                    $('#bulkAction').val('');
                    $('#selectAllProducts').prop({
                        checked: false,
                        indeterminate: false
                    });

                    refreshTable();
                    updateBulkSelection();
                },

                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors || {};

                    if (Object.keys(errors).length) {
                        Object.values(errors).flat().forEach(message => {
                            toastr.error(message);
                        });
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'Bulk action failed.');
                    }
                },

                complete: function() {
                    button.text('Apply Action');
                    updateBulkSelection();
                }
            });
        });
    });

    // --------------------------------------------------
    // CSV Export
    // --------------------------------------------------

    $('#exportAllProducts').on('click', function() {
        exportProducts('all');
    });

    $('#exportSelectedProducts').on('click', function() {
        exportProducts('selected');
    });

    function exportProducts(mode) {
        const ids = Array.from(selectedProductIds);

        if (mode === 'selected' && ids.length === 0) {
            toastr.warning('Please select at least one product.');
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = urls.export;
        form.style.display = 'none';

        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = csrfToken;
        form.appendChild(tokenInput);

        const modeInput = document.createElement('input');
        modeInput.type = 'hidden';
        modeInput.name = 'mode';
        modeInput.value = mode;
        form.appendChild(modeInput);

        if (mode === 'selected') {
            ids.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                form.appendChild(input);
            });
        }

        document.body.appendChild(form);
        form.submit();

        setTimeout(() => form.remove(), 1000);
    }

    // --------------------------------------------------
    // CSV Import
    // --------------------------------------------------

    $('#importProductsButton').on('click', function() {
        if (importRequest) return;

        $('#importProductsFile').trigger('click');
    });

    $('#importProductsFile').on('change', function() {
        const file = this.files[0];

        if (!file) return;

        const extension = file.name.split('.').pop().toLowerCase();

        if (!['csv', 'txt'].includes(extension)) {
            toastr.error('Please select a CSV or TXT file.');
            $(this).val('');
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            toastr.error('Maximum CSV file size is 10MB.');
            $(this).val('');
            return;
        }

        Swal.fire({
            title: 'Import Products?',
            html: `
                <p class="text-sm text-gray-600">
                    File: <strong>${escapeHtml(file.name)}</strong>
                </p>
                <p class="mt-2 text-sm text-gray-500">
                    Products with duplicate SKU or invalid data will be skipped.
                </p>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Import',
            confirmButtonColor: '#2563eb',
            cancelButtonText: 'Cancel'

        }).then(result => {
            if (!result.isConfirmed) {
                $('#importProductsFile').val('');
                return;
            }

            uploadProductCsv(file);
        });
    });

    function uploadProductCsv(file) {
        const formData = new FormData();
        formData.append('file', file);

        const button = $('#importProductsButton');

        button.prop('disabled', true).text('Importing...');
        $('#importProgress').removeClass('hidden');

        importRequest = $.ajax({
            url: urls.import,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,

            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },

            success: function(response) {
                const imported = Number(response.imported || 0);
                const failed = Number(response.failed || 0);
                const errors = response.errors || [];

                let report = `
                    <div class="space-y-3 text-left">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-green-50 p-4 text-center">
                                <p class="text-sm text-green-700">Imported</p>
                                <p class="text-2xl font-bold text-green-700">${imported}</p>
                            </div>

                            <div class="rounded-xl bg-red-50 p-4 text-center">
                                <p class="text-sm text-red-700">Failed</p>
                                <p class="text-2xl font-bold text-red-700">${failed}</p>
                            </div>
                        </div>
                `;

                if (errors.length) {
                    report += `
                        <div class="max-h-64 overflow-y-auto rounded-xl border border-gray-200 p-3">
                            <h4 class="mb-3 font-bold text-gray-900">Failed Rows</h4>
                    `;

                    errors.forEach(item => {
                        report += `
                            <div class="mb-3 border-b border-gray-100 pb-3">
                                <p class="text-sm font-bold text-red-700">
                                    Row ${Number(item.row)} — SKU: ${escapeHtml(item.sku || 'N/A')}
                                </p>
                                <ul class="mt-1 list-inside list-disc text-xs text-gray-600">
                                    ${(item.errors || []).map(error =>
                                        `<li>${escapeHtml(error)}</li>`
                                    ).join('')}
                                </ul>
                            </div>
                        `;
                    });

                    report += '</div>';
                }

                report += '</div>';

                Swal.fire({
                    icon: failed > 0 ? 'warning' : 'success',
                    title: 'Import Completed',
                    html: report,
                    width: 650,
                    confirmButtonText: 'Done'

                }).then(() => {
                    selectedProductIds.clear();

                    $('#selectAllProducts').prop({
                        checked: false,
                        indeterminate: false
                    });

                    updateBulkSelection();
                    refreshTable();
                });
            },

            error: function(xhr) {
                const errors = xhr.responseJSON?.errors || {};
                const messages = Object.values(errors).flat();

                let errorMessage = xhr.responseJSON?.message
                    || 'Something went wrong while importing products.';

                if (messages.length) {
                    errorMessage += '\n\n' + messages.join('\n');
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Import Failed',
                    text: errorMessage
                });
            },

            complete: function() {
                importRequest = null;

                button.prop('disabled', false).text('↑ Import CSV');

                $('#importProgress').addClass('hidden');
                $('#importProductsFile').val('');
            }
        });
    }

    // --------------------------------------------------
    // Product Form
    // --------------------------------------------------

    function resetForm() {
        $('#productForm')[0].reset();

        $('#productId').val('');

        $('#imagePreview')
            .attr('src', '')
            .addClass('hidden');

        $('#galleryImages').val('');
        $('#galleryPreview').empty();
        $('#uploadGalleryBtn').addClass('hidden');

        $('#is_active').prop('checked', true);
        $('#is_featured').prop('checked', false);
        $('#brand_id').val('');
    }

    $('#addProductBtn').on('click', function() {
        isEdit = false;
        resetForm();

        $('#modalTitle').text('Add Product');
        $('#saveProductBtn').text('Save Product');

        modal();
    });

    $('#closeProductModal, #cancelProductModal').on('click', function() {
        modal(false);
    });

    // Main Image Preview
    $('#image').on('change', function() {
        const file = this.files[0];

        if (file) {
            $('#imagePreview')
                .attr('src', URL.createObjectURL(file))
                .removeClass('hidden');
        }
    });

    // --------------------------------------------------
    // Gallery Upload
    // --------------------------------------------------

    $('#galleryImages').on('change', function() {
        const files = Array.from(this.files);

        $('#galleryPreview').empty();

        if (!files.length) {
            $('#uploadGalleryBtn').addClass('hidden');
            return;
        }

        if (files.length > 10) {
            toastr.error('Maximum 10 images allowed per upload.');
            this.value = '';
            $('#uploadGalleryBtn').addClass('hidden');
            return;
        }

        let invalid = false;

        files.forEach(file => {
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                toastr.error(`${file.name}: Invalid image format.`);
                invalid = true;
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                toastr.error(`${file.name}: Maximum file size is 5MB.`);
                invalid = true;
                return;
            }

            const imageUrl = URL.createObjectURL(file);

            $('#galleryPreview').append(`
                <div class="overflow-hidden rounded-lg border">
                    <img src="${imageUrl}" class="h-24 w-full object-cover" alt="Preview">
                </div>
            `);
        });

        if (invalid) {
            this.value = '';
            $('#galleryPreview').empty();
            $('#uploadGalleryBtn').addClass('hidden');
            return;
        }

        $('#uploadGalleryBtn').removeClass('hidden');
    });

    $('#uploadGalleryBtn').on('click', function() {
        const productId = $('#productId').val();
        const files = $('#galleryImages')[0].files;

        if (!productId) {
            toastr.warning('Save the product first.');
            return;
        }

        if (!files.length) {
            toastr.warning('Select gallery images first.');
            return;
        }

        const formData = new FormData();

        Array.from(files).forEach(file => {
            formData.append('images[]', file);
        });

        const button = $(this);

        button.prop('disabled', true).text('Uploading...');

        $.ajax({
            url: urls.galleryStore.replace('__ID__', productId),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,

            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },

            success: function(response) {
                toastr.success(response.message || 'Gallery images uploaded successfully.');

                $('#galleryImages').val('');
                $('#uploadGalleryBtn').addClass('hidden');

                refreshTable(function() {
                    loadGalleryImages(productId);
                });
            },

            error: function(xhr) {
                const errors = xhr.responseJSON?.errors || {};

                if (Object.keys(errors).length) {
                    Object.values(errors).flat().forEach(message => toastr.error(message));
                } else {
                    toastr.error(xhr.responseJSON?.message || 'Gallery upload failed.');
                }
            },

            complete: function() {
                button.prop('disabled', false).text('Upload Gallery Images');
            }
        });
    });

    // --------------------------------------------------
    // Gallery Drag & Drop
    // --------------------------------------------------

    $('#galleryPreview').on('dragstart', '.gallery-sort-item', function(e) {
        draggedGalleryItem = this;

        $(this).addClass('opacity-40');

        e.originalEvent.dataTransfer.effectAllowed = 'move';

        e.originalEvent.dataTransfer.setData(
            'text/plain',
            $(this).data('image-id').toString()
        );
    });

    $('#galleryPreview').on('dragover', '.gallery-sort-item', function(e) {
        e.preventDefault();

        if (!draggedGalleryItem || draggedGalleryItem === this) {
            return;
        }

        const rect = this.getBoundingClientRect();
        const mouseX = e.originalEvent.clientX;
        const mouseY = e.originalEvent.clientY;

        const afterElement =
            mouseY > rect.top + rect.height / 2 ||
            mouseX > rect.left + rect.width / 2;

        if (afterElement) {
            $(this).after(draggedGalleryItem);
        } else {
            $(this).before(draggedGalleryItem);
        }
    });

    $('#galleryPreview').on('drop', '.gallery-sort-item', function(e) {
        e.preventDefault();
    });

    $('#galleryPreview').on('dragend', '.gallery-sort-item', function() {
        $(this).removeClass('opacity-40');
        draggedGalleryItem = null;

        saveGalleryOrder();
    });

    function saveGalleryOrder() {
        const productId = $('#productId').val();

        if (!productId) return;

        const imageIds = $('#galleryPreview .gallery-sort-item')
            .map(function() {
                return Number($(this).data('image-id'));
            })
            .get();

        if (!imageIds.length) return;

        if (galleryReorderRequest) {
            galleryReorderRequest.abort();
        }

        galleryReorderRequest = $.ajax({
            url: urls.galleryReorder.replace('__ID__', productId),
            method: 'PUT',

            data: {
                images: imageIds
            },

            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },

            success: function(response) {
                toastr.success(
                    response.message || 'Gallery image order updated successfully.'
                );

                refreshTable();
            },

            error: function(xhr, status) {
                if (status === 'abort') return;

                toastr.error(
                    xhr.responseJSON?.message || 'Failed to update image order.'
                );

                refreshTable(function() {
                    loadGalleryImages(productId);
                });
            },

            complete: function() {
                galleryReorderRequest = null;
            }
        });
    }

    // Delete Gallery Image
    $('#galleryPreview').on('click', '.deleteGalleryImage', function() {
        const productId = $(this).data('product-id');
        const imageId = $(this).data('image-id');

        Swal.fire({
            title: 'Delete Image?',
            text: 'This gallery image will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Yes, Delete'

        }).then(result => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: urls.galleryDestroy
                    .replace('__PRODUCT__', productId)
                    .replace('__IMAGE__', imageId),

                method: 'POST',

                data: {
                    _method: 'DELETE'
                },

                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },

                success: function(response) {
                    toastr.success(response.message || 'Gallery image deleted successfully.');

                    refreshTable(function() {
                        loadGalleryImages(productId);
                    });
                },

                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Image deletion failed.');
                }
            });
        });
    });

    // --------------------------------------------------
    // Edit Product
    // --------------------------------------------------

    $('#productsTable').on('click', '.editProduct', function() {
        const row = table.row($(this).closest('tr')).data();

        if (!row) return;

        isEdit = true;
        resetForm();

        $('#productId').val(row.id);
        $('#name').val(row.name);
        $('#sku').val(row.sku);
        $('#category_id').val(row.category_id);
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

        renderGalleryImages(row.gallery_images || [], row.id);

        $('#modalTitle').text('Edit Product');
        $('#saveProductBtn').text('Update Product');

        modal();
    });

    // --------------------------------------------------
    // Create / Update Product
    // --------------------------------------------------

    $('#productForm').on('submit', function(e) {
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

            success: function(response) {
                toastr.success(response.message || 'Product saved successfully.');

                modal(false);
                resetForm();
                refreshTable();
            },

            error: function(xhr) {
                const errors = xhr.responseJSON?.errors || {};

                if (Object.keys(errors).length) {
                    Object.values(errors).flat().forEach(message => toastr.error(message));
                } else {
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                }
            },

            complete: function() {
                $('#saveProductBtn')
                    .prop('disabled', false)
                    .text(isEdit ? 'Update Product' : 'Save Product');
            }
        });
    });

    // --------------------------------------------------
    // Delete Single Product
    // --------------------------------------------------

    $('#productsTable').on('click', '.deleteProduct', function() {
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

                success: function(response) {
                    selectedProductIds.delete(Number(row.id));

                    updateBulkSelection();

                    toastr.success(response.message || 'Product deleted successfully.');

                    refreshTable();
                },

                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Delete failed.');
                }
            });
        });
    });

    updateBulkSelection();

});
</script>
@endpush
