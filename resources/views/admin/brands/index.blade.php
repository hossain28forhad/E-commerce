@extends('layouts.admin')

@section('title', 'Brand Management')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Brand Management</h1>
            <p class="mt-1 text-sm text-gray-500">Manage your store brands.</p>
        </div>

        <button type="button" onclick="openCreateModal()"
            class="rounded-lg bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700">
            + Add Brand
        </button>
    </div>

    {{-- Brand Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
        <div class="border-b border-gray-200 p-5">
            <h2 class="font-bold text-gray-900">All Brands</h2>
        </div>

        <div class="overflow-x-auto p-5">
            <table id="brandsTable" class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Logo</th>
                        <th class="px-4 py-3">Brand Name</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Created</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

{{-- Create / Edit Modal --}}
<div id="brandModal"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4">

    <div class="my-auto w-full max-w-lg rounded-xl bg-white shadow-xl">

        <div class="flex items-center justify-between border-b p-5">
            <h2 id="modalTitle" class="text-lg font-bold text-gray-900">Add Brand</h2>

            <button type="button" onclick="closeBrandModal()"
                class="text-2xl text-gray-500 hover:text-gray-800">
                &times;
            </button>
        </div>

        <form id="brandForm" enctype="multipart/form-data" class="space-y-4 p-5">
            <input type="hidden" id="brandId">

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Brand Name <span class="text-red-500">*</span>
                </label>

                <input type="text" name="name" id="brandName" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:ring-red-500"
                    placeholder="Enter brand name">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Brand Logo
                </label>

                <input type="file" name="logo" id="brandLogo"
                    accept="image/png,image/jpeg,image/webp"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2">

                <img id="logoPreview" src="" alt="Logo Preview"
                    class="mt-3 hidden h-20 w-20 rounded-lg border object-contain p-2">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Description
                </label>

                <textarea name="description" id="brandDescription" rows="3"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:ring-red-500"
                    placeholder="Enter brand description"></textarea>
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="brandActive"
                    value="1" checked
                    class="h-4 w-4 rounded border-gray-300 text-red-600">

                <label for="brandActive" class="text-sm font-medium text-gray-700">
                    Active Brand
                </label>
            </div>

            <div class="flex justify-end gap-3 border-t pt-4">
                <button type="button" onclick="closeBrandModal()"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 font-medium hover:bg-gray-50">
                    Cancel
                </button>

                <button type="submit" id="saveBrandBtn"
                    class="rounded-lg bg-red-600 px-5 py-2.5 font-semibold text-white hover:bg-red-700">
                    Save Brand
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.addEventListener('jquery:ready', function () {
    const $ = window.jQuery;

    const baseUrl = @json(url('/admin/brands'));
    const csrfToken = @json(csrf_token());

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    });

    const table = $('#brandsTable').DataTable({
        processing: true,
        ajax: baseUrl + '/data',
        columns: [
            {
                data: null,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            {
                data: 'logo',
                orderable: false,
                searchable: false,
                render: function (logo) {
                    if (!logo) {
                        return '<span class="text-xs text-gray-400">No Logo</span>';
                    }

                    return `<img src="${escapeHtml(logo)}"
                        class="h-12 w-12 rounded-lg border object-contain p-1"
                        alt="Brand Logo">`;
                }
            },
            { data: 'name' },
            { data: 'slug' },
            {
                data: 'status',
                render: function (status, type, row) {
                    const active = row.is_active;

                    return active
                        ? '<span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Active</span>'
                        : '<span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Inactive</span>';
                }
            },
            { data: 'created_at' },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return `
                        <div class="flex gap-2">
                            <button type="button"
                                onclick="editBrand(${row.id})"
                                class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-100">
                                Edit
                            </button>

                            <button type="button"
                                onclick="deleteBrand(${row.id})"
                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-100">
                                Delete
                            </button>
                        </div>
                    `;
                }
            }
        ],
        order: [[5, 'desc']],
        pageLength: 10,
        language: {
            emptyTable: 'No brands found.'
        }
    });

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    window.openCreateModal = function () {
        $('#brandForm')[0].reset();
        $('#brandId').val('');
        $('#brandActive').prop('checked', true);
        $('#logoPreview').addClass('hidden').attr('src', '');
        $('#modalTitle').text('Add Brand');
        $('#saveBrandBtn').text('Save Brand');

        $('#brandModal').removeClass('hidden').addClass('flex');
    };

    window.closeBrandModal = function () {
        $('#brandModal').addClass('hidden').removeClass('flex');
    };

    window.editBrand = function (id) {
        $.get(`${baseUrl}/${id}`, function (response) {
            const brand = response.brand;

            $('#brandId').val(brand.id);
            $('#brandName').val(brand.name);
            $('#brandDescription').val(brand.description ?? '');
            $('#brandActive').prop('checked', Boolean(brand.is_active));
            $('#brandLogo').val('');

            if (brand.logo) {
                $('#logoPreview')
                    .attr('src', `/storage/${brand.logo}`)
                    .removeClass('hidden');
            } else {
                $('#logoPreview').addClass('hidden').attr('src', '');
            }

            $('#modalTitle').text('Edit Brand');
            $('#saveBrandBtn').text('Update Brand');

            $('#brandModal').removeClass('hidden').addClass('flex');
        }).fail(function () {
            toastr.error('Unable to load brand information.');
        });
    };

    $('#brandLogo').on('change', function () {
        const file = this.files[0];

        if (!file) {
            return;
        }

        $('#logoPreview')
            .attr('src', URL.createObjectURL(file))
            .removeClass('hidden');
    });

    $('#brandForm').on('submit', function (e) {
        e.preventDefault();

        const id = $('#brandId').val();
        const isEdit = Boolean(id);

        const formData = new FormData(this);

        formData.set('is_active', $('#brandActive').is(':checked') ? '1' : '0');

        let url = baseUrl;

        if (isEdit) {
            url += `/${id}`;
            formData.append('_method', 'PUT');
        }

        const button = $('#saveBrandBtn');

        button.prop('disabled', true).text('Saving...');

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,

            success: function (response) {
                toastr.success(response.message);
                closeBrandModal();
                table.ajax.reload(null, false);
            },

            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    Object.values(xhr.responseJSON.errors).forEach(errors => {
                        toastr.error(errors[0]);
                    });
                } else {
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                }
            },

            complete: function () {
                button.prop('disabled', false)
                    .text(isEdit ? 'Update Brand' : 'Save Brand');
            }
        });
    });

    window.deleteBrand = function (id) {
        const confirmDelete = function () {
            $.ajax({
                url: `${baseUrl}/${id}`,
                method: 'POST',
                data: { _method: 'DELETE' },

                success: function (response) {
                    toastr.success(response.message);
                    table.ajax.reload(null, false);
                },

                error: function (xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Unable to delete brand.');
                }
            });
        };

        if (window.Swal) {
            Swal.fire({
                title: 'Delete Brand?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Yes, Delete'
            }).then(result => {
                if (result.isConfirmed) {
                    confirmDelete();
                }
            });
        } else if (confirm('Are you sure you want to delete this brand?')) {
            confirmDelete();
        }
    };
});
</script>
@endpush
