@extends('layouts.store')

@section('title', 'Shopping Cart')

@section('content')

<div class="mx-auto max-w-7xl px-4 py-8">

    <h1 class="mb-8 text-3xl font-bold">Shopping Cart</h1>

    @if(count($cart))

    <div class="grid gap-8 lg:grid-cols-3">

        {{-- Cart Items --}}
        <div class="space-y-4 lg:col-span-2">

            @foreach($cart as $key => $item)

            <div class="flex flex-col gap-4 rounded-xl border bg-white p-4 sm:flex-row">

                {{-- Image --}}
                <div class="flex h-28 w-full items-center justify-center bg-gray-50 sm:w-28">
                    @if($item['image'])
                    <img
                        src="{{ Storage::url($item['image']) }}"
                        alt="{{ $item['name'] }}"
                        class="h-full w-full object-contain">
                    @else
                    <span class="text-sm text-gray-400">No Image</span>
                    @endif
                </div>

                {{-- Information --}}
                <div class="flex-1">

                    <h3 class="font-semibold">
                        {{ $item['name'] }}
                    </h3>

                    @if($item['variation'])
                    <p class="mt-1 text-sm text-gray-500">
                        Variation: {{ $item['variation'] }}
                    </p>
                    @endif

                    <p class="mt-1 text-sm text-gray-500">
                        SKU: {{ $item['sku'] }}
                    </p>

                    <p class="mt-2 font-bold text-red-600">
                        ৳{{ number_format($item['price'], 2) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Available stock: {{ $item['stock'] }}
                    </p>

                    {{-- Update Quantity --}}
                    <form
                        action="{{ route('cart.update', $key) }}"
                        method="POST"
                        class="mt-3 flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')

                        <input
                            type="number"
                            name="quantity"
                            value="{{ $item['quantity'] }}"
                            min="1"
                            max="{{ $item['stock'] }}"
                            class="w-20 rounded-lg border px-3 py-2">

                        <button
                            type="submit"
                            class="rounded-lg bg-black px-4 py-2 text-sm text-white hover:bg-gray-800">
                            Update
                        </button>
                    </form>

                    {{-- Remove --}}
                    <form
                        action="{{ route('cart.remove', $key) }}"
                        method="POST"
                        class="mt-2"
                        onsubmit="return confirm('Remove this product from cart?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="text-sm text-red-600 hover:underline">
                            Remove
                        </button>
                    </form>

                </div>

                {{-- Item Total --}}
                <div class="font-bold sm:text-right">
                    ৳{{ number_format($item['price'] * $item['quantity'], 2) }}
                </div>

            </div>

            @endforeach

            {{-- Clear Cart --}}
            <form
                action="{{ route('cart.clear') }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to clear your cart?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">
                    Clear Cart
                </button>
            </form>

        </div>

        {{-- Order Summary --}}
        <div class="h-fit rounded-xl border bg-white p-6">

            <h2 class="mb-5 text-xl font-bold">Order Summary</h2>

            <div class="flex justify-between border-b pb-4">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-semibold">
                    ৳{{ number_format($subtotal, 2) }}
                </span>
            </div>

            <div class="flex justify-between py-4">
                <span class="text-lg font-bold">Total</span>
                <span class="text-xl font-bold text-red-600">
                    ৳{{ number_format($subtotal, 2) }}
                </span>
            </div>

            <a
                href="{{ route('shop') }}"
                class="mt-3 block rounded-lg border px-4 py-3 text-center font-semibold hover:bg-gray-50">
                Continue Shopping
            </a>

            <a href="{{ route('checkout.index') }}"
                class="mt-4 block w-full rounded-lg bg-red-600 px-6 py-3 text-center font-semibold text-white hover:bg-red-700">
                Proceed to Checkout
            </a>

            <p class="mt-3 text-center text-xs text-gray-500">
                Checkout will be available in the next module.
            </p>

        </div>

    </div>

    @else

    <div class="rounded-xl border bg-white px-6 py-16 text-center">

        <h2 class="text-2xl font-bold">Your Cart is Empty</h2>

        <p class="mt-2 text-gray-500">
            You haven't added any products to your cart yet.
        </p>

        <a
            href="{{ route('shop') }}"
            class="mt-6 inline-block rounded-lg bg-red-600 px-6 py-3 font-semibold text-white hover:bg-red-700">
            Start Shopping
        </a>

    </div>

    @endif

</div>

@endsection