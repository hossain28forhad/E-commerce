@extends('layouts.guest')

@section('title', 'Admin Login')

@section('content')

<div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

    <div class="mb-8 text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-2xl text-red-600">
            <span> A </span>
        </div>

        <h1 class="text-2xl font-bold">Admin Login</h1>

        <p class="mt-2 text-sm text-gray-500">
            Sign in to manage your store.
        </p>
    </div>

    <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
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
                placeholder="admin@example.com"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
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
                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
            >

            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" value="1"
                class="h-4 w-4 rounded border-gray-300 accent-red-600">
            Remember me
        </label>

        <button type="submit"
            class="w-full rounded-lg bg-red-600 px-4 py-3 font-semibold text-white transition hover:bg-red-700">
            Sign In to Admin
        </button>
    </form>

    <div class="mt-6 border-t border-gray-100 pt-5 text-center text-sm">
        <a href="{{ route('home') }}" class="font-medium text-red-600 hover:text-red-700">
            Back to Store
        </a>
    </div>

</div>

@endsection