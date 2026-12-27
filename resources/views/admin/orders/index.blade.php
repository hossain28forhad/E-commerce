
@extends('layouts.admin')

@section('title', 'Order Management')

@section('content')
<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
            <p class="mt-1 text-sm text-gray-500">Manage customer and guest orders.</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

            <div>
                <label class="mb-2 block text-sm font-medium">Search</label>
                <input type="text" id="search"
                       placeholder="Order number, name, phone"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Order Status</label>
                <select id="orderStatus"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Payment Status</label>
                <select id="paymentStatus"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                    <option value="">All Payments</option>
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                    <option value="failed">Failed</option>
                    <option value="refunded">Refunded</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Order Date</label>
                <input type="date" id="orderDate"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2">
            </div>

        </div>

        <button type="button" id="resetFilters"
                class="mt-4 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium hover:bg-gray-50">
            Reset Filters
        </button>
    </div>

    {{-- Orders Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-5">
            <h2 class="font-semibold text-gray-900">All Orders</h2>
        </div>

        <div class="overflow-x-auto p-5">
            <table id="ordersTable" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Total</th>
                        <th>Order Status</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
window.addEventListener('jquery:ready', function () {
    const $ = window.jQuery;

    const table = $('#ordersTable').DataTable({
        processing: true,
        ajax: {
            url: @json(route('admin.orders.data')),
            data: function (d) {
                d.search = $('#search').val();
                d.order_status = $('#orderStatus').val();
                d.payment_status = $('#paymentStatus').val();
                d.date = $('#orderDate').val();
            },
            dataSrc: 'data'
        },
        columns: [
            {
                data: 'order_number',
                render: function (data) {
                    return $('<div>').text(data).html();
                }
            },
            {
                data: 'customer_name',
                render: function (data) {
                    return $('<div>').text(data).html();
                }
            },
            { data: 'phone' },
            {
                data: 'total',
                render: function (data) {
                    return '৳' + data;
                }
            },
            {
                data: 'order_status',
                render: function (data) {
                    return $('<div>').text(data.replaceAll('_', ' ')).html();
                }
            },
            {
                data: 'payment_status',
                render: function (data) {
                    return $('<div>').text(data).html();
                }
            },
            { data: 'date' },
            {
                data: 'show_url',
                orderable: false,
                searchable: false,
                render: function (url) {
                    return `<a href="${url}" class="font-semibold text-red-600 hover:text-red-700">View Details</a>`;
                }
            }
        ],
        order: [[6, 'desc']],
        pageLength: 10,
        responsive: true
    });

    let searchTimer;

    $('#search').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => table.ajax.reload(), 400);
    });

    $('#orderStatus, #paymentStatus, #orderDate').on('change', function () {
        table.ajax.reload();
    });

    $('#resetFilters').on('click', function () {
        $('#search, #orderDate').val('');
        $('#orderStatus, #paymentStatus').val('');
        table.ajax.reload();
    });
});
</script>
@endpush
