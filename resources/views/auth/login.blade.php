@extends('layouts.guest')

@section('title', 'Customer Login')

@section('content')

<div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

    <div class="mb-8 text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-2xl text-red-600">
            <span>U</span>
        </div>

        <h1 class="text-2xl font-bold">Welcome Back!</h1>

        <p class="mt-2 text-sm text-gray-500">
            Login to continue shopping.
        </p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold">
                Email Address
            </label>

            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="you@example.com"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100"
            >

            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-semibold">
                Password
            </label>

            <input
                type="password"
                name="password"
                id="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100"
            >

            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2 text-gray-600">
                <input type="checkbox" name="remember" value="1"
                    class="h-4 w-4 accent-red-600">
                Remember me
            </label>

            <a href="#" class="font-medium text-red-600 hover:text-red-700">
                Forgot Password?
            </a>
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-red-600 px-4 py-3 font-semibold text-white transition hover:bg-red-700">
            Login
        </button>
    </form>

    <div class="mt-6 border-t border-gray-100 pt-5 text-center text-sm text-gray-600">
        Don't have an account?

        <a href="{{ route('register') }}" class="font-semibold text-red-600 hover:text-red-700">
            Create Account
        </a>
    </div>

</div>

@endsection