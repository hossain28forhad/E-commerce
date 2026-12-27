@extends('layouts.admin')

@section('page_title', 'Dashboard')
@section('content_width', 'max-w-7xl')

@section('content')

<div class="min-h-screen w-full bg-gray-50 px-4 py-8 sm:px-6 lg:px-8">

    {{-- Welcome Header --}}
    <div class="relative mb-8 overflow-hidden rounded-2xl bg-gray-900 px-6 py-8 shadow-lg sm:px-9">
        <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full bg-red-600/20 blur-3xl"></div>
        <div class="absolute -bottom-24 right-40 h-48 w-48 rounded-full bg-red-500/10 blur-3xl"></div>

        <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-red-400/30 bg-red-500/10 px-3 py-1.5 text-xs font-semibold tracking-wider text-red-400">
                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                    ADMIN CONTROL PANEL
                </div>

                <h1 class="text-3xl font-bold text-white sm:text-4xl">
                    Welcome back, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-gray-400">
                    Manage your store, organize products and monitor your business from one place.
                </p>
            </div>

            <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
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

    {{-- Overview --}}
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Store Overview</h2>
        <p class="mt-1 text-sm text-gray-500">A quick overview of your administration panel.</p>
    </div>

    {{-- Statistics Cards --}}
    <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 6h7v7H4zM15 6h5v5h-5zM15 15h5v5h-5zM4 17h7v3H4z" />
                    </svg>
                </div>
                <span class="text-xs font-medium text-gray-400">Management</span>
            </div>
            <h3 class="mt-5 text-2xl font-bold text-gray-900">Categories</h3>
            <p class="mt-1 text-sm text-gray-500">Organize your products</p>
            <a href="{{ route('admin.categories.index') }}"
                class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-red-600 hover:text-red-700">
                Manage Categories
                <span>→</span>
            </a>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <h3 class="mt-5 text-2xl font-bold text-gray-900">Products</h3>
            <p class="mt-1 text-sm text-gray-500">Product management</p>
            <a href="{{ route('admin.product-variations.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-red-50 hover:text-red-600">
                <span>Product Variations</span>
            </a>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M3 3h2l2.4 12.5a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6M10 21h.01M18 21h.01" />
                </svg>
            </div>
            <h3 class="mt-5 text-2xl font-bold text-gray-900">Orders</h3>
            <p class="mt-1 text-sm text-gray-500">Manage customer orders</p>
            <span class="mt-5 inline-block text-xs font-medium text-gray-400">Coming soon</span>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M17 20h5v-2a4 4 0 00-5.9-3.5M17 20H7m10 0v-2c0-.7-.2-1.4-.5-2M7 20H2v-2a4 4 0 015.9-3.5M7 20v-2c0-.7.2-1.4.5-2m0 0a5 5 0 019 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a3 3 0 11-6 0 3 3 0 016 0zM9 10a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h3 class="mt-5 text-2xl font-bold text-gray-900">Customers</h3>
            <p class="mt-1 text-sm text-gray-500">Customer management</p>
            <span class="mt-5 inline-block text-xs font-medium text-gray-400">Coming soon</span>
        </div>

    </div>

    {{-- Main Content --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- Quick Actions --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-gray-900">Quick Actions</h2>
                <p class="mt-1 text-sm text-gray-500">Quickly access your store management tools.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <a href="{{ route('admin.categories.index') }}"
                    class="group flex items-center gap-4 rounded-xl border border-gray-200 p-4 transition hover:border-red-200 hover:bg-red-50/50">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600 transition group-hover:bg-red-600 group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-bold text-gray-900">Manage Categories</h3>
                        <p class="mt-1 text-xs text-gray-500">Add, edit and delete categories</p>
                    </div>
                    <span class="text-gray-400 transition group-hover:translate-x-1 group-hover:text-red-600">→</span>
                </a>

                <div class="flex items-center gap-4 rounded-xl border border-gray-200 p-4 opacity-60">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Products</h3>
                        <p class="mt-1 text-xs text-gray-500">Product management</p>
                        <span class="mt-1 inline-block text-xs text-gray-400">Coming soon</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 rounded-xl border border-gray-200 p-4 opacity-60">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l2.4 12.5a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Orders</h3>
                        <p class="mt-1 text-xs text-gray-500">Order processing</p>
                        <span class="mt-1 inline-block text-xs text-gray-400">Coming soon</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 rounded-xl border border-gray-200 p-4 opacity-60">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a4 4 0 00-5.9-3.5M7 20H2v-2a4 4 0 015.9-3.5M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Customers</h3>
                        <p class="mt-1 text-xs text-gray-500">Customer accounts</p>
                        <span class="mt-1 inline-block text-xs text-gray-400">Coming soon</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- Account Information --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-gray-900">Account Information</h2>
                <p class="mt-1 text-sm text-gray-500">Your administrator profile.</p>
            </div>

            <div class="mb-6 flex flex-col items-center rounded-xl bg-gray-50 px-4 py-6 text-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-900 text-2xl font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <h3 class="mt-3 font-bold text-gray-900">{{ auth()->user()->name }}</h3>
                <span class="mt-2 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">
                    Administrator
                </span>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">Email Address</p>
                    <p class="mt-1 break-all text-sm font-medium text-gray-800">
                        {{ auth()->user()->email }}
                    </p>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">Phone Number</p>
                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ auth()->user()->phone ?: 'Not provided' }}
                    </p>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">Account Status</p>
                    <p class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-green-600">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        Active
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}" class="mt-7">
                @csrf

                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Sign Out
                </button>
            </form>
        </div>

    </div>

</div>

@endsection