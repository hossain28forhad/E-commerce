<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Account') - {{ config('app.name', 'Ecommerce') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 font-sans text-gray-900">

    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">

            <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tight">
                <span class="text-gray-900">E</span><span class="text-red-600">COMMERCE</span>
            </a>

            <div class="flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-red-600">
                    Customer Login
                </a>

                <a href="{{ route('admin.login') }}" class="text-gray-600 hover:text-red-600">
                    Admin
                </a>
            </div>

            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                    Logout
                </button>
            </form>
            @endauth

        </div>
    </header>

    <main class="flex min-h-[calc(100vh-140px)] items-center justify-center px-4 py-12">

        <div class="w-full @yield('content_width', 'max-w-md')">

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

    <footer class="border-t border-gray-200 bg-white py-5 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} {{ config('app.name', 'Ecommerce') }}. All rights reserved.
    </footer>
    @stack('scripts')
</body>

</html>