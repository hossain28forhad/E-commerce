@extends('layouts.guest')

@section('title', 'My Account')

@section('content')

<div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">

    <div class="text-center">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-50 text-2xl font-bold text-red-600">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <h1 class="mt-4 text-2xl font-bold">
            Welcome, {{ auth()->user()->name }}!
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Your customer account is ready.
        </p>
    </div>

    <div class="mt-8 space-y-4 rounded-xl bg-gray-50 p-5">

        <div>
            <p class="text-xs text-gray-500">Name</p>
            <p class="font-semibold">{{ auth()->user()->name }}</p>
        </div>

        <div>
            <p class="text-xs text-gray-500">Email</p>
            <p class="font-semibold">{{ auth()->user()->email }}</p>
        </div>

        <div>
            <p class="text-xs text-gray-500">Phone</p>
            <p class="font-semibold">{{ auth()->user()->phone ?? 'Not provided' }}</p>
        </div>

    </div>

    <div class="mt-6 flex flex-wrap gap-3">

        <a href="{{ route('customer.orders.index') }}"
            class="inline-flex rounded-lg bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700">
            My Orders
        </a>

        <a href="{{ route('home') }}"
            class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold hover:bg-gray-50">
            Continue Shopping
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700">
                Logout
            </button>
        </form>

    </div>

</div>

@endsection