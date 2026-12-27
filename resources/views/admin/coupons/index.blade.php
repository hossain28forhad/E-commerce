@extends('layouts.admin')

@section('title', 'Coupon Management')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Coupons</h1>
            <p class="mt-1 text-sm text-gray-500">Manage discount coupons and promotional offers.</p>
        </div>

        <button type="button" id="addCouponBtn"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
            <i class="fas fa-plus"></i>
            Create Coupon
        </button>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row">
            <div class="relative flex-1">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" id="couponSearch" placeholder="Search coupon code..."
                    class="w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-red-500 focus:outline-none focus:ring-1 focus:ring-red-500">
            </div>

            <select id="statusFilter"
                class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>

            <button type="button" id="resetFilters"
                class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Reset
            </button>
        </div>

        <div class="overflow-x-auto">
            <table id="couponsTable" class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Coupon</th>
                        <th class="px-4 py-3">Discount</th>
                        <th class="px-4 py-3">Min. Order</th>
                        <th class="px-4 py-3">Usage</th>
                        <th class="px-4 py-3">Expiry</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

{{-- Coupon Modal --}}
<div id="couponModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-xl bg-white shadow-xl">

        <div class="sticky top-0 flex items-center justify-between border-b border-gray-200 bg-white px-6 py-4">
            <h2 id="modalTitle" class="text-lg font-bold text-gray-900">Create Coupon</h2>
            <button type="button" id="closeCouponModal" class="text-gray-400 hover:text-gray-700">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <form id="couponForm" class="space-y-5 p-6">
            @csrf
            <input type="hidden" id="couponId">

            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">Coupon Code *</label>
                <input type="text" name="code" id="code" required maxlength="50"
                    placeholder="e.g. SAVE20"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 uppercase focus:border-red-500 focus:outline-none">
                <p class="mt-1 text-xs text-gray-400">Letters, numbers, hyphens and underscores only.</p>
                <p class="field-error text-xs text-red-600" data-error="code"></p>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">Description</label>
                <input type="text" name="description" id="description" maxlength="255"
                    placeholder="Optional coupon description"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-red-500 focus:outline-none">
                <p class="field-error text-xs text-red-600" data-error="description"></p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Discount Type *</label>
                    <select name="type" id="type" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-red-500 focus:outline-none">
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed Amount (৳)</option>
                    </select>
                    <p class="field-error text-xs text-red-600" data-error="type"></p>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Discount Value *</label>
                    <input type="number" name="value" id="value" required min="0.01" step="0.01"
                        placeholder="e.g. 20"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-red-500 focus:outline-none">
                    <p class="field-error text-xs text-red-600" data-error="value"></p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Minimum Order Amount (৳)</label>
                    <input type="number" name="min_order_amount" id="min_order_amount" min="0" step="0.01" value="0"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-red-500 focus:outline-none">
                    <p class="field-error text-xs text-red-600" data-error="min_order_amount"></p>
                </div>

                <div id="maxDiscountWrapper">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Maximum Discount (৳)</label>
                    <input type="number" name="max_discount_amount" id="max_discount_amount" min="0.01" step="0.01"
                        placeholder="Optional"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-red-500 focus:outline-none">
                    <p class="field-error text-xs text-red-600" data-error="max_discount_amount"></p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Total Usage Limit</label>
                    <input type="number" name="usage_limit" id="usage_limit" min="1"
                        placeholder="Unlimited"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-red-500 focus:outline-none">
                    <p class="field-error text-xs text-red-600" data-error="usage_limit"></p>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Per Customer Limit</label>
                    <input type="number" name="per_customer_limit" id="per_customer_limit" min="1"
                        placeholder="Unlimited"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-red-500 focus:outline-none">
                    <p class="field-error text-xs text-red-600" data-error="per_customer_limit"></p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="datetime-local" name="starts_at" id="starts_at"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-red-500 focus:outline-none">
                    <p class="field-error text-xs text-red-600" data-error="starts_at"></p>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Expiry Date</label>
                    <input type="datetime-local" name="expires_at" id="expires_at"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-red-500 focus:outline-none">
                    <p class="field-error text-xs text-red-600" data-error="expires_at"></p>
                </div>
            </div>

            <div>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked
                        class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                    Active Coupon
                </label>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                <button type="button" id="cancelCouponModal"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" id="saveCouponBtn"
                    class="rounded-lg bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                    Save Coupon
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
    const modal = $('#couponModal');
    const form = $('#couponForm');

    let editingId = null;
    let searchTimer = null;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        }
    });

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function resetErrors() {
        $('.field-error').text('');
    }

    function openModal() {
        modal.removeClass('hidden').addClass('flex');
    }

    function closeModal() {
        modal.addClass('hidden').removeClass('flex');
        form[0].reset();
        $('#couponId').val('');
        $('#is_active').prop('checked', true);
        editingId = null;
        resetErrors();
        $('#modalTitle').text('Create Coupon');
        $('#saveCouponBtn').text('Save Coupon').prop('disabled', false);
        toggleMaxDiscount();
    }

    function toggleMaxDiscount() {
        const isPercentage = $('#type').val() === 'percentage';

        $('#maxDiscountWrapper').toggle(isPercentage);

        if (!isPercentage) {
            $('#max_discount_amount').val('');
        }
    }

    $('#type').on('change', toggleMaxDiscount);

    $('#addCouponBtn').on('click', function () {
        closeModal();
        openModal();
    });

    $('#closeCouponModal, #cancelCouponModal').on('click', closeModal);

    modal.on('click', function (e) {
        if (e.target === this) closeModal();
    });

    const table = $('#couponsTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: '{{ route("admin.coupons.data") }}',
            data: function (d) {
                d.search = $('#couponSearch').val();
                d.status = $('#statusFilter').val();
            },
            dataSrc: 'data'
        },
        order: [],
        columns: [
            {
                data: 'code',
                render: function (data, type, row) {
                    return `
                        <div>
                            <span class="font-bold text-gray-900">${escapeHtml(data)}</span>
                            <p class="mt-1 text-xs text-gray-500">${escapeHtml(row.description)}</p>
                        </div>`;
                }
            },
            {
                data: 'value',
                render: function (data, type, row) {
                    return `<span class="font-semibold text-red-600">${escapeHtml(data)}</span>
                        <span class="ml-1 text-xs text-gray-500">${escapeHtml(row.type)}</span>`;
                }
            },
            { data: 'min_order_amount' },
            { data: 'usage' },
            { data: 'expires_at' },
            {
                data: 'status',
                render: function (data) {
                    const active = data === 'Active';
                    return `<span class="rounded-full px-3 py-1 text-xs font-semibold ${
                        active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'
                    }">${escapeHtml(data)}</span>`;
                }
            },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                className: 'text-right',
                render: function (id) {
                    return `
                        <div class="flex justify-end gap-2">
                            <button type="button" class="edit-coupon rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50" data-id="${id}">
                                Edit
                            </button>
                            <button type="button" class="delete-coupon rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50" data-id="${id}">
                                Delete
                            </button>
                        </div>`;
                }
            }
        ],
        language: {
            emptyTable: 'No coupons found.',
            processing: 'Loading coupons...'
        },
        pageLength: 10,
        responsive: true
    });

    $('#couponSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => table.ajax.reload(), 400);
    });

    $('#statusFilter').on('change', () => table.ajax.reload());

    $('#resetFilters').on('click', function () {
        $('#couponSearch').val('');
        $('#statusFilter').val('');
        table.ajax.reload();
    });

    $('#couponsTable').on('click', '.edit-coupon', function () {
        const id = $(this).data('id');

        $.get(`/admin/coupons/${id}`, function (response) {
            const coupon = response.coupon;

            closeModal();
            editingId = id;

            $('#couponId').val(id);
            $('#code').val(coupon.code);
            $('#description').val(coupon.description);
            $('#type').val(coupon.type);
            $('#value').val(coupon.value);
            $('#min_order_amount').val(coupon.min_order_amount);
            $('#max_discount_amount').val(coupon.max_discount_amount);
            $('#usage_limit').val(coupon.usage_limit);
            $('#per_customer_limit').val(coupon.per_customer_limit);
            $('#starts_at').val(coupon.starts_at ? coupon.starts_at.substring(0, 16) : '');
            $('#expires_at').val(coupon.expires_at ? coupon.expires_at.substring(0, 16) : '');
            $('#is_active').prop('checked', Boolean(coupon.is_active));

            toggleMaxDiscount();
            $('#modalTitle').text('Edit Coupon');
            $('#saveCouponBtn').text('Update Coupon');
            openModal();
        }).fail(function () {
            toastr.error('Unable to load coupon details.');
        });
    });

    form.on('submit', function (e) {
        e.preventDefault();
        resetErrors();

        const button = $('#saveCouponBtn');
        button.prop('disabled', true).text('Saving...');

        const payload = {
            code: $('#code').val(),
            description: $('#description').val(),
            type: $('#type').val(),
            value: $('#value').val(),
            min_order_amount: $('#min_order_amount').val() || 0,
            max_discount_amount: $('#max_discount_amount').val(),
            usage_limit: $('#usage_limit').val(),
            per_customer_limit: $('#per_customer_limit').val(),
            starts_at: $('#starts_at').val(),
            expires_at: $('#expires_at').val(),
            is_active: $('#is_active').is(':checked') ? 1 : 0
        };

        const url = editingId
            ? `/admin/coupons/${editingId}`
            : '{{ route("admin.coupons.store") }}';

        $.ajax({
            url: url,
            method: editingId ? 'PUT' : 'POST',
            data: payload,
            success: function (response) {
                toastr.success(response.message);
                closeModal();
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    $.each(xhr.responseJSON.errors, function (field, messages) {
                        $(`[data-error="${field}"]`).text(messages[0]);
                    });
                    toastr.error('Please check the form fields.');
                } else {
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                }
            },
            complete: function () {
                button.prop('disabled', false)
                    .text(editingId ? 'Update Coupon' : 'Save Coupon');
            }
        });
    });

    $('#couponsTable').on('click', '.delete-coupon', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Delete this coupon?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Yes, delete it',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $.ajax({
                url: `/admin/coupons/${id}`,
                method: 'DELETE',
                success: function (response) {
                    toastr.success(response.message);
                    table.ajax.reload(null, false);
                },
                error: function (xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Unable to delete coupon.');
                }
            });
        });
    });

    toggleMaxDiscount();
});
</script>
@endpush
