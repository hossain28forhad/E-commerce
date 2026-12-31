@extends('layouts.store')

@section('title', 'Frequently Asked Questions')

@section('content')

<div class="mx-auto max-w-5xl px-4 py-10">

    <div class="mb-10 text-center">
        <h1 class="mb-3 text-3xl font-bold text-gray-900">
            Frequently Asked Questions
        </h1>

        <p class="text-gray-500">
            Find answers to common questions about our store, products and orders.
        </p>
    </div>

    {{-- Search and Category Filter --}}
    <form action="{{ route('faqs.index') }}" method="GET"
        class="mb-8 grid gap-3 rounded-xl border bg-white p-5 md:grid-cols-3">

        <div class="md:col-span-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search your question..."
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none">
        </div>

        <div>
            <select
                name="category"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none">

                <option value="">All Categories</option>

                @foreach($categories as $category)
                    <option value="{{ $category }}"
                        @selected(request('category') == $category)>
                        {{ $category }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="flex gap-2 md:col-span-3">
            <button type="submit"
                class="rounded-lg bg-red-600 px-6 py-2.5 font-semibold text-white hover:bg-red-700">
                Search
            </button>

            <a href="{{ route('faqs.index') }}"
                class="rounded-lg border border-gray-300 px-6 py-2.5 font-semibold text-gray-700 hover:bg-gray-50">
                Reset
            </a>
        </div>
    </form>

    {{-- FAQ List --}}
    <div class="space-y-4">

        @forelse($faqs as $faq)

            <details class="group rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-gray-900">

                    <span>{{ $faq->question }}</span>

                    <span class="text-xl text-red-600 transition-transform group-open:rotate-45">
                        +
                    </span>

                </summary>

                <div class="mt-4 border-t border-gray-100 pt-4">

                    @if($faq->category)
                        <span class="mb-3 inline-block rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">
                            {{ $faq->category }}
                        </span>
                    @endif

                    <div class="whitespace-pre-line text-sm leading-7 text-gray-600">
                        {{ $faq->answer }}
                    </div>

                </div>

            </details>

        @empty

            <div class="rounded-xl border bg-white px-6 py-12 text-center">
                <h3 class="mb-2 text-xl font-semibold text-gray-800">
                    No FAQs Found
                </h3>

                <p class="text-gray-500">
                    We couldn't find any questions matching your search.
                </p>

                <a href="{{ route('faqs.index') }}"
                    class="mt-4 inline-block font-semibold text-red-600 hover:underline">
                    View All FAQs
                </a>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="mt-8">
        {{ $faqs->links() }}
    </div>

</div>

@endsection
