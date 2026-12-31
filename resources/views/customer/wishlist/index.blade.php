@extends('layouts.guest')

@section('title', 'My Wishlist')

@section('content')
<div class="min-h-screen bg-gray-50 py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8">
            <a href="{{ url('/my-account') }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-red-600">
                ← Back to My Account
            </a>

            <h1 class="text-3xl font-bold text-gray-900">My Wishlist</h1>
            <p class="mt-2 text-sm text-gray-500">
                Your saved products are listed here.
            </p>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Wishlist Products --}}
        @if($wishlists->count())

            <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4">

                @foreach($wishlists as $wishlist)
                    @php
                        $product = $wishlist->product;
                    @endphp

                    @if($product)
                        <div class="flex min-w-0 flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">

                            {{-- Product Image --}}
                            <a href="{{ route('products.show', $product->slug) }}"
                               class="block aspect-square w-full overflow-hidden bg-gray-50">

                                @if($product->image)
                                    <img
                                        src="{{ Storage::url($product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="h-full w-full object-contain p-3 transition duration-300 hover:scale-105"
                                    >
                                @else
                                    <div class="flex h-full items-center justify-center text-sm text-gray-400">
                                        No Image
                                    </div>
                                @endif
                            </a>

                            {{-- Product Information --}}
                            <div class="flex flex-1 flex-col p-3 sm:p-4">

                                <div class="mb-1 min-h-5">
                                    @if($product->brand)
                                        <p class="truncate text-xs font-medium text-red-600">
                                            {{ $product->brand->name }}
                                        </p>
                                    @elseif($product->category)
                                        <p class="truncate text-xs text-gray-500">
                                            {{ $product->category->name }}
                                        </p>
                                    @endif
                                </div>

                                <a href="{{ route('products.show', $product->slug) }}"
                                   class="line-clamp-2 min-h-10 text-sm font-semibold leading-5 text-gray-900 hover:text-red-600 sm:text-base">
                                    {{ $product->name }}
                                </a>

                                {{-- Price --}}
                                <div class="mt-3 flex min-h-7 flex-wrap items-center gap-x-2 gap-y-1">
                                    <span class="font-bold text-red-600">
                                        ৳{{ number_format((float) $product->effective_price, 2) }}
                                    </span>

                                    @if($product->discount_price && $product->discount_price < $product->price)
                                        <span class="text-xs text-gray-400 line-through">
                                            ৳{{ number_format((float) $product->price, 2) }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Stock Status --}}
                                <div class="mt-2">
                                    @if($product->stock_quantity > 0)
                                        <span class="text-xs font-medium text-green-600">
                                            In Stock
                                        </span>
                                    @else
                                        <span class="text-xs font-medium text-red-600">
                                            Out of Stock
                                        </span>
                                    @endif
                                </div>

                                {{-- Actions --}}
                                <div class="mt-auto pt-4">

                                    @if($product->stock_quantity > 0)
                                        <form action="{{ route('customer.wishlist.add-to-cart', $wishlist) }}"
                                              method="POST">
                                            @csrf

                                            <button type="submit"
                                                    class="w-full rounded-lg bg-red-600 px-3 py-2.5 text-xs font-semibold text-white transition hover:bg-red-700 sm:text-sm">
                                                Add to Cart
                                            </button>
                                        </form>
                                    @else
                                        <button disabled
                                                class="w-full cursor-not-allowed rounded-lg bg-gray-300 px-3 py-2.5 text-xs font-semibold text-gray-500 sm:text-sm">
                                            Out of Stock
                                        </button>
                                    @endif

                                    <form action="{{ route('customer.wishlist.destroy', $wishlist) }}"
                                          method="POST"
                                          class="mt-2"
                                          onsubmit="return confirm('Remove this product from wishlist?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-600 transition hover:border-red-500 hover:bg-red-50 hover:text-red-600 sm:text-sm">
                                            Remove
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $wishlists->links() }}
            </div>

        @else

            {{-- Empty Wishlist --}}
            <div class="rounded-xl border border-gray-200 bg-white px-6 py-16 text-center">
                <div class="mb-4 text-6xl">♡</div>

                <h2 class="text-xl font-bold text-gray-900">
                    Your Wishlist is Empty
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Save your favourite products here for later.
                </p>

                <a href="{{ route('shop') }}"
                   class="mt-6 inline-block rounded-lg bg-red-600 px-6 py-3 text-sm font-semibold text-white hover:bg-red-700">
                    Explore Products
                </a>
            </div>

        @endif

    </div>
</div>
@endsection
