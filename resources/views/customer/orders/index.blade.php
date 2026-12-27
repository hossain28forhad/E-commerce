@extends('layouts.store')

@section('title', 'My Orders')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">My Orders</h1>
            <p class="mt-2 text-gray-500">View and track your orders.</p>
        </div>

        <a href="{{ route('customer.account') }}"
           class="rounded-lg border border-gray-300 px-5 py-2 font-medium hover:bg-gray-50">
            Back to Account
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-5 py-4">Order Number</th>
                    <th class="px-5 py-4">Date</th>
                    <th class="px-5 py-4">Total</th>
                    <th class="px-5 py-4">Payment</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-5 py-4 font-semibold text-gray-900">
                            {{ $order->order_number }}
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            {{ $order->created_at->format('d M Y') }}
                        </td>

                        <td class="px-5 py-4 font-semibold">
                            ৳{{ number_format($order->total, 2) }}
                        </td>

                        <td class="px-5 py-4">
                            {{ strtoupper($order->payment_status) }}
                        </td>

                        <td class="px-5 py-4">
                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            <a href="{{ route('customer.orders.show', $order) }}"
                               class="font-semibold text-red-600 hover:text-red-700">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-gray-500">
                            You haven't placed any orders yet.
                            <div class="mt-4">
                                <a href="{{ route('shop') }}"
                                   class="font-semibold text-red-600">
                                    Start Shopping
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>

</div>
@endsection
