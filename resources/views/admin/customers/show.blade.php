@extends('layouts.admin')

@section('title', 'Customer Details')

@section('content')
@php
    $totalOrders = $customer->orders->count();
    $totalSpent = $customer->orders->sum('total');
    $initial = strtoupper(substr($customer->name, 0, 1));
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-red-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.customers.index') }}" class="hover:text-red-600">Customers</a>
                <span>/</span>
                <span class="font-medium text-red-600">Details</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold text-gray-900">
                Customer Details
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                View customer information and order history.
            </p>
        </div>

        <a href="{{ route('admin.customers.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M19 12H5m7 7-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Back to Customers
        </a>
    </div>

    {{-- Customer Profile --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="h-2 bg-red-600"></div>

        <div class="p-6">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-red-50 text-3xl font-bold text-red-600">
                    {{ $initial }}
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-xl font-bold text-gray-900">
                            {{ $customer->name }}
                        </h2>

                        @if($customer->is_active)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                Inactive
                            </span>
                        @endif
                    </div>

                    <p class="mt-1 text-sm text-gray-500">
                        Customer ID: #{{ $customer->id }}
                    </p>

                    <div class="mt-3 flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-600">
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M3 5h18v14H3z" stroke-width="1.7"/>
                                <path d="m3 6 9 7 9-7" stroke-width="1.7"/>
                            </svg>
                            {{ $customer->email }}
                        </span>

                        <span class="inline-flex items-center gap-2">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M5 3h4l2 5-3 2a15 15 0 0 0 6 6l2-3 5 2v4c0 1-1 2-2 2C10 20 4 14 3 5c0-1 1-2 2-2z" stroke-width="1.5" stroke-linejoin="round"/>
                            </svg>
                            {{ $customer->phone ?: 'Not provided' }}
                        </span>
                    </div>
                </div>

                <div class="text-sm text-gray-500">
                    <p>Registered on</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $customer->created_at->format('d M Y') }}
                    </p>
                </div>

            </div>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Orders</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $totalOrders }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">All customer orders</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M3 3h2l2.5 12h10L21 7H6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="19" r="1.5"/>
                        <circle cx="17" cy="19" r="1.5"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Purchase</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">
                        ৳ {{ number_format((float) $totalSpent, 2) }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">Total order value</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <span class="text-2xl font-bold">৳</span>
                </div>
            </div>
        </div>

    </div>

    {{-- Order History --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-gray-900">
                    Order History
                </h2>
                <p class="mt-1 text-xs text-gray-500">
                    All orders placed by this customer.
                </p>
            </div>

            <span class="rounded-lg bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-600">
                {{ $totalOrders }} Orders
            </span>
        </div>

        <div class="overflow-x-auto p-5">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <th class="rounded-l-lg px-4 py-4 font-semibold">Order Number</th>
                        <th class="px-4 py-4 font-semibold">Date</th>
                        <th class="px-4 py-4 font-semibold">Total</th>
                        <th class="px-4 py-4 font-semibold">Payment</th>
                        <th class="px-4 py-4 font-semibold">Order Status</th>
                        <th class="rounded-r-lg px-4 py-4 text-right font-semibold">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($customer->orders as $order)
                        <tr class="transition hover:bg-gray-50">

                            <td class="px-4 py-4">
                                <span class="font-semibold text-gray-900">
                                    {{ $order->order_number }}
                                </span>
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $order->created_at->format('d M Y') }}
                            </td>

                            <td class="px-4 py-4 font-semibold text-gray-900">
                                ৳ {{ number_format((float) $order->total, 2) }}
                            </td>

                            <td class="px-4 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $order->payment_status === 'paid' ? 'bg-green-50 text-green-700' : ($order->payment_status === 'refunded' ? 'bg-purple-50 text-purple-700' : ($order->payment_status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-yellow-50 text-yellow-700')) }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-50 text-yellow-700',
                                        'processing' => 'bg-blue-50 text-blue-700',
                                        'shipped' => 'bg-indigo-50 text-indigo-700',
                                        'delivered' => 'bg-green-50 text-green-700',
                                        'cancelled' => 'bg-red-50 text-red-700',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$order->order_status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </td>

                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="inline-flex items-center gap-1 rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                                    View Order
                                    <span>→</span>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 3h2l2.5 12h10L21 7H6" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="9" cy="19" r="1.5"/>
                                        <circle cx="17" cy="19" r="1.5"/>
                                    </svg>
                                </div>
                                <p class="mt-3 font-semibold text-gray-700">
                                    No orders found
                                </p>
                                <p class="mt-1 text-sm text-gray-400">
                                    This customer hasn't placed any orders yet.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
