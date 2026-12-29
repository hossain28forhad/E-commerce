@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Order Details</h1>
            <p class="mt-1 text-sm text-gray-500">{{ $order->order_number }}</p>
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
            <p class="mt-2 font-bold text-gray-900">{{ $order->order_number }}</p>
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
            Update Order & Payment Information
        </h2>

        <form id="statusForm"
            action="{{ route('admin.orders.update-status', $order) }}"
            method="POST">

            @csrf
            @method('PUT')

            {{-- Status Fields --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label for="orderStatus" class="mb-2 block text-sm font-medium text-gray-700">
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
                    <label for="paymentStatus" class="mb-2 block text-sm font-medium text-gray-700">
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

            </div>

            {{-- Online Payment Information --}}
            <div class="mt-6 border-t pt-5">
                <h3 class="mb-4 font-semibold text-gray-900">
                    Payment Verification Information
                </h3>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- Transaction ID --}}
                    <div>
                        <label for="transactionId"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Transaction ID
                        </label>

                        <input type="text"
                            name="transaction_id"
                            id="transactionId"
                            value="{{ old('transaction_id', $order->transaction_id) }}"
                            maxlength="255"
                            placeholder="Enter bKash/Nagad Transaction ID"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:ring-red-500">
                    </div>

                    {{-- Payment Reference --}}
                    <div>
                        <label for="paymentReference"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Payment Reference
                        </label>

                        <input type="text"
                            name="payment_reference"
                            id="paymentReference"
                            value="{{ old('payment_reference', $order->payment_reference) }}"
                            maxlength="255"
                            placeholder="Enter payment reference"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:ring-red-500">
                    </div>

                </div>

                {{-- Verification Note --}}
                <div class="mt-5">
                    <label for="paymentVerificationNote"
                        class="mb-2 block text-sm font-medium text-gray-700">
                        Payment Verification Note
                    </label>

                    <textarea
                        name="payment_verification_note"
                        id="paymentVerificationNote"
                        rows="3"
                        maxlength="2000"
                        placeholder="Example: Transaction verified from merchant account."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:ring-red-500">{{ old('payment_verification_note', $order->payment_verification_note) }}</textarea>
                </div>

                <p class="mt-2 text-xs text-gray-500">
                    Before marking an online payment as paid, verify the Transaction ID
                    from your bKash or Nagad merchant account.
                </p>
            </div>

            {{-- Submit --}}
            <div class="mt-6 flex justify-end border-t pt-5">
                <button type="submit"
                    id="updateStatusBtn"
                    class="rounded-lg bg-red-600 px-6 py-3 font-semibold text-white hover:bg-red-700">
                    Update Order & Payment
                </button>
            </div>

        </form>
    </div>

    {{-- Customer Information & Payment Summary --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        {{-- Customer Information --}}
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

                <div class="space-y-4 border-t pt-4">

                    <div class="flex flex-wrap justify-between gap-2">
                        <span class="text-gray-500">Transaction ID</span>
                        <span class="font-semibold text-gray-900">
                            {{ $order->transaction_id ?: 'Not provided' }}
                        </span>
                    </div>

                    <div class="flex flex-wrap justify-between gap-2">
                        <span class="text-gray-500">Payment Reference</span>
                        <span class="font-semibold text-gray-900">
                            {{ $order->payment_reference ?: 'Not provided' }}
                        </span>
                    </div>

                    <div class="flex flex-wrap justify-between gap-2">
                        <span class="text-gray-500">Paid At</span>
                        <span class="font-semibold text-gray-900">
                            {{ $order->paid_at?->format('d M Y, h:i A') ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Payment Method</span>

                        @php
                            $paymentMethods = [
                                'cod' => 'Cash on Delivery',
                                'bkash' => 'bKash',
                                'nagad' => 'Nagad',
                            ];
                        @endphp

                        <span class="font-semibold text-gray-900">
                            {{ $paymentMethods[$order->payment_method] ?? strtoupper($order->payment_method) }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Payment Status</span>

                        @php
                            $paymentStatusClasses = [
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'paid' => 'bg-green-100 text-green-700',
                                'failed' => 'bg-red-100 text-red-700',
                                'refunded' => 'bg-purple-100 text-purple-700',
                            ];
                        @endphp

                        <span class="rounded-full px-3 py-1 text-xs font-semibold
                            {{ $paymentStatusClasses[$order->payment_status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>

                    @if ($order->payment_verification_note)
                        <div class="border-t pt-4">
                            <p class="text-gray-500">Verification Note</p>
                            <p class="mt-1 font-medium text-gray-900">
                                {{ $order->payment_verification_note }}
                            </p>
                        </div>
                    @endif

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

                            <td class="px-5 py-4">{{ $item->sku ?? 'N/A' }}</td>
                            <td class="px-5 py-4">৳{{ number_format($item->price, 2) }}</td>
                            <td class="px-5 py-4">{{ $item->quantity }}</td>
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
            const button = $('#updateStatusBtn');

            button.prop('disabled', true).text('Updating...');

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),

                success: function (response) {
                    if (window.toastr) {
                        toastr.success(response.message || 'Order updated successfully.');
                    }

                    setTimeout(function () {
                        window.location.reload();
                    }, 700);
                },

                error: function (xhr) {
                    const message = xhr.responseJSON?.message ||
                        'Unable to update order.';

                    if (window.toastr) {
                        toastr.error(message);
                    } else {
                        alert(message);
                    }

                    button.prop('disabled', false).text('Update Order & Payment');
                }
            });
        });
    });
</script>
@endpush
