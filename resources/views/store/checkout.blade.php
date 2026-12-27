@extends('layouts.store')

@section('title', 'Checkout')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">

    <h1 class="mb-8 text-3xl font-bold text-gray-900">
        Checkout
    </h1>

    @if ($errors->any())
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
        <ul class="list-inside list-disc">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

        {{-- Customer Information --}}
        <div class="lg:col-span-2">
            <form action="{{ route('checkout.place') }}"
                method="POST"
                class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                @csrf

                <h2 class="mb-6 text-xl font-bold text-gray-900">
                    Shipping Information
                </h2>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Full Name *
                    </label>
                    <input type="text"
                        name="customer_name"
                        value="{{ old('customer_name', $customer?->name) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Phone Number *
                    </label>
                    <input type="text"
                        name="phone"
                        value="{{ old('phone', $customer?->phone) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Email Address
                    </label>
                    <input type="email"
                        name="email"
                        value="{{ old('email', $customer?->email) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Shipping Address *
                    </label>
                    <textarea name="shipping_address"
                        rows="4"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none"
                        placeholder="House, Road, Area, City">{{ old('shipping_address') }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Order Note (Optional)
                    </label>
                    <textarea name="customer_note"
                        rows="3"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none"
                        placeholder="Any special instructions?">{{ old('customer_note') }}</textarea>
                </div>

                <div class="mb-6 rounded-lg bg-gray-50 p-4">
                    <h3 class="font-semibold text-gray-900">
                        Payment Method
                    </h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Cash on Delivery (COD)
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        Pay when your order is delivered.
                    </p>
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-red-600 px-6 py-3 font-semibold text-white hover:bg-red-700">
                    Place Order
                </button>

            </form>
        </div>

        {{-- Order Summary --}}
        <div>
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h2 class="mb-5 text-xl font-bold text-gray-900">
                    Your Order
                </h2>

                <div class="space-y-4">
                    @foreach ($cart as $item)
                    <div class="flex justify-between gap-4 border-b border-gray-100 pb-4">

                        <div>
                            <p class="font-medium text-gray-900">
                                {{ $item['name'] }}
                            </p>

                            @if (!empty($item['variation']))
                            <p class="text-sm text-gray-500">
                                {{ $item['variation'] }}
                            </p>
                            @endif

                            <p class="text-sm text-gray-500">
                                Quantity: {{ $item['quantity'] }}
                            </p>
                        </div>

                        <p class="whitespace-nowrap font-semibold text-gray-900">
                            ৳{{ number_format($item['price'] * $item['quantity'], 2) }}
                        </p>

                    </div>
                    @endforeach
                </div>

                <div class="mt-5 space-y-3">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>৳{{ number_format($subtotal, 2) }}</span>
                    </div>

                    <div class="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span>৳0.00</span>
                    </div>

                    <div class="flex justify-between border-t border-gray-200 pt-4 text-lg font-bold text-gray-900">
                        <span>Total</span>
                        <span>৳{{ number_format($subtotal, 2) }}</span>
                    </div>
                </div>

                <a href="{{ route('cart.index') }}"
                    class="mt-6 block text-center text-sm font-medium text-red-600 hover:text-red-700">
                    ← Back to Cart
                </a>

            </div>
        </div>

    </div>
</div>
@endsection