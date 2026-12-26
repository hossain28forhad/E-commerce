@extends('layouts.guest')

@section('title', 'Admin Dashboard')

@section('content')

<div class="max-w-3xl mx-auto rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">

    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-red-600">ADMIN PANEL</p>
            <h1 class="mt-2 text-2xl font-bold">Dashboard</h1>
        </div>

        <span class="rounded-lg bg-red-50 px-4 py-2 text-sm font-semibold text-red-600">
            Administrator
        </span>
    </div>

    <div class="mt-8 rounded-xl bg-gray-50 p-6">
        <h2 class="text-lg font-semibold">
            Welcome, {{ auth()->user()->name }}!
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            You are successfully logged in to your store administration panel.
        </p>

        <p class="mt-4 text-sm text-gray-600">
            Email: {{ auth()->user()->email }}
        </p>
    </div>

    <form method="POST" action="{{ route('admin.logout') }}" class="mt-6">
        @csrf

        <button type="submit"
            class="rounded-lg bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700">
            Logout
        </button>
    </form>

</div>

@endsection