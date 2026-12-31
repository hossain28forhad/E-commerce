@extends('layouts.guest')

@section('title', 'My Product Questions')

@section('content')

<div class="mx-auto max-w-6xl px-4 py-10">

    {{-- Header --}}
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                My Product Questions
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                View your submitted questions and admin answers.
            </p>
        </div>

        <a href="{{ route('customer.account') }}"
           class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Back to My Account
        </a>

    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Questions --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">
                My Questions
                <span class="ml-1 text-sm font-normal text-gray-500">
                    ({{ $questions->total() }})
                </span>
            </h2>
        </div>

        @forelse($questions as $question)

            <div class="border-b border-gray-100 p-5 last:border-b-0">

                {{-- Product Information --}}
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                    <div>
                        <a
                            href="{{ route('products.show', $question->product->slug) }}"
                            class="font-semibold text-gray-800 hover:text-red-600">

                            {{ $question->product->name }}

                        </a>

                        <p class="mt-1 text-xs text-gray-500">
                            Asked on {{ $question->created_at->format('d M Y, h:i A') }}
                        </p>
                    </div>

                    <span class="w-fit rounded-full px-3 py-1 text-xs font-semibold
                        {{ $question->status === 'pending'
                            ? 'bg-yellow-100 text-yellow-700'
                            : ($question->status === 'approved'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-red-100 text-red-700') }}">

                        {{ ucfirst($question->status) }}

                    </span>

                </div>

                {{-- Customer Question --}}
                <div class="mt-4 rounded-lg border border-gray-200 bg-gray-50 p-4">

                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">
                        Your Question
                    </p>

                    <p class="whitespace-pre-line text-sm leading-6 text-gray-700">
                        {{ $question->question }}
                    </p>

                </div>

                {{-- Admin Answer --}}
                @if($question->status === 'approved' && $question->answer)

                    <div class="mt-3 rounded-lg border border-green-100 bg-green-50 p-4">

                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-green-700">
                            Admin Answer
                        </p>

                        <p class="whitespace-pre-line text-sm leading-6 text-gray-700">
                            {{ $question->answer }}
                        </p>

                        @if($question->answeredBy)
                            <p class="mt-2 text-xs text-gray-500">
                                Answered by {{ $question->answeredBy->name }}

                                @if($question->answered_at)
                                    · {{ $question->answered_at->format('d M Y, h:i A') }}
                                @endif
                            </p>
                        @endif

                    </div>

                @elseif($question->status === 'pending')

                    <p class="mt-3 text-sm text-yellow-700">
                        Your question is waiting for admin approval.
                    </p>

                @elseif($question->status === 'rejected')

                    <p class="mt-3 text-sm text-red-600">
                        Your question was rejected.
                    </p>

                @endif

                {{-- Delete Pending Question --}}
                @if($question->status === 'pending')

                    <div class="mt-4">

                        <form
                            action="{{ route('customer.questions.destroy', $question) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this question?')">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="rounded-lg border border-red-300 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50">

                                Delete Question

                            </button>

                        </form>

                    </div>

                @endif

            </div>

        @empty

            <div class="px-5 py-16 text-center">

                <div class="mb-3 text-4xl text-gray-300">?</div>

                <h3 class="font-semibold text-gray-700">
                    No Questions Yet
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    You have not asked any product questions.
                </p>

                <a
                    href="{{ route('shop') }}"
                    class="mt-5 inline-flex rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">

                    Browse Products

                </a>

            </div>

        @endforelse

        {{-- Pagination --}}
        @if($questions->hasPages())

            <div class="border-t border-gray-200 px-5 py-4">
                {{ $questions->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
