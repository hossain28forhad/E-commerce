@extends('layouts.admin')

@section('page_title', 'Category Management')
@section('content_width', 'max-w-7xl')

@section('content')
<div class="min-h-screen w-full bg-gray-50 px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page Header --}}
    <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-gray-500">
                <span>Dashboard</span>
                <span>/</span>
                <span class="font-medium text-red-600">Categories</span>
            </div>

            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                Category Management
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Organize and manage your product categories.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm font-semibold text-gray-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600">

            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 19l-7-7 7-7M8 12h13" />
            </svg>

            Back to Dashboard
        </a>

        <button
            type="button"
            id="addCategoryBtn"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-red-100">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4v16m8-8H4" />
            </svg>
            Add Category
        </button>
    </div>

    {{-- Summary Cards --}}
    <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Categories</p>
                    <h3 id="totalCategories" class="mt-2 text-3xl font-bold text-gray-900">0</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-800">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 6h7v7H4zM15 6h5v5h-5zM15 15h5v5h-5zM4 17h7v3H4z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Active Categories</p>
                    <h3 id="activeCategories" class="mt-2 text-3xl font-bold text-green-600">0</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Inactive Categories</p>
                    <h3 id="inactiveCategories" class="mt-2 text-3xl font-bold text-red-600">0</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- Category Table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-900">All Categories</h2>
                <p class="mt-1 text-sm text-gray-500">View and manage your categories here.</p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                Category List
            </span>
        </div>

        <div class="overflow-x-auto p-4 sm:p-6">
            <table id="categoriesTable" class="w-full text-left text-sm">
                <thead>
                    <tr>
                        <th class="px-4 py-4">ID</th>
                        <th class="px-4 py-4">Category Name</th>
                        <th class="px-4 py-4">Slug</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4">Created At</th>
                        <th class="px-4 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

{{-- Category Modal --}}
<div
    id="categoryModal"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-gray-950/60 p-4 backdrop-blur-sm">
    <div class="my-auto w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl">

        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5">
            <div>
                <h2 id="modalTitle" class="text-xl font-bold text-gray-900">Add Category</h2>
                <p class="mt-1 text-sm text-gray-500">Enter the category information below.</p>
            </div>

            <button
                type="button"
                id="closeModalBtn"
                class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-800"
                aria-label="Close modal">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="categoryForm" class="p-6">
            @csrf
            <input type="hidden" id="categoryId">

            <div class="mb-5">
                <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                    Category Name <span class="text-red-600">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    required
                    maxlength="150"
                    placeholder="e.g. Electronics"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-red-500 focus:ring-4 focus:ring-red-50">
                <p class="field-error mt-1.5 text-xs text-red-600" id="nameError"></p>
            </div>

            <div class="mb-5">
                <label for="slug" class="mb-2 block text-sm font-semibold text-gray-700">
                    Slug <span class="font-normal text-gray-400">(Optional)</span>
                </label>

                <input
                    type="text"
                    id="slug"
                    name="slug"
                    maxlength="180"
                    placeholder="e.g. electronics"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-red-500 focus:ring-4 focus:ring-red-50">
                <p class="field-error mt-1.5 text-xs text-red-600" id="slugError"></p>
            </div>

            <div class="mb-5">
                <label for="description" class="mb-2 block text-sm font-semibold text-gray-700">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="5000"
                    placeholder="Write a short description..."
                    class="w-full resize-y rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-red-500 focus:ring-4 focus:ring-red-50"></textarea>
                <p class="field-error mt-1.5 text-xs text-red-600" id="descriptionError"></p>
            </div>

            <div class="mb-7 rounded-xl bg-gray-50 p-4">
                <label class="flex cursor-pointer items-center justify-between gap-4">
                    <div>
                        <span class="block text-sm font-semibold text-gray-800">Active Category</span>
                        <span class="mt-1 block text-xs text-gray-500">
                            Enable this category to make it available.
                        </span>
                    </div>

                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        checked
                        class="h-5 w-5 rounded border-gray-300 text-red-600 accent-red-600 focus:ring-red-500">
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    id="cancelModalBtn"
                    class="rounded-xl border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Cancel
                </button>

                <button
                    type="submit"
                    id="saveCategoryBtn"
                    class="rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-100 disabled:cursor-not-allowed disabled:opacity-60">
                    Save Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<style>
    #categoriesTable thead th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    #categoriesTable tbody td {
        padding: 16px;
        border-bottom: 1px solid #f3f4f6;
        color: #4b5563;
        vertical-align: middle;
    }

    #categoriesTable tbody tr:hover {
        background: #fafafa;
    }

    .dataTables_wrapper .dt-layout-row {
        margin: 16px 0;
        align-items: center;
    }

    .dataTables_wrapper .dt-input {
        border: 1px solid #d1d5db !important;
        border-radius: 9px !important;
        padding: 8px 12px !important;
        outline: none;
    }

    .dataTables_wrapper .dt-input:focus {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px #fee2e2;
    }

    .dataTables_wrapper .dt-paging-button {
        border-radius: 8px !important;
    }

    .dataTables_wrapper .dt-paging-button.current {
        background: #dc2626 !important;
        color: white !important;
        border-color: #dc2626 !important;
    }
</style>

<script>
    window.addEventListener('jquery:ready', function() {
        const dataUrl = @json(route('admin.categories.data'));
        const storeUrl = @json(route('admin.categories.store'));
        const updateUrl = @json(url('admin/categories'));
        const csrfToken = $('#categoryForm input[name="_token"]').val();

        const modal = $('#categoryModal');

        function escapeHtml(value) {
            return $('<div>').text(value ?? '').html();
        }

        function updateSummary(categories) {
            const total = categories.length;
            const active = categories.filter(item => item.is_active).length;

            $('#totalCategories').text(total);
            $('#activeCategories').text(active);
            $('#inactiveCategories').text(total - active);
        }

        const table = new window.DataTable('#categoriesTable', {
            processing: true,
            ajax: {
                url: dataUrl,
                dataSrc: function(json) {
                    const categories = json.data || [];
                    updateSummary(categories);
                    return categories;
                },
                error: function() {
                    toastr.error('Unable to load categories.');
                }
            },
            order: [
                [0, 'desc']
            ],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            autoWidth: false,
            language: {
                search: '',
                searchPlaceholder: 'Search categories...',
                lengthMenu: 'Show _MENU_ entries',
                emptyTable: 'No categories found. Add your first category.',
                zeroRecords: 'No matching categories found.',
                processing: 'Loading categories...'
            },
            columns: [{
                    data: 'id',
                    width: '65px',
                    render: data => `<span class="font-semibold text-gray-500">#${data}</span>`
                },
                {
                    data: 'name',
                    render: data => `<span class="font-semibold text-gray-900">${escapeHtml(data)}</span>`
                },
                {
                    data: 'slug',
                    render: data => `<span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs text-gray-600">${escapeHtml(data)}</span>`
                },
                {
                    data: 'status',
                    render: function(data, type, row) {
                        const active = Boolean(row.is_active);

                        return active ?
                            '<span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700"><span class="h-1.5 w-1.5 rounded-full bg-green-500"></span> Active</span>' :
                            '<span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600"><span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span> Inactive</span>';
                    }
                },
                {
                    data: 'created_at',
                    render: data => `<span class="whitespace-nowrap text-gray-500">${escapeHtml(data)}</span>`
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    width: '150px',
                    render: function() {
                        return `
                        <div class="flex items-center gap-2">
                            <button type="button"
                                class="editBtn rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:border-gray-900 hover:bg-gray-900 hover:text-white">
                                Edit
                            </button>
                            <button type="button"
                                class="deleteBtn rounded-lg border border-red-100 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">
                                Delete
                            </button>
                        </div>
                    `;
                    }
                }
            ]
        });

        function clearErrors() {
            $('.field-error').text('');
        }

        function resetForm() {
            $('#categoryForm')[0].reset();
            $('#categoryId').val('');
            $('#is_active').prop('checked', true);
            clearErrors();
        }

        function openModal() {
            modal.removeClass('hidden').addClass('flex');
            $('body').addClass('overflow-hidden');
            setTimeout(() => $('#name').trigger('focus'), 100);
        }

        function closeModal() {
            modal.addClass('hidden').removeClass('flex');
            $('body').removeClass('overflow-hidden');
            resetForm();
            $('#modalTitle').text('Add Category');
            $('#saveCategoryBtn').text('Save Category').prop('disabled', false);
        }

        $('#addCategoryBtn').on('click', function() {
            resetForm();
            $('#modalTitle').text('Add Category');
            $('#saveCategoryBtn').text('Save Category');
            openModal();
        });

        $('#closeModalBtn, #cancelModalBtn').on('click', closeModal);

        modal.on('click', function(e) {
            if (e.target === this) closeModal();
        });

        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && !modal.hasClass('hidden')) {
                closeModal();
            }
        });

        // Create / Update
        $('#categoryForm').on('submit', function(e) {
            e.preventDefault();
            clearErrors();

            const id = $('#categoryId').val();

            const payload = {
                _token: csrfToken,
                name: $('#name').val().trim(),
                slug: $('#slug').val().trim(),
                description: $('#description').val().trim(),
                is_active: $('#is_active').is(':checked') ? 1 : 0
            };

            if (id) payload._method = 'PUT';

            const button = $('#saveCategoryBtn');

            button.prop('disabled', true).text('Saving...');

            $.ajax({
                url: id ? `${updateUrl}/${id}` : storeUrl,
                method: 'POST',
                data: payload,

                success: function(response) {
                    closeModal();
                    table.ajax.reload(null, false);
                    toastr.success(response.message || 'Category saved successfully.');
                },

                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON?.errors || {};

                        Object.keys(errors).forEach(function(key) {
                            $(`#${key}Error`).text(errors[key][0]);
                        });

                        toastr.error('Please check the form fields.');
                        return;
                    }

                    toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                },

                complete: function() {
                    button.prop('disabled', false).text(
                        id ? 'Update Category' : 'Save Category'
                    );
                }
            });
        });

        // Edit
        $('#categoriesTable').on('click', '.editBtn', function() {
            const category = table.row($(this).closest('tr')).data();

            if (!category) {
                toastr.error('Category not found.');
                return;
            }

            resetForm();

            $('#categoryId').val(category.id);
            $('#name').val(category.name);
            $('#slug').val(category.slug);
            $('#description').val(category.description);
            $('#is_active').prop('checked', Boolean(category.is_active));

            $('#modalTitle').text('Edit Category');
            $('#saveCategoryBtn').text('Update Category');

            openModal();
        });

        // Delete
        $('#categoriesTable').on('click', '.deleteBtn', function() {
            const category = table.row($(this).closest('tr')).data();

            if (!category) {
                toastr.error('Category not found.');
                return;
            }

            Swal.fire({
                title: 'Delete category?',
                html: `Are you sure you want to delete <strong>${escapeHtml(category.name)}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then(function(result) {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: `${updateUrl}/${category.id}`,
                    method: 'POST',
                    data: {
                        _token: csrfToken,
                        _method: 'DELETE'
                    },

                    success: function(response) {
                        table.ajax.reload(null, false);
                        toastr.success(response.message || 'Category deleted successfully.');
                    },

                    error: function(xhr) {
                        toastr.error(
                            xhr.responseJSON?.message || 'Unable to delete category.'
                        );
                    }
                });
            });
        });
    });
</script>
@endpush