@extends('layouts.admin')

@section('page_title', 'Purchase Details')
@section('content_width', 'max-w-7xl')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('admin.purchases.index') }}"
               class="mb-2 inline-flex items-center text-sm font-medium text-gray-500 hover:text-red-600">
                ← Back to Purchases
            </a>

            <h1 class="text-2xl font-bold text-gray-900">Purchase Details</h1>
            <p class="mt-1 text-sm text-gray-500">
                {{ $purchase->purchase_number }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            @if($purchase->status === 'draft')
                <form method="POST"
                      action="{{ route('admin.purchases.receive', $purchase) }}"
                      onsubmit="return confirm('Are you sure you want to receive this purchase? Stock quantities will be increased.')">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700">
                        Receive Stock
                    </button>
                </form>
            @elseif($purchase->status === 'received')
                <span class="inline-flex items-center rounded-lg bg-green-100 px-4 py-2.5 text-sm font-semibold text-green-700">
                    ✓ Stock Received
                </span>
            @endif
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Purchase Overview --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm lg:col-span-2">
            <h2 class="mb-4 font-semibold text-gray-900">Purchase Information</h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">Purchase Number</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $purchase->purchase_number }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">Purchase Date</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $purchase->purchase_date?->format('d M Y') ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">Created By</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $purchase->user?->name ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">Created At</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $purchase->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </p>
                </div>

                @if($purchase->received_at)
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">Received At</p>
                        <p class="mt-1 font-medium text-green-700">
                            {{ $purchase->received_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                @endif
            </div>

            @if($purchase->notes)
                <div class="mt-5 border-t border-gray-100 pt-4">
                    <p class="text-xs font-medium uppercase text-gray-400">Notes</p>
                    <p class="mt-2 whitespace-pre-line text-sm text-gray-700">{{ $purchase->notes }}</p>
                </div>
            @endif
        </div>

        {{-- Status Card --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="font-semibold text-gray-900">Purchase Status</h2>

            <div class="mt-5">
                @if($purchase->status === 'received')
                    <span class="inline-flex rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">
                        Received
                    </span>
                    <p class="mt-3 text-sm text-gray-500">
                        Stock has been added to inventory.
                    </p>
                @elseif($purchase->status === 'draft')
                    <span class="inline-flex rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-700">
                        Draft
                    </span>
                    <p class="mt-3 text-sm text-gray-500">
                        This purchase has not been received yet.
                    </p>
                @else
                    <span class="inline-flex rounded-full bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700">
                        {{ ucfirst($purchase->status) }}
                    </span>
                @endif
            </div>

            <div class="mt-6 border-t border-gray-100 pt-4">
                <p class="text-xs font-medium uppercase text-gray-400">Total Amount</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">
                    ৳{{ number_format((float) $purchase->total_amount, 2) }}
                </p>
            </div>
        </div>
    </div>

    {{-- Supplier --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <h2 class="mb-4 font-semibold text-gray-900">Supplier Information</h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="text-xs font-medium uppercase text-gray-400">Company</p>
                <p class="mt-1 font-medium text-gray-900">
                    {{ $purchase->supplier?->company_name ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase text-gray-400">Contact Person</p>
                <p class="mt-1 text-gray-700">
                    {{ $purchase->supplier?->contact_person ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase text-gray-400">Phone</p>
                <p class="mt-1 text-gray-700">
                    {{ $purchase->supplier?->phone ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase text-gray-400">Email</p>
                <p class="mt-1 break-all text-gray-700">
                    {{ $purchase->supplier?->email ?? 'N/A' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Purchase Items --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-5">
            <h2 class="font-semibold text-gray-900">Purchase Items</h2>
            <p class="mt-1 text-sm text-gray-500">
                {{ $purchase->items->count() }} item(s)
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Product</th>
                        <th class="px-5 py-4 font-semibold">SKU / Variation</th>
                        <th class="px-5 py-4 text-center font-semibold">Quantity</th>
                        <th class="px-5 py-4 text-right font-semibold">Unit Cost</th>
                        <th class="px-5 py-4 text-right font-semibold">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($purchase->items as $item)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-900">
                                    {{ $item->product?->name ?? 'Deleted Product' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                @if($item->variation)
                                    <p>{{ $item->variation->sku }}</p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $item->variation->size ?? '' }}
                                        {{ $item->variation->color ? ' / '.$item->variation->color : '' }}
                                    </p>
                                @else
                                    <span class="text-gray-400">Main Product</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center font-medium text-gray-800">
                                {{ number_format($item->quantity) }}
                            </td>

                            <td class="px-5 py-4 text-right text-gray-700">
                                ৳{{ number_format((float) $item->unit_cost, 2) }}
                            </td>

                            <td class="px-5 py-4 text-right font-semibold text-gray-900">
                                ৳{{ number_format((float) $item->subtotal, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                No purchase items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex justify-end border-t border-gray-200 bg-gray-50 p-5">
            <div class="w-full space-y-2 sm:w-72">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span>৳{{ number_format((float) $purchase->subtotal, 2) }}</span>
                </div>

                <div class="flex justify-between border-t border-gray-200 pt-3 text-base font-bold text-gray-900">
                    <span>Total</span>
                    <span>৳{{ number_format((float) $purchase->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
