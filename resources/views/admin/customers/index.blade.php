@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400">
                <span>Dashboard</span>
                <span>/</span>
                <span class="font-medium text-red-600">Customers</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900">
                Customer Management
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage your customers, monitor their orders and account activity.
            </p>
        </div>

        <span class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm">
            <span class="h-2 w-2 rounded-full bg-green-500"></span>
            Customer Directory
        </span>
    </div>

    {{-- Customer Table Card --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        {{-- Toolbar --}}
        <div class="border-b border-gray-100 p-5">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

                <div>
                    <h2 class="text-base font-bold text-gray-900">
                        All Customers
                    </h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Search and manage registered customer accounts.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:flex">

                    {{-- Search --}}
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                                <path d="m16 16 4 4" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </span>

                        <input
                            type="text"
                            id="customerSearch"
                            placeholder="Search customers..."
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-4 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-red-500 focus:bg-white focus:ring-4 focus:ring-red-500/10 lg:w-64"
                        >
                    </div>

                    {{-- Status --}}
                    <select
                        id="customerStatus"
                        class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 outline-none transition focus:border-red-500 focus:ring-4 focus:ring-red-500/10"
                    >
                        <option value="">All Status</option>
                        <option value="active">Active Customers</option>
                        <option value="inactive">Inactive Customers</option>
                    </select>

                    {{-- Reset --}}
                    <button
                        type="button"
                        id="resetCustomerFilters"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M4 4v6h6M20 20v-6h-6M5.5 15a7 7 0 0 0 12 2M18.5 9a7 7 0 0 0-12-2" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Reset
                    </button>

                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="p-5">
            <div class="overflow-x-auto">
                <table id="customersTable" class="w-full whitespace-nowrap text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                            <th class="rounded-l-lg px-4 py-4 font-semibold">Customer</th>
                            <th class="px-4 py-4 font-semibold">Phone</th>
                            <th class="px-4 py-4 text-center font-semibold">Orders</th>
                            <th class="px-4 py-4 font-semibold">Total Spent</th>
                            <th class="px-4 py-4 font-semibold">Status</th>
                            <th class="rounded-r-lg px-4 py-4 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
window.addEventListener('jquery:ready', function () {
    const $ = window.jQuery;
    let searchTimer;

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    const table = $('#customersTable').DataTable({
        processing: true,
        serverSide: false,
        autoWidth: false,
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],

        ajax: {
            url: "{{ route('admin.customers.data') }}",
            data: function (d) {
                d.search = $('#customerSearch').val();
                d.status = $('#customerStatus').val();
            }
        },

        columns: [
            {
                data: null,
                render: function (data, type, row) {
                    const initial = escapeHtml(
                        (row.name || 'C').trim().charAt(0).toUpperCase()
                    );

                    return `
                        <div class="flex items-center gap-3 py-1">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 text-sm font-bold uppercase text-red-600">
                                ${initial}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">
                                    ${escapeHtml(row.name)}
                                </p>
                                <p class="mt-0.5 text-xs text-gray-500">
                                    ${escapeHtml(row.email)}
                                </p>
                            </div>
                        </div>
                    `;
                }
            },
            {
                data: 'phone',
                render: data => `<span class="text-gray-600">${escapeHtml(data)}</span>`
            },
            {
                data: 'orders_count',
                className: 'text-center',
                render: data => `
                    <span class="inline-flex min-w-8 items-center justify-center rounded-lg bg-gray-100 px-2.5 py-1.5 text-xs font-bold text-gray-700">
                        ${escapeHtml(data)}
                    </span>
                `
            },
            {
                data: 'total_spent',
                render: data => `
                    <span class="font-semibold text-gray-900">
                        ৳ ${escapeHtml(data)}
                    </span>
                `
            },
            {
                data: 'status',
                render: function (data) {
                    const active = data === 'Active';

                    return `
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold ${
                            active
                                ? 'bg-green-50 text-green-700'
                                : 'bg-red-50 text-red-700'
                        }">
                            <span class="h-1.5 w-1.5 rounded-full ${
                                active ? 'bg-green-500' : 'bg-red-500'
                            }"></span>
                            ${active ? 'Active' : 'Inactive'}
                        </span>
                    `;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-right',
                render: function (data, type, row) {
                    const active = row.status === 'Active';

                    return `
                        <div class="flex items-center justify-end gap-2">
                            <a href="${row.show_url}"
                               class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:border-gray-400 hover:bg-gray-50">
                                View
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>

                            <button
                                type="button"
                                class="customer-status-btn rounded-lg px-3 py-2 text-xs font-semibold transition ${
                                    active
                                        ? 'bg-red-50 text-red-600 hover:bg-red-100'
                                        : 'bg-green-50 text-green-700 hover:bg-green-100'
                                }"
                                data-url="/admin/customers/${row.id}/status"
                                data-status="${active ? 'inactive' : 'active'}"
                            >
                                ${active ? 'Deactivate' : 'Activate'}
                            </button>
                        </div>
                    `;
                }
            }
        ],

        order: [[0, 'asc']],

        language: {
            processing: 'Loading customers...',
            emptyTable: 'No customers found.',
            zeroRecords: 'No matching customers found.',
            lengthMenu: 'Show _MENU_ customers',
            info: 'Showing _START_ to _END_ of _TOTAL_ customers',
            infoEmpty: 'No customers available',
            paginate: {
                previous: 'Previous',
                next: 'Next'
            }
        },

        dom: '<"flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-5"l>rt<"flex flex-col gap-3 border-t border-gray-100 pt-4 sm:flex-row sm:items-center sm:justify-between"ip>'
    });

    $('#customerSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => table.ajax.reload(), 400);
    });

    $('#customerStatus').on('change', function () {
        table.ajax.reload();
    });

    $('#resetCustomerFilters').on('click', function () {
        $('#customerSearch').val('');
        $('#customerStatus').val('');
        table.ajax.reload();
    });

    $('#customersTable').on('click', '.customer-status-btn', function () {
        const button = $(this);
        const action = button.data('status');

        Swal.fire({
            title: action === 'inactive' ? 'Deactivate Customer?' : 'Activate Customer?',
            text: 'Are you sure you want to change this customer status?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: action === 'inactive' ? '#dc2626' : '#16a34a',
            confirmButtonText: 'Yes, Continue',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            button.prop('disabled', true);

            $.ajax({
                url: button.data('url'),
                method: 'PATCH',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    toastr.success(response.message);
                    table.ajax.reload(null, false);
                },
                error: function (xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Unable to update customer status.');
                },
                complete: function () {
                    button.prop('disabled', false);
                }
            });
        });
    });
});
</script>
@endpush

