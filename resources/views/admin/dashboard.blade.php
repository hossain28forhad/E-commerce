@extends('layouts.admin')

@section('page_title', 'Dashboard')
@section('content_width', 'max-w-7xl')

@section('content')

<div class="space-y-8">

    {{-- Welcome Header --}}
    <div class="relative overflow-hidden rounded-2xl bg-gray-900 px-6 py-8 shadow-lg sm:px-9">
        <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full bg-red-600/20 blur-3xl"></div>

        <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
            <div>
                <span class="inline-flex rounded-full border border-red-400/30 bg-red-500/10 px-3 py-1.5 text-xs font-semibold tracking-wider text-red-400">
                    ADMIN CONTROL PANEL
                </span>

                <h1 class="mt-4 text-3xl font-bold text-white sm:text-4xl">
                    Welcome back, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-3 text-sm text-gray-400">
                    Manage your store and monitor your business from one place.
                </p>
            </div>

            <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 p-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-600 text-lg font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <p class="font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="mt-1 text-xs text-gray-400">Administrator</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Overview Heading --}}
    <div>
        <h2 class="text-xl font-bold text-gray-900">Store Overview</h2>
        <p class="mt-1 text-sm text-gray-500">Live statistics from your store database.</p>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Products --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <span class="text-xs font-medium text-gray-400">Products</span>
            </div>

            <p class="mt-5 text-3xl font-bold text-gray-900">{{ number_format($totalProducts) }}</p>
            <p class="mt-1 text-sm text-gray-500">Total products</p>

            <a href="{{ route('admin.products.index') }}"
                class="mt-4 inline-flex text-sm font-semibold text-red-600 hover:text-red-700">
                Manage Products →
            </a>
        </div>

        {{-- Categories --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 6h7v7H4zM15 6h5v5h-5zM15 15h5v5h-5zM4 17h7v3H4z" />
                    </svg>
                </div>
                <span class="text-xs font-medium text-gray-400">Categories</span>
            </div>

            <p class="mt-5 text-3xl font-bold text-gray-900">{{ number_format($totalCategories) }}</p>
            <p class="mt-1 text-sm text-gray-500">Total categories</p>

            <a href="{{ route('admin.categories.index') }}"
                class="mt-4 inline-flex text-sm font-semibold text-red-600 hover:text-red-700">
                Manage Categories →
            </a>
        </div>

        {{-- Customers --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M17 20H7m10 0v-2a5 5 0 00-10 0v2m10 0h5v-2a4 4 0 00-5.9-3.5M7 20H2v-2a4 4 0 015.9-3.5M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <span class="text-xs font-medium text-gray-400">Customers</span>
            </div>

            <p class="mt-5 text-3xl font-bold text-gray-900">{{ number_format($totalCustomers) }}</p>
            <p class="mt-1 text-sm text-gray-500">Registered customers</p>
            <span class="mt-4 inline-flex text-sm text-gray-400">Customer management coming soon</span>
        </div>

        {{-- Stock --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 7h16M4 7l2 13h12l2-13M9 7V4h6v3m-6 5h6" />
                    </svg>
                </div>
                <span class="text-xs font-medium text-gray-400">Inventory</span>
            </div>

            <p class="mt-5 text-3xl font-bold text-gray-900">{{ number_format($totalStock) }}</p>
            <p class="mt-1 text-sm text-gray-500">Total stock units</p>
            <p class="mt-4 text-sm font-semibold {{ $lowStockProducts > 0 ? 'text-red-600' : 'text-green-600' }}">
                {{ number_format($lowStockProducts) }} low-stock products
            </p>
        </div>

    </div>

    {{-- Inventory Alerts --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- Low Stock Products --}}
        <div class="overflow-hidden rounded-2xl border border-orange-200 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-orange-100 bg-orange-50 px-6 py-5">
                <div>
                    <h2 class="text-lg font-bold text-orange-900">
                        Low Stock Products
                    </h2>
                    <p class="mt-1 text-sm text-orange-700">
                        Stock quantity is {{ $threshold }} or below.
                    </p>
                </div>

                <span class="rounded-full bg-orange-100 px-3 py-1 text-sm font-bold text-orange-700">
                    {{ number_format($lowStockProducts) }}
                </span>
            </div>

            <div class="divide-y divide-gray-100">

                @forelse($lowStockList as $product)
                <div class="flex items-center justify-between gap-4 px-6 py-4">

                    <div class="flex min-w-0 items-center gap-3">
                        @if($product->image)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                            alt="{{ $product->name }}"
                            class="h-11 w-11 rounded-lg border border-gray-200 object-cover">
                        @else
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-gray-100 text-gray-400">
                            <span class="text-lg">📦</span>
                        </div>
                        @endif

                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-gray-900">
                                {{ $product->name }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                SKU: {{ $product->sku }}
                            </p>
                        </div>
                    </div>

                    <div class="shrink-0 text-right">
                        <p class="text-lg font-bold text-orange-600">
                            {{ number_format($product->stock_quantity) }}
                        </p>
                        <p class="text-xs text-gray-500">Units left</p>
                    </div>

                </div>
                @empty
                <div class="px-6 py-10 text-center">
                    <p class="text-sm font-semibold text-green-600">
                        All products have sufficient stock.
                    </p>
                </div>
                @endforelse

            </div>

            <div class="border-t border-gray-100 px-6 py-4">
                <a href="{{ route('admin.products.index') }}"
                    class="text-sm font-semibold text-red-600 hover:text-red-700">
                    Manage Products →
                </a>
            </div>

        </div>


        {{-- Out of Stock Products --}}
        <div class="overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-red-100 bg-red-50 px-6 py-5">
                <div>
                    <h2 class="text-lg font-bold text-red-900">
                        Out of Stock Products
                    </h2>
                    <p class="mt-1 text-sm text-red-700">
                        Products currently unavailable.
                    </p>
                </div>

                <span class="rounded-full bg-red-100 px-3 py-1 text-sm font-bold text-red-700">
                    {{ number_format($outOfStockProducts) }}
                </span>
            </div>

            <div class="divide-y divide-gray-100">

                @forelse($outOfStockList as $product)
                <div class="flex items-center justify-between gap-4 px-6 py-4">

                    <div class="flex min-w-0 items-center gap-3">
                        @if($product->image)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                            alt="{{ $product->name }}"
                            class="h-11 w-11 rounded-lg border border-gray-200 object-cover">
                        @else
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-gray-100 text-gray-400">
                            <span class="text-lg">📦</span>
                        </div>
                        @endif

                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-gray-900">
                                {{ $product->name }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                SKU: {{ $product->sku }}
                            </p>
                        </div>
                    </div>

                    <div class="shrink-0 text-right">
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                            Out of Stock
                        </span>
                    </div>

                </div>
                @empty
                <div class="px-6 py-10 text-center">
                    <p class="text-sm font-semibold text-green-600">
                        No out-of-stock products.
                    </p>
                </div>
                @endforelse

            </div>

            <div class="border-t border-gray-100 px-6 py-4">
                <a href="{{ route('admin.products.index') }}"
                    class="text-sm font-semibold text-red-600 hover:text-red-700">
                    Manage Products →
                </a>
            </div>

        </div>

    </div>

    {{-- Recent Products --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Recent Products</h2>
                <p class="mt-1 text-sm text-gray-500">Your latest added products.</p>
            </div>

            <a href="{{ route('admin.products.index') }}"
                class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                View All Products →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Price</th>
                        <th class="px-6 py-4">Stock</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($recentProducts as $product)
                    <tr class="transition hover:bg-gray-50">

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($product->image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="h-11 w-11 rounded-lg border border-gray-200 object-cover">
                                @else
                                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-gray-100 text-gray-400">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 5h16v14H4zM4 15l4-4 4 4 3-3 5 5" />
                                    </svg>
                                </div>
                                @endif

                                <div>
                                    <p class="font-semibold text-gray-900">{{ $product->name }}</p>
                                    <p class="mt-1 text-xs text-gray-400">SKU: {{ $product->sku }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $product->category?->name ?? 'Uncategorized' }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900">
                                ৳{{ number_format((float) $product->effective_price, 2) }}
                            </div>
                            @if($product->discount_price && $product->discount_price < $product->price)
                                <div class="text-xs text-gray-400 line-through">
                                    ৳{{ number_format((float) $product->price, 2) }}
                                </div>
                                @endif
                        </td>

                        <td class="px-6 py-4">
                            <span class="font-semibold {{ $product->stock_quantity <= 5 ? 'text-red-600' : 'text-gray-700' }}">
                                {{ number_format($product->stock_quantity) }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            @if($product->is_active)
                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                Active
                            </span>
                            @else
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                Inactive
                            </span>
                            @endif
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            No products found. Add your first product to get started.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-900">Quick Actions</h2>
        <p class="mt-1 text-sm text-gray-500">Quick access to store management.</p>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <a href="{{ route('admin.categories.index') }}"
                class="rounded-xl border border-gray-200 p-4 transition hover:border-red-300 hover:bg-red-50">
                <p class="font-semibold text-gray-900">Manage Categories</p>
                <p class="mt-1 text-xs text-gray-500">Add and organize categories</p>
            </a>

            <a href="{{ route('admin.products.index') }}"
                class="rounded-xl border border-gray-200 p-4 transition hover:border-red-300 hover:bg-red-50">
                <p class="font-semibold text-gray-900">Manage Products</p>
                <p class="mt-1 text-xs text-gray-500">Add, edit and manage products</p>
            </a>

            <a href="{{ route('admin.product-variations.index') }}"
                class="rounded-xl border border-gray-200 p-4 transition hover:border-red-300 hover:bg-red-50">
                <p class="font-semibold text-gray-900">Product Variations</p>
                <p class="mt-1 text-xs text-gray-500">Manage size and color variations</p>
            </a>

        </div>
    </div>

</div>

@endsection