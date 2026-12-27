@extends('layouts.store')

@section('title', 'Order Successful')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-16">

    <div class="rounded-2xl border border-gray-200 bg-white p-8 text-center shadow-sm">

        <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-green-100">
            <svg class="h-10 w-10 text-green-600" fill="none"
                 stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="mb-3 text-3xl font-bold text-gray-900">
            Order Placed Successfully!
        </h1>

        <p class="mb-8 text-gray-600">
            Thank you for your order. We will contact you soon.
        </p>

        <div class="mb-8 rounded-xl bg-gray-50 p-6 text-left">
            <h2 class="mb-4 text-lg font-bold text-gray-900">
                Order Information
            </h2>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Order Number</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Customer</span>
                    <strong>{{ $order->customer_name }}</strong>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Phone</span>
                    <strong>{{ $order->phone }}</strong>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Payment Method</span>
                    <strong>Cash on Delivery</strong>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Order Status</span>
                    <strong class="text-yellow-600">
                        {{ ucfirst($order->order_status) }}
                    </strong>
                </div>

                <div class="flex justify-between gap-3 border-t pt-4 text-base">
                    <span class="font-semibold">Total Amount</span>
                    <strong class="text-red-600">
                        ৳{{ number_format($order->total, 2) }}
                    </strong>
                </div>
            </div>
        </div>

        <div class="mb-8 text-left">
            <h2 class="mb-4 text-lg font-bold text-gray-900">
                Ordered Products
            </h2>

            @foreach ($order->items as $item)
                <div class="flex justify-between gap-4 border-b py-3">
                    <div>
                        <p class="font-medium text-gray-900">
                            {{ $item->product_name }}
                        </p>

                        @if ($item->variation)
                            <p class="text-sm text-gray-500">
                                {{ $item->variation }}
                            </p>
                        @endif

                        <p class="text-sm text-gray-500">
                            Quantity: {{ $item->quantity }}
                        </p>
                    </div>

                    <p class="whitespace-nowrap font-semibold">
                        ৳{{ number_format($item->total, 2) }}
                    </p>
                </div>
            @endforeach
        </div>

        <a href="{{ route('shop') }}"
           class="inline-block rounded-lg bg-red-600 px-8 py-3 font-semibold text-white hover:bg-red-700">
            Continue Shopping
        </a>

    </div>
</div>
@endsection
