<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - {{ config('app.name', 'Ecommerce') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 font-sans text-gray-900">

    <div class="min-h-screen">

        {{-- Mobile Overlay --}}
        <div id="sidebarOverlay"
            class="fixed inset-0 z-40 hidden bg-black/50 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside id="adminSidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-gray-200 bg-white transition-transform duration-300 lg:translate-x-0">

            {{-- Logo --}}
            <div class="flex h-20 shrink-0 items-center justify-between border-b border-gray-100 px-6">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-extrabold tracking-tight">
                    <span class="text-gray-900">E</span><span class="text-red-600">COMMERCE</span>
                </a>

                <button id="closeSidebar" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 lg:hidden">
                    ✕
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6">

                <p class="mb-3 px-3 text-xs font-bold uppercase tracking-wider text-gray-400">
                    Main Menu
                </p>

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('admin.dashboard') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <span class="text-lg">⌂</span>
                    Dashboard
                </a>

                <p class="mb-3 mt-7 px-3 text-xs font-bold uppercase tracking-wider text-gray-400">
                    Catalog Management
                </p>

                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('admin.categories.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <span class="text-lg">▦</span>
                    Categories
                </a>

                <a href="{{ route('admin.brands.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
    {{ request()->routeIs('admin.brands.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <span class="text-lg">🏷</span>
                    Brands
                </a>

                <a href="{{ route('admin.products.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('admin.products.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <span class="text-lg">▣</span>
                    Products
                </a>

                <a href="{{ route('admin.product-variations.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('admin.product-variations.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <span class="text-lg">◇</span>
                    Product Variations
                </a>

                <p class="mb-3 mt-7 px-3 text-xs font-bold uppercase tracking-wider text-gray-400">
                    Sales
                </p>

                <a href="{{ route('admin.orders.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('admin.orders.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <span class="text-lg">▤</span>
                    Orders
                </a>

                <a href="{{ route('admin.customers.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('admin.customers.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <span class="text-lg">♙</span>
                    Customers
                </a>
                <a href="{{ route('admin.reviews.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
    {{ request()->routeIs('admin.reviews.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <span class="text-lg">★</span>
                    Product Reviews
                </a>

                <a href="{{ route('admin.coupons.index') }}"
                    class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-red-50 hover:text-red-600">
                    <span class="text-lg">🎟</span>
                    <span>Coupons</span>
                </a>


                {{-- Product Questions --}}
                <a href="{{ route('admin.questions.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
    {{ request()->routeIs('admin.questions.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <span class="text-lg">❓</span>
                    Product Questions
                </a>

                {{-- FAQ Management --}}
                <a href="{{ route('admin.faqs.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
    {{ request()->routeIs('admin.faqs.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50 hover:text-red-600' }}">
                    <span class="text-lg">❔</span>
                    FAQ Management
                </a>
                {{-- Inventory Management --}}
                <a href="{{ route('admin.inventory.index') }}"
                    class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-gray-600 hover:bg-red-50 hover:text-red-600">
                    <span>📦</span>
                    Inventory Management
                </a>

                {{-- Supplier Management --}}
                <a href="{{ route('admin.suppliers.index') }}"
                    class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
   {{ request()->routeIs('admin.suppliers.*')
        ? 'bg-red-50 text-red-600'
        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">

                    <i class="fa-solid fa-truck w-5 text-center"></i>
                    Supplier Management
                </a>

                {{-- Purchase Management --}}
                <a href="{{ route('admin.purchases.index') }}"
                    class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
    {{ request()->routeIs('admin.purchases.*')
        ? 'bg-red-50 text-red-600'
        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">

                    <i class="fa-solid fa-cart-shopping w-5 text-center"></i>
                    Purchase Management
                </a>

            </nav>

            {{-- Sidebar Footer --}}
            <div class="shrink-0 border-t border-gray-100 p-4">
                <div class="flex items-center gap-3 rounded-xl bg-gray-50 p-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-600 font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="min-h-screen lg:pl-72">

            {{-- Header --}}
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-gray-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">

                <div class="flex items-center gap-3">
                    <button id="openSidebar"
                        class="rounded-lg border border-gray-200 p-2 text-gray-700 hover:bg-gray-50 lg:hidden">
                        ☰
                    </button>

                    <div>
                        <h1 class="text-lg font-bold text-gray-900">
                            @yield('page_title', 'Admin Dashboard')
                        </h1>
                        <p class="hidden text-xs text-gray-500 sm:block">
                            Manage your ecommerce store
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank"
                        class="hidden rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 hover:border-red-200 hover:text-red-600 sm:inline-flex">
                        View Store ↗
                    </a>

                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                            class="rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto w-full @yield('content_width', 'max-w-7xl')">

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

                    @yield('content')

                </div>
            </main>

            <footer class="border-t border-gray-200 bg-white px-6 py-5 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} {{ config('app.name', 'Ecommerce') }}. All rights reserved.
            </footer>
        </div>
    </div>

    {{-- Mobile Sidebar Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const openBtn = document.getElementById('openSidebar');
            const closeBtn = document.getElementById('closeSidebar');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            openBtn?.addEventListener('click', openSidebar);
            closeBtn?.addEventListener('click', closeSidebar);
            overlay?.addEventListener('click', closeSidebar);
        });
    </script>

    @stack('scripts')
</body>

</html>