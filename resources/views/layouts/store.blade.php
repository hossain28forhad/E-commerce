<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Home') - {{ config('app.name', 'Ecommerce') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-white text-gray-900">

    {{-- Header --}}
    <header class="sticky top-0 z-40 border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight">
                <span class="text-gray-900">E</span><span class="text-red-600">COMMERCE</span>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden items-center gap-8 text-sm font-semibold md:flex">
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-red-600' : 'text-gray-700 hover:text-red-600' }}">
                    Home
                </a>

                <a href="{{ route('shop') }}"
                    class="{{ request()->routeIs('shop') || request()->routeIs('products.show') ? 'text-red-600' : 'text-gray-700 hover:text-red-600' }}">
                    Shop
                </a>

                <a href="{{ route('cart.index') }}"
                    class="relative inline-flex items-center gap-2 font-semibold hover:text-red-600">

                    <span>Cart</span>

                    <span class="rounded-full bg-red-600 px-2 py-0.5 text-xs font-bold text-white">
                        {{ collect(session('cart', []))->sum('quantity') }}
                    </span>

                </a>
            </nav>

            {{-- Account --}}
            <div class="flex items-center gap-4 text-sm font-semibold">

                @auth
                @if(auth()->user()->isCustomer())
                <a href="{{ route('customer.account') }}"
                    class="hidden text-gray-700 hover:text-red-600 sm:inline">
                    My Account
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-white transition hover:bg-red-700">
                        Logout
                    </button>
                </form>
                @else
                <a href="{{ route('admin.dashboard') }}"
                    class="rounded-lg bg-gray-900 px-4 py-2 text-white hover:bg-gray-700">
                    Admin Dashboard
                </a>
                @endif
                @else
                <a href="{{ route('login') }}"
                    class="text-gray-700 hover:text-red-600">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="rounded-lg bg-red-600 px-4 py-2 text-white transition hover:bg-red-700">
                    Register
                </a>
                @endauth

            </div>
        </div>

        {{-- Mobile Navigation --}}
        <div class="flex gap-6 border-t border-gray-100 px-4 py-3 text-sm font-semibold md:hidden">
            <a href="{{ route('home') }}" class="text-gray-700 hover:text-red-600">Home</a>
            <a href="{{ route('shop') }}" class="text-gray-700 hover:text-red-600">Shop</a>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="mx-auto mt-4 max-w-7xl px-4">
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="mx-auto mt-4 max-w-7xl px-4">
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    </div>
    @endif


    {{-- Main Content --}}
    <main class="min-h-[60vh]">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-16 border-t border-gray-200 bg-gray-950 text-gray-300">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-12 sm:grid-cols-2 lg:grid-cols-3 sm:px-6 lg:px-8">

            <div>
                <h2 class="text-2xl font-extrabold">
                    <span class="text-white">E</span><span class="text-red-500">COMMERCE</span>
                </h2>
                <p class="mt-4 max-w-sm text-sm leading-6 text-gray-400">
                    Your trusted online shopping destination.
                </p>
            </div>

            <div>
                <h3 class="font-bold text-white">Quick Links</h3>
                <div class="mt-4 flex flex-col gap-3 text-sm">
                    <a href="{{ route('home') }}" class="hover:text-red-400">Home</a>
                    <a href="{{ route('shop') }}" class="hover:text-red-400">Shop</a>
                    <a href="{{ route('customer.account') }}" class="hover:text-red-400">My Account</a>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-white">Customer Service</h3>
                <p class="mt-4 text-sm text-gray-400">
                    Contact us for any shopping assistance.
                </p>
            </div>

        </div>

        <div class="border-t border-white/10 px-4 py-5 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} {{ config('app.name', 'Ecommerce') }}. All rights reserved.
        </div>
    </footer>

    @stack('scripts')

</body>

</html>