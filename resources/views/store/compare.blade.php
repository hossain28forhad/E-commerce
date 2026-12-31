@extends('layouts.store')

@section('title', 'Compare Products')

@section('content')
<div class="min-h-screen bg-gray-50 py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Compare Products
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Compare product features, prices and ratings.
                </p>
            </div>

            @if($products->isNotEmpty())
                <form action="{{ route('compare.clear') }}" method="POST"
                      onsubmit="return confirm('Clear all compared products?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="rounded-lg border border-red-200 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                        Clear Comparison
                    </button>
                </form>
            @endif
        </div>

        {{-- Flash Messages --}}
        @foreach(['success', 'error', 'info'] as $message)
            @if(session($message))
                <div class="mb-5 rounded-lg border px-4 py-3 text-sm
                    {{ $message === 'success' ? 'border-green-200 bg-green-50 text-green-700' : '' }}
                    {{ $message === 'error' ? 'border-red-200 bg-red-50 text-red-700' : '' }}
                    {{ $message === 'info' ? 'border-blue-200 bg-blue-50 text-blue-700' : '' }}">
                    {{ session($message) }}
                </div>
            @endif
        @endforeach

        @if($products->isEmpty())
            {{-- Empty State --}}
            <div class="rounded-xl border border-gray-200 bg-white px-6 py-16 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-100">
                    <svg class="h-8 w-8 text-gray-400" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M9 17v-2a4 4 0 014-4h2m-2-2l2 2-2 2M5 7h14M5 12h4m-4 5h4"/>
                    </svg>
                </div>

                <h2 class="text-lg font-semibold text-gray-900">
                    No Products to Compare
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Add products to your comparison list to compare them here.
                </p>

                <a href="{{ url('/shop') }}"
                   class="mt-6 inline-flex rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                    Browse Products
                </a>
            </div>
        @else

            {{-- Comparison Table --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] border-collapse text-sm">

                        <tbody>
                            {{-- Product Images and Names --}}
                            <tr class="border-b border-gray-200">
                                <th class="w-48 bg-gray-50 p-4 text-left font-semibold text-gray-700">
                                    Product
                                </th>

                                @foreach($products as $product)
                                    <td class="min-w-[220px] border-l border-gray-200 p-5 align-top">
                                        <div class="text-center">

                                            @if($product->image)
                                                <img
                                                    src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                                    alt="{{ $product->name }}"
                                                    class="mx-auto h-36 w-36 rounded-lg object-contain"
                                                >
                                            @else
                                                <div class="mx-auto flex h-36 w-36 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-400">
                                                    No Image
                                                </div>
                                            @endif

                                            <h3 class="mt-4 font-semibold text-gray-900">
                                                {{ $product->name }}
                                            </h3>

                                            <form action="{{ route('compare.destroy', $product) }}"
                                                  method="POST"
                                                  class="mt-3">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-xs font-medium text-red-600 hover:text-red-700">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endforeach
                            </tr>

                            {{-- Price --}}
                            <tr class="border-b border-gray-200">
                                <th class="bg-gray-50 p-4 text-left font-semibold text-gray-700">
                                    Price
                                </th>

                                @foreach($products as $product)
                                    <td class="border-l border-gray-200 p-4 text-center">
                                        <span class="text-lg font-bold text-red-600">
                                            ৳{{ number_format((float) $product->effective_price, 2) }}
                                        </span>

                                        @if($product->discount_price !== null &&
                                            $product->discount_price < $product->price)
                                            <span class="mt-1 block text-xs text-gray-400 line-through">
                                                ৳{{ number_format((float) $product->price, 2) }}
                                            </span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>

                            {{-- Brand --}}
                            <tr class="border-b border-gray-200">
                                <th class="bg-gray-50 p-4 text-left font-semibold text-gray-700">
                                    Brand
                                </th>

                                @foreach($products as $product)
                                    <td class="border-l border-gray-200 p-4 text-center text-gray-600">
                                        {{ $product->brand?->name ?? 'N/A' }}
                                    </td>
                                @endforeach
                            </tr>

                            {{-- Category --}}
                            <tr class="border-b border-gray-200">
                                <th class="bg-gray-50 p-4 text-left font-semibold text-gray-700">
                                    Category
                                </th>

                                @foreach($products as $product)
                                    <td class="border-l border-gray-200 p-4 text-center text-gray-600">
                                        {{ $product->category?->name ?? 'N/A' }}
                                    </td>
                                @endforeach
                            </tr>

                            {{-- SKU --}}
                            <tr class="border-b border-gray-200">
                                <th class="bg-gray-50 p-4 text-left font-semibold text-gray-700">
                                    SKU
                                </th>

                                @foreach($products as $product)
                                    <td class="border-l border-gray-200 p-4 text-center text-gray-600">
                                        {{ $product->sku ?? 'N/A' }}
                                    </td>
                                @endforeach
                            </tr>

                            {{-- Stock --}}
                            <tr class="border-b border-gray-200">
                                <th class="bg-gray-50 p-4 text-left font-semibold text-gray-700">
                                    Availability
                                </th>

                                @foreach($products as $product)
                                    <td class="border-l border-gray-200 p-4 text-center">
                                        @if($product->stock_quantity > 0)
                                            <span class="font-medium text-green-600">
                                                In Stock ({{ $product->stock_quantity }})
                                            </span>
                                        @else
                                            <span class="font-medium text-red-600">
                                                Out of Stock
                                            </span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>

                            {{-- Rating --}}
                            <tr class="border-b border-gray-200">
                                <th class="bg-gray-50 p-4 text-left font-semibold text-gray-700">
                                    Rating
                                </th>

                                @foreach($products as $product)
                                    @php
                                        $averageRating = $product->reviews->avg('rating');
                                        $reviewCount = $product->reviews->count();
                                    @endphp

                                    <td class="border-l border-gray-200 p-4 text-center">
                                        @if($reviewCount > 0)
                                            <span class="font-semibold text-gray-900">
                                                {{ number_format($averageRating, 1) }}/5
                                            </span>
                                            <span class="mt-1 block text-xs text-gray-500">
                                                ({{ $reviewCount }} reviews)
                                            </span>
                                        @else
                                            <span class="text-gray-400">No reviews</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>

                            {{-- Short Description --}}
                            <tr class="border-b border-gray-200">
                                <th class="bg-gray-50 p-4 text-left font-semibold text-gray-700">
                                    Short Description
                                </th>

                                @foreach($products as $product)
                                    <td class="border-l border-gray-200 p-4 text-gray-600">
                                        {{ $product->short_description ?: 'N/A' }}
                                    </td>
                                @endforeach
                            </tr>

                            {{-- Description --}}
                            <tr class="border-b border-gray-200">
                                <th class="bg-gray-50 p-4 text-left font-semibold text-gray-700">
                                    Description
                                </th>

                                @foreach($products as $product)
                                    <td class="border-l border-gray-200 p-4 text-gray-600">
                                        {{ $product->description ?: 'N/A' }}
                                    </td>
                                @endforeach
                            </tr>

                            {{-- Action --}}
                            <tr>
                                <th class="bg-gray-50 p-4 text-left font-semibold text-gray-700">
                                    Action
                                </th>

                                @foreach($products as $product)
                                    <td class="border-l border-gray-200 p-4 text-center">
                                        <a href="{{ route('products.show', $product->slug) }}"
                                           class="inline-flex rounded-lg bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700">
                                            View Product
                                        </a>
                                    </td>
                                @endforeach
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

            <p class="mt-4 text-xs text-gray-500">
                You can compare up to 4 products at a time.
            </p>
        @endif

    </div>
</div>
@endsection