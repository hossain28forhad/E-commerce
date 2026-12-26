@extends('layouts.guest')

@section('title', 'Create Account')

@section('content')

<div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

    <div class="mb-7 text-center">
        <h1 class="text-2xl font-bold">Create Your Account</h1>

        <p class="mt-2 text-sm text-gray-500">
            Register to enjoy shopping with us.
        </p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-sm font-semibold">
                Full Name
            </label>

            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name') }}"
                required
                autocomplete="name"
                placeholder="Your full name"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100"
            >

            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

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
                autocomplete="email"
                placeholder="you@example.com"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100"
            >

            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="mb-2 block text-sm font-semibold">
                Phone Number
            </label>

            <input
                type="tel"
                name="phone"
                id="phone"
                value="{{ old('phone') }}"
                autocomplete="tel"
                placeholder="01XXXXXXXXX"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100"
            >

            @error('phone')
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
                autocomplete="new-password"
                placeholder="Minimum 8 characters"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100"
            >

            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold">
                Confirm Password
            </label>

            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Confirm your password"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100"
            >
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-red-600 px-4 py-3 font-semibold text-white transition hover:bg-red-700">
            Create Account
        </button>
    </form>

    <div class="mt-6 border-t border-gray-100 pt-5 text-center text-sm text-gray-600">
        Already have an account?

        <a href="{{ route('login') }}" class="font-semibold text-red-600 hover:text-red-700">
            Login
        </a>
    </div>

</div>

@endsection