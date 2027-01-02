@extends('layouts.admin')

@section('page_title', 'Stock Movement History')
@section('content_width', 'max-w-7xl')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-red-600">
                Inventory Management
            </p>
            <h1 class="mt-2 text-2xl font-bold text-gray-900">
                Stock Movement History
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Track all stock additions, removals and adjustments.
            </p>
        </div>

        <a href="{{ route('admin.inventory.index') }}"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            ← Back to Inventory
        </a>
    </div>

    {{-- Filters --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('admin.inventory.history') }}"
            class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Product
                </label>
                <select name="product_id"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-red-500 focus:outline-none">
                    <option value="">All Products</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        @selected(request('product_id')==$product->id)>
                        {{ $product->name }} ({{ $product->sku }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Reason
                </label>
                <select name="reason"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-red-500 focus:outline-none">
                    <option value="">All Reasons</option>
                    @foreach([
                    'purchase' => 'Purchase',
                    'return' => 'Return',
                    'damage' => 'Damage',
                    'correction' => 'Correction',
                    'other' => 'Other',
                    'order' => 'Customer Order',
                    'cancellation' => 'Order Cancellation',
                    ] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(request('reason')===$value)>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                    Filter
                </button>

                <a href="{{ route('admin.inventory.history') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- History Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
            <h2 class="font-bold text-gray-900">Movement Records</h2>
            <span class="text-sm text-gray-500">
                {{ $movements->total() }} records
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4">Movement</th>
                        <th class="px-5 py-4">Reason</th>
                        <th class="px-5 py-4 text-center">Quantity</th>
                        <th class="px-5 py-4 text-center">Previous</th>
                        <th class="px-5 py-4 text-center">New Stock</th>
                        <th class="px-5 py-4">Admin</th>
                        <th class="px-5 py-4">Note</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($movements as $movement)
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                            {{ $movement->created_at->format('d M Y') }}
                            <div class="text-xs text-gray-400">
                                {{ $movement->created_at->format('h:i A') }}
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-gray-900">
                                {{ $movement->product?->name ?? 'Deleted Product' }}
                            </p>

                            <p class="text-xs text-gray-500">
                                Product SKU: {{ $movement->product?->sku ?? '—' }}
                            </p>

                            @if($movement->variation)
                            <p class="mt-1 text-xs font-medium text-indigo-600">
                                Variation:
                                {{ $movement->variation->size ?: 'No Size' }}
                                /
                                {{ $movement->variation->color ?: 'No Color' }}
                            </p>

                            <p class="text-xs text-gray-400">
                                Variation SKU: {{ $movement->variation->sku }}
                            </p>
                            @endif
                        </td>

                        <td class="px-5 py-4">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold
                                    {{ $movement->quantity > 0
                                        ? 'bg-green-100 text-green-700'
                                        : ($movement->quantity < 0
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-gray-100 text-gray-700') }}">
                                {{ $movement->quantity > 0
                                        ? 'Added'
                                        : ($movement->quantity < 0 ? 'Removed' : 'No Change') }}
                            </span>
                        </td>

                        <td class="px-5 py-4 capitalize text-gray-600">
                            {{ $movement->reason ?? '—' }}
                        </td>

                        <td class="px-5 py-4 text-center font-bold tabular-nums
                                {{ $movement->quantity > 0 ? 'text-green-600' : ($movement->quantity < 0 ? 'text-red-600' : 'text-gray-600') }}">
                            {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
                        </td>

                        <td class="px-5 py-4 text-center text-gray-600">
                            {{ $movement->previous_quantity }}
                        </td>

                        <td class="px-5 py-4 text-center font-semibold text-gray-900">
                            {{ $movement->new_quantity }}
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            {{ $movement->user?->name ?? 'System' }}
                        </td>

                        <td class="max-w-[180px] px-5 py-4 text-gray-500">
                            {{ $movement->note ?: '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-5 py-12 text-center">
                            <p class="font-semibold text-gray-700">
                                No stock movement records found.
                            </p>
                            <p class="mt-1 text-sm text-gray-500">
                                Stock adjustments will appear here.
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movements->hasPages())
        <div class="border-t border-gray-200 px-5 py-4">
            {{ $movements->links() }}
        </div>
        @endif
    </div>

</div>
@endsection