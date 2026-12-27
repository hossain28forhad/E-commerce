@extends('layouts.store')

@section('title', 'Order Details')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-10">

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Order Details</h1>
            <p class="mt-2 text-gray-500">
                Order #{{ $order->order_number }}
            </p>
        </div>

        <a href="{{ route('customer.orders.index') }}"
           class="rounded-lg border border-gray-300 px-5 py-2 font-medium hover:bg-gray-50">
            ← Back to Orders
        </a>
    </div>

    {{-- Order Status --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl border bg-white p-5">
            <p class="text-sm text-gray-500">Order Status</p>
            <p class="mt-2 text-lg font-bold text-gray-900">
                {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
            </p>
        </div>

        <div class="rounded-xl border bg-white p-5">
            <p class="text-sm text-gray-500">Payment Status</p>
            <p class="mt-2 text-lg font-bold text-gray-900">
                {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
            </p>
        </div>

        <div class="rounded-xl border bg-white p-5">
            <p class="text-sm text-gray-500">Order Date</p>
            <p class="mt-2 text-lg font-bold text-gray-900">
                {{ $order->created_at->format('d M Y, h:i A') }}
            </p>
        </div>

    </div>

    {{-- Ordered Products --}}
    <div class="mb-6 overflow-hidden rounded-xl border bg-white">

        <div class="border-b p-5">
            <h2 class="text-xl font-bold text-gray-900">Ordered Products</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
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
                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-900">
                                    {{ $item->product_name }}
                                </p>

                                @if ($item->variation)
                                    <p class="mt-1 text-gray-500">
                                        {{ $item->variation }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-600">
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

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        {{-- Shipping Information --}}
        <div class="rounded-xl border bg-white p-6">
            <h2 class="mb-5 text-lg font-bold text-gray-900">
                Shipping Information
            </h2>

            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-500">Customer Name</p>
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

                @if ($order->customer_note)
                    <div>
                        <p class="text-gray-500">Order Note</p>
                        <p class="font-semibold">{{ $order->customer_note }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="rounded-xl border bg-white p-6">
            <h2 class="mb-5 text-lg font-bold text-gray-900">
                Order Summary
            </h2>

            <div class="space-y-4 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-semibold">
                        ৳{{ number_format($order->subtotal, 2) }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Shipping Charge</span>
                    <span class="font-semibold">
                        ৳{{ number_format($order->shipping_charge, 2) }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Discount</span>
                    <span class="font-semibold">
                        - ৳{{ number_format($order->discount, 2) }}
                    </span>
                </div>

                <div class="flex justify-between border-t pt-4 text-lg">
                    <span class="font-bold">Grand Total</span>
                    <span class="font-bold text-red-600">
                        ৳{{ number_format($order->total, 2) }}
                    </span>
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

</div>
@endsection
