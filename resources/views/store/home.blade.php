
@extends('layouts.store')

@section('title', 'Home')

@section('content')

{{-- Hero Section --}}
<section class="bg-gray-950">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-28">

        <div>
            <span class="inline-flex rounded-full bg-red-600/10 px-4 py-2 text-sm font-semibold text-red-400">
                Welcome to ECOMMERCE
            </span>

            <h1 class="mt-6 text-4xl font-extrabold leading-tight text-white sm:text-5xl lg:text-6xl">
                Discover Your
                <span class="text-red-500">Perfect</span>
                Shopping Experience.
            </h1>

            <p class="mt-6 max-w-xl text-base leading-7 text-gray-400">
                Explore our latest products, discover amazing collections and enjoy shopping from the comfort of your home.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('shop') }}"
                    class="rounded-xl bg-red-600 px-7 py-3.5 font-bold text-white transition hover:bg-red-700">
                    Shop Now →
                </a>

                <a href="#featured"
                    class="rounded-xl border border-white/20 px-7 py-3.5 font-bold text-white transition hover:bg-white/10">
                    Explore Products
                </a>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -inset-5 rounded-full bg-red-600/20 blur-3xl"></div>

            <div class="relative flex min-h-80 items-center justify-center rounded-3xl border border-white/10 bg-white/5 p-10 text-center backdrop-blur">
                <div>
                    <div class="text-7xl">🛍️</div>
                    <h2 class="mt-6 text-2xl font-bold text-white">Your Shopping Destination</h2>
                    <p class="mt-3 text-sm text-gray-400">Discover products you will love.</p>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- Categories --}}
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">

    <div class="mb-8 flex items-end justify-between">
        <div>
            <span class="text-sm font-bold uppercase tracking-wider text-red-600">Collections</span>
            <h2 class="mt-2 text-3xl font-extrabold text-gray-900">Shop by Category</h2>
        </div>

        <a href="{{ route('shop') }}" class="text-sm font-bold text-red-600 hover:text-red-700">
            View All →
        </a>
    </div>

    @if($categories->isNotEmpty())
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">

            @foreach($categories as $category)
                <a href="{{ route('shop', ['category' => $category->slug]) }}"
                    class="group rounded-2xl border border-gray-200 bg-white p-6 transition hover:-translate-y-1 hover:border-red-300 hover:shadow-lg">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-2xl transition group-hover:bg-red-600">
                        <span class="transition group-hover:scale-110">▦</span>
                    </div>

                    <h3 class="mt-5 font-bold text-gray-900 group-hover:text-red-600">
                        {{ $category->name }}
                    </h3>

                    <p class="mt-1 text-xs text-gray-500">
                        {{ $category->products_count }} products
                    </p>
                </a>
            @endforeach

        </div>
    @else
        <p class="rounded-xl border border-gray-200 bg-gray-50 p-8 text-center text-gray-500">
            No categories available yet.
        </p>
    @endif

</section>

{{-- Featured Products --}}
<section id="featured" class="bg-gray-50 py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-8">
            <span class="text-sm font-bold uppercase tracking-wider text-red-600">Handpicked for you</span>
            <h2 class="mt-2 text-3xl font-extrabold text-gray-900">Featured Products</h2>
        </div>

        @if($featuredProducts->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

                @foreach($featuredProducts as $product)
                    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">

                        <a href="{{ route('products.show', $product->slug) }}"
                            class="relative block aspect-square overflow-hidden bg-gray-100">

                            @if($product->image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="h-full w-full object-cover transition duration-500 hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center text-5xl text-gray-300">▧</div>
                            @endif

                            @if($product->discount_price && $product->discount_price < $product->price)
                                <span class="absolute left-3 top-3 rounded-full bg-red-600 px-3 py-1 text-xs font-bold text-white">
                                    SALE
                                </span>
                            @endif
                        </a>

                        <div class="p-5">
                            <p class="text-xs font-medium text-gray-500">
                                {{ $product->category?->name }}
                            </p>

                            <a href="{{ route('products.show', $product->slug) }}">
                                <h3 class="mt-2 font-bold text-gray-900 hover:text-red-600">
                                    {{ $product->name }}
                                </h3>
                            </a>

                            <div class="mt-3 flex items-center gap-2">
                                <span class="text-lg font-extrabold text-red-600">
                                    ৳{{ number_format((float) $product->effective_price, 2) }}
                                </span>

                                @if($product->discount_price && $product->discount_price < $product->price)
                                    <span class="text-sm text-gray-400 line-through">
                                        ৳{{ number_format((float) $product->price, 2) }}
                                    </span>
                                @endif
                            </div>

                            <a href="{{ route('products.show', $product->slug) }}"
                                class="mt-4 block rounded-lg border border-gray-200 py-2.5 text-center text-sm font-bold text-gray-900 transition hover:border-red-600 hover:bg-red-600 hover:text-white">
                                View Details
                            </a>
                        </div>
                    </div>
                @endforeach

            </div>
        @else
            <p class="rounded-xl border border-gray-200 bg-white p-8 text-center text-gray-500">
                No featured products available.
            </p>
        @endif

    </div>
</section>

{{-- Latest Products --}}
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">

    <div class="mb-8 flex items-end justify-between">
        <div>
            <span class="text-sm font-bold uppercase tracking-wider text-red-600">New Arrivals</span>
            <h2 class="mt-2 text-3xl font-extrabold text-gray-900">Latest Products</h2>
        </div>

        <a href="{{ route('shop') }}" class="text-sm font-bold text-red-600 hover:text-red-700">
            View All →
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

        @forelse($latestProducts as $product)
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">

                <a href="{{ route('products.show', $product->slug) }}"
                    class="block aspect-square overflow-hidden bg-gray-100">

                    @if($product->image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-cover transition duration-500 hover:scale-105">
                    @else
                        <div class="flex h-full items-center justify-center text-5xl text-gray-300">▧</div>
                    @endif
                </a>

                <div class="p-5">
                    <p class="text-xs text-gray-500">{{ $product->category?->name }}</p>

                    <h3 class="mt-2 font-bold text-gray-900">
                        {{ $product->name }}
                    </h3>

                    <p class="mt-3 text-lg font-extrabold text-red-600">
                        ৳{{ number_format((float) $product->effective_price, 2) }}
                    </p>

                    <a href="{{ route('products.show', $product->slug) }}"
                        class="mt-4 block rounded-lg bg-gray-900 py-2.5 text-center text-sm font-bold text-white transition hover:bg-red-600">
                        View Details
                    </a>
                </div>
            </div>
        @empty
            <p class="col-span-full rounded-xl border border-gray-200 bg-gray-50 p-8 text-center text-gray-500">
                No products available yet.
            </p>
        @endforelse

    </div>

</section>

{{-- Call to Action --}}
<section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
    <div class="rounded-2xl bg-red-600 px-6 py-12 text-center sm:px-12">
        <h2 class="text-3xl font-extrabold text-white">Ready to Start Shopping?</h2>
        <p class="mt-3 text-red-100">Explore our complete collection of products.</p>

        <a href="{{ route('shop') }}"
            class="mt-7 inline-flex rounded-xl bg-white px-7 py-3 font-bold text-red-600 transition hover:bg-gray-100">
            Explore Shop →
        </a>
    </div>
</section>

@endsection
