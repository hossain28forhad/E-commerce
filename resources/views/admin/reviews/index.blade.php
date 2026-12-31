@extends('layouts.admin')

@section('title', 'Product Reviews')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Product Reviews</h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage customer product ratings and reviews.
            </p>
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

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Reviews</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900">
                {{ $counts['all'] }}
            </h2>
        </div>

        <div class="rounded-xl border border-yellow-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-yellow-700">Pending</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900">
                {{ $counts['pending'] }}
            </h2>
        </div>

        <div class="rounded-xl border border-green-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-green-700">Approved</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900">
                {{ $counts['approved'] }}
            </h2>
        </div>

        <div class="rounded-xl border border-red-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-red-700">Rejected</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900">
                {{ $counts['rejected'] }}
            </h2>
        </div>

    </div>

    {{-- Search and Filter --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

        <form method="GET" action="{{ route('admin.reviews.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Product, customer name or email..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-100"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">
                    Review Status
                </label>

                <select
                    name="status"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-100"
                >
                    <option value="">All Reviews</option>
                    <option value="pending" @selected(request('status') === 'pending')>
                        Pending
                    </option>
                    <option value="approved" @selected(request('status') === 'approved')>
                        Approved
                    </option>
                    <option value="rejected" @selected(request('status') === 'rejected')>
                        Rejected
                    </option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700"
                >
                    Search
                </button>

                <a
                    href="{{ route('admin.reviews.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                >
                    Reset
                </a>
            </div>

        </form>

    </div>

    {{-- Reviews Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-900">Customer Reviews</h2>

            <span class="text-sm text-gray-500">
                {{ $reviews->total() }} reviews found
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Product
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Customer
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Rating & Review
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Status
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Date
                        </th>

                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse($reviews as $review)

                        <tr class="align-top hover:bg-gray-50">

                            {{-- Product --}}
                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-900">
                                    {{ $review->product?->name ?? 'Product deleted' }}
                                </div>

                                @if($review->product)
                                    <a
                                        href="{{ route('products.show', $review->product->slug) }}"
                                        target="_blank"
                                        class="mt-1 inline-block text-xs text-red-600 hover:underline"
                                    >
                                        View Product
                                    </a>
                                @endif
                            </td>

                            {{-- Customer --}}
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-900">
                                    {{ $review->user?->name ?? 'Customer deleted' }}
                                </div>

                                <div class="mt-1 text-xs text-gray-500">
                                    {{ $review->user?->email ?? 'N/A' }}
                                </div>
                            </td>

                            {{-- Rating and Review --}}
                            <td class="max-w-sm px-5 py-4">

                                <div class="flex items-center gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}">
                                            ★
                                        </span>
                                    @endfor

                                    <span class="ml-1 text-xs font-semibold text-gray-600">
                                        {{ $review->rating }}/5
                                    </span>
                                </div>

                                <p class="mt-2 whitespace-pre-line text-sm text-gray-600">
                                    {{ $review->review ?: 'No written review.' }}
                                </p>

                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">

                                @if($review->status === 'approved')
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Approved
                                    </span>
                                @elseif($review->status === 'rejected')
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Rejected
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                        Pending
                                    </span>
                                @endif

                            </td>

                            {{-- Date --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                {{ $review->created_at->format('d M Y') }}
                                <div class="mt-1 text-xs text-gray-400">
                                    {{ $review->created_at->format('h:i A') }}
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td class="whitespace-nowrap px-5 py-4 text-right">

                                <div class="flex flex-col items-end gap-2">

                                    @if($review->status !== 'approved')
                                        <form
                                            method="POST"
                                            action="{{ route('admin.reviews.approve', $review) }}"
                                            onsubmit="return confirm('Are you sure you want to approve this review?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="text-xs font-semibold text-green-600 hover:text-green-800"
                                            >
                                                Approve
                                            </button>
                                        </form>
                                    @endif

                                    @if($review->status !== 'rejected')
                                        <form
                                            method="POST"
                                            action="{{ route('admin.reviews.reject', $review) }}"
                                            onsubmit="return confirm('Are you sure you want to reject this review?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="text-xs font-semibold text-yellow-600 hover:text-yellow-800"
                                            >
                                                Reject
                                            </button>
                                        </form>
                                    @endif

                                    <form
                                        method="POST"
                                        action="{{ route('admin.reviews.destroy', $review) }}"
                                        onsubmit="return confirm('Are you sure you want to permanently delete this review?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-xs font-semibold text-red-600 hover:text-red-800"
                                        >
                                            Delete
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="text-gray-400">
                                    <div class="mb-2 text-4xl">★</div>
                                    <p class="font-medium text-gray-600">
                                        No reviews found
                                    </p>
                                    <p class="mt-1 text-sm">
                                        Customer reviews will appear here.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($reviews->hasPages())
            <div class="border-t border-gray-200 px-5 py-4">
                {{ $reviews->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
