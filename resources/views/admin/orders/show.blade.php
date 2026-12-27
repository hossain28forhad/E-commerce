
@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Order Details</h1>
            <p class="mt-1 text-sm text-gray-500">
                {{ $order->order_number }}
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="rounded-lg border border-gray-300 px-5 py-2 font-medium hover:bg-gray-50">
            ← Back to Orders
        </a>
    </div>

    {{-- Order Information --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        <div class="rounded-xl border bg-white p-5">
            <p class="text-sm text-gray-500">Order Number</p>
            <p class="mt-2 font-bold text-gray-900">
                {{ $order->order_number }}
            </p>
        </div>

        <div class="rounded-xl border bg-white p-5">
            <p class="text-sm text-gray-500">Order Date</p>
            <p class="mt-2 font-bold text-gray-900">
                {{ $order->created_at->format('d M Y, h:i A') }}
            </p>
        </div>

        <div class="rounded-xl border bg-white p-5">
            <p class="text-sm text-gray-500">Grand Total</p>
            <p class="mt-2 text-xl font-bold text-red-600">
                ৳{{ number_format($order->total, 2) }}
            </p>
        </div>

    </div>

    {{-- Status Update --}}
    <div class="rounded-xl border bg-white p-6">
        <h2 class="mb-5 text-lg font-bold text-gray-900">
            Update Order Status
        </h2>

        <form id="statusForm"
              action="{{ route('admin.orders.update-status', $order) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Order Status
                    </label>

                    <select name="order_status" id="orderStatus"
                            class="w-full rounded-lg border border-gray-300 px-3 py-3">
                        @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                            <option value="{{ $status }}"
                                @selected($order->order_status === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Payment Status
                    </label>

                    <select name="payment_status" id="paymentStatus"
                            class="w-full rounded-lg border border-gray-300 px-3 py-3">
                        @foreach (['pending', 'paid', 'failed', 'refunded'] as $status)
                            <option value="{{ $status }}"
                                @selected($order->payment_status === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit"
                            class="w-full rounded-lg bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700">
                        Update Status
                    </button>
                </div>

            </div>
        </form>
    </div>

    {{-- Customer Information --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        <div class="rounded-xl border bg-white p-6">
            <h2 class="mb-5 text-lg font-bold">Customer Information</h2>

            <div class="space-y-4 text-sm">
                <div>
                    <p class="text-gray-500">Name</p>
                    <p class="font-semibold">{{ $order->customer_name }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Phone</p>
                    <p class="font-semibold">{{ $order->phone }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-semibold">{{ $order->email ?? 'N/A' }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Shipping Address</p>
                    <p class="font-semibold">{{ $order->shipping_address }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Customer Type</p>
                    <p class="font-semibold">
                        {{ $order->user_id ? 'Registered Customer' : 'Guest Customer' }}
                    </p>
                </div>

                @if ($order->customer_note)
                    <div>
                        <p class="text-gray-500">Order Note</p>
                        <p class="font-semibold">{{ $order->customer_note }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Payment Summary --}}
        <div class="rounded-xl border bg-white p-6">
            <h2 class="mb-5 text-lg font-bold">Payment Summary</h2>

            <div class="space-y-4 text-sm">

                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <strong>৳{{ number_format($order->subtotal, 2) }}</strong>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Shipping</span>
                    <strong>৳{{ number_format($order->shipping_charge, 2) }}</strong>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Discount</span>
                    <strong>- ৳{{ number_format($order->discount, 2) }}</strong>
                </div>

                <div class="flex justify-between border-t pt-4 text-lg">
                    <strong>Total</strong>
                    <strong class="text-red-600">
                        ৳{{ number_format($order->total, 2) }}
                    </strong>
                </div>

                <div class="border-t pt-4">
                    <p class="text-gray-500">Payment Method</p>
                    <p class="mt-1 font-semibold">
                        {{ strtoupper($order->payment_method) }}
                    </p>
                </div>

            </div>
        </div>

    </div>

    {{-- Order Items --}}
    <div class="overflow-hidden rounded-xl border bg-white">

        <div class="border-b p-5">
            <h2 class="text-lg font-bold">Order Items</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4">SKU</th>
                        <th class="px-5 py-4">Price</th>
                        <th class="px-5 py-4">Quantity</th>
                        <th class="px-5 py-4">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-5 py-4 font-medium">
                                {{ $item->product_name }}

                                @if ($item->variation)
                                    <p class="text-xs text-gray-500">
                                        {{ $item->variation }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->sku ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4">
                                ৳{{ number_format($item->price, 2) }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->quantity }}
                            </td>

                            <td class="px-5 py-4 font-semibold">
                                ৳{{ number_format($item->total, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
window.addEventListener('jquery:ready', function () {
    const $ = window.jQuery;

    $('#statusForm').on('submit', function (e) {
        e.preventDefault();

        const form = $(this);

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),

            success: function (response) {
                if (window.toastr) {
                    toastr.success(response.message);
                }

                setTimeout(function () {
                    window.location.reload();
                }, 700);
            },

            error: function (xhr) {
                const message = xhr.responseJSON?.message
                    || 'Unable to update order.';

                if (window.toastr) {
                    toastr.error(message);
                } else {
                    alert(message);
                }
            }
        });
    });
});
</script>
@endpush
