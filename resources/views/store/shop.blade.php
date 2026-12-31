@extends('layouts.store')

@section('title', 'Shop')

@section('content')

<div class="mx-auto max-w-7xl px-4 py-8">

    <h1 class="mb-2 text-3xl font-bold">Shop</h1>
    <p class="mb-8 text-gray-500">Browse our products and find what you need.</p>

    {{-- Filters --}}
    <form action="{{ route('shop') }}" method="GET"
          class="mb-8 grid gap-4 rounded-xl border bg-white p-5 md:grid-cols-3 lg:grid-cols-6">

        <div class="lg:col-span-2">
            <label class="mb-1 block text-sm font-semibold">Search</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search products..."
                   class="w-full rounded-lg border px-3 py-2">
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Category</label>
            <select name="category" class="w-full rounded-lg border px-3 py-2">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}"
                        @selected(request('category') == $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Brand</label>
            <select name="brand" class="w-full rounded-lg border px-3 py-2">
                <option value="">All Brands</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->slug }}"
                        @selected(request('brand') == $brand->slug)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Min Price</label>
            <input type="number" name="min_price" min="0" step="0.01"
                   value="{{ request('min_price') }}"
                   placeholder="Minimum"
                   class="w-full rounded-lg border px-3 py-2">
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Max Price</label>
            <input type="number" name="max_price" min="0" step="0.01"
                   value="{{ request('max_price') }}"
                   placeholder="Maximum"
                   class="w-full rounded-lg border px-3 py-2">
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Sort By</label>
            <select name="sort" class="w-full rounded-lg border px-3 py-2">
                <option value="latest" @selected(request('sort', 'latest') == 'latest')>Latest</option>
                <option value="price_low" @selected(request('sort') == 'price_low')>Price: Low to High</option>
                <option value="price_high" @selected(request('sort') == 'price_high')>Price: High to Low</option>
                <option value="name" @selected(request('sort') == 'name')>Name</option>
            </select>
        </div>

        <div class="flex items-end gap-2 md:col-span-3 lg:col-span-6">
            <button type="submit"
                    class="rounded-lg bg-red-600 px-6 py-2 font-semibold text-white hover:bg-red-700">
                Apply Filters
            </button>

            <a href="{{ route('shop') }}"
               class="rounded-lg border px-6 py-2 font-semibold hover:bg-gray-50">
                Reset
            </a>
        </div>
    </form>

    {{-- Product Count --}}
    <div class="mb-5">
        <p class="text-sm text-gray-600">
            Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}
            of {{ $products->total() }} products
        </p>
    </div>

    {{-- Products --}}
    @if($products->count())

        <div class="grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-4">

            @foreach($products as $product)

                <div class="overflow-hidden rounded-xl border bg-white">

                    <a href="{{ route('products.show', $product->slug) }}">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="h-52 w-full object-contain p-3">
                        @else
                            <div class="flex h-52 items-center justify-center bg-gray-100 text-gray-400">
                                No Image
                            </div>
                        @endif
                    </a>

                    <div class="p-4">

                        <p class="mb-1 text-xs text-gray-500">
                            {{ $product->category->name }}
                        </p>

                        @if($product->brand)
                            <p class="mb-1 text-xs font-medium text-red-600">
                                {{ $product->brand->name }}
                            </p>
                        @endif

                        <a href="{{ route('products.show', $product->slug) }}"
                           class="font-semibold hover:text-red-600">
                            {{ $product->name }}
                        </a>

                        <div class="mt-3">
                            @if($product->discount_price && $product->discount_price < $product->price)
                                <span class="font-bold text-red-600">
                                    ৳{{ number_format((float) $product->discount_price, 2) }}
                                </span>
                                <span class="ml-1 text-sm text-gray-400 line-through">
                                    ৳{{ number_format((float) $product->price, 2) }}
                                </span>
                            @else
                                <span class="font-bold text-red-600">
                                    ৳{{ number_format((float) $product->price, 2) }}
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('products.show', $product->slug) }}"
                           class="mt-4 block rounded-lg bg-black px-4 py-2 text-center text-sm font-semibold text-white hover:bg-gray-800">
                            View Details
                        </a>

                        {{-- Add to Wishlist --}}
                        @auth
                            @if(auth()->user()->role === 'customer')
                                <form action="{{ route('customer.wishlist.store', $product->id) }}"
                                      method="POST" class="mt-2">
                                    @csrf

                                    <button type="submit"
                                            class="w-full rounded-lg border border-pink-500 px-4 py-2 text-sm font-semibold text-pink-600 transition hover:bg-pink-50">
                                        ♡ Add to Wishlist
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="mt-2 block rounded-lg border border-pink-500 px-4 py-2 text-center text-sm font-semibold text-pink-600 hover:bg-pink-50">
                                ♡ Login to Wishlist
                            </a>
                        @endauth

                    </div>
                </div>

            @endforeach

        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $products->links() }}
        </div>

    @else

        <div class="rounded-xl border bg-white py-16 text-center">
            <h2 class="text-xl font-semibold">No Products Found</h2>
            <p class="mt-2 text-gray-500">Try changing your search or filters.</p>

            <a href="{{ route('shop') }}"
               class="mt-5 inline-block rounded-lg bg-red-600 px-6 py-2 text-white">
                View All Products
            </a>
        </div>

    @endif

</div>

@endsection
