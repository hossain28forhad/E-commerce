@extends('layouts.admin')

@section('page_title', 'Purchase Management')
@section('content_width', 'max-w-7xl')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Purchase Management</h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage supplier purchases and receive stock into your inventory.
            </p>
        </div>

        <a href="{{ route('admin.purchases.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
            <span class="mr-2 text-lg">+</span>
            Create Purchase
        </a>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Purchases</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">
                {{ number_format($purchases->total()) }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Draft Purchases</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">
                {{ $purchases->getCollection()->where('status', 'draft')->count() }}
            </p>
            <p class="mt-1 text-xs text-gray-400">On this page</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Received Purchases</p>
            <p class="mt-2 text-2xl font-bold text-green-600">
                {{ $purchases->getCollection()->where('status', 'received')->count() }}
            </p>
            <p class="mt-1 text-xs text-gray-400">On this page</p>
        </div>
    </div>

    {{-- Purchase Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-gray-900">Purchase Records</h2>

            <input
                type="search"
                id="purchaseSearch"
                placeholder="Search purchase, supplier..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 sm:max-w-xs"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Purchase Number</th>
                        <th class="px-5 py-4 font-semibold">Supplier</th>
                        <th class="px-5 py-4 font-semibold">Purchase Date</th>
                        <th class="px-5 py-4 text-center font-semibold">Items</th>
                        <th class="px-5 py-4 text-right font-semibold">Total Amount</th>
                        <th class="px-5 py-4 text-center font-semibold">Status</th>
                        <th class="px-5 py-4 text-right font-semibold">Action</th>
                    </tr>
                </thead>

                <tbody id="purchaseTableBody" class="divide-y divide-gray-100">
                    @forelse($purchases as $purchase)
                        <tr class="purchase-row transition hover:bg-gray-50">
                            <td class="px-5 py-4">
                                <a href="{{ route('admin.purchases.show', $purchase) }}"
                                   class="font-semibold text-red-600 hover:text-red-700">
                                    {{ $purchase->purchase_number }}
                                </a>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-800">
                                    {{ $purchase->supplier?->company_name ?? 'N/A' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $purchase->supplier?->contact_person }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $purchase->purchase_date?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4 text-center text-gray-600">
                                {{ $purchase->items_count ?? $purchase->items()->count() }}
                            </td>

                            <td class="px-5 py-4 text-right font-semibold text-gray-900">
                                ৳{{ number_format((float) $purchase->total_amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if($purchase->status === 'received')
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Received
                                    </span>
                                @elseif($purchase->status === 'draft')
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Draft
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                        {{ ucfirst($purchase->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.purchases.show', $purchase) }}"
                                   class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div class="text-gray-400">
                                    <p class="text-base font-semibold text-gray-600">No purchases found</p>
                                    <p class="mt-1 text-sm">Create your first supplier purchase to get started.</p>
                                    <a href="{{ route('admin.purchases.create') }}"
                                       class="mt-4 inline-flex rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                                        Create Purchase
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($purchases->hasPages())
            <div class="border-t border-gray-200 px-5 py-4">
                {{ $purchases->links() }}
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('purchaseSearch');
    const rows = document.querySelectorAll('.purchase-row');

    searchInput?.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();

        rows.forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });
});
</script>
@endsection
