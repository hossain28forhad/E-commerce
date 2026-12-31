@extends('layouts.admin')

@section('title', 'Product Questions')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Product Questions & Answers
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage customer questions and provide product answers.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Back to Dashboard
        </a>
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

    {{-- Search and Filter --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <form action="{{ route('admin.questions.index') }}" method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search question, product or customer..."
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Question Status
                </label>

                <select
                    name="status"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:outline-none">

                    <option value="">All Statuses</option>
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
                    class="rounded-lg bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700">
                    Filter
                </button>

                <a
                    href="{{ route('admin.questions.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Questions List --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">
                Customer Questions
                <span class="ml-1 text-sm font-normal text-gray-500">
                    ({{ $questions->total() }})
                </span>
            </h2>
        </div>

        @forelse($questions as $question)

            <div class="border-b border-gray-100 p-5 last:border-b-0">

                {{-- Question Header --}}
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">

                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center gap-2">

                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $question->status === 'pending'
                                    ? 'bg-yellow-100 text-yellow-700'
                                    : ($question->status === 'approved'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-700') }}">
                                {{ ucfirst($question->status) }}
                            </span>

                            <span class="text-xs text-gray-400">
                                #{{ $question->id }}
                            </span>

                        </div>

                        <h3 class="mt-3 text-base font-semibold text-gray-800">
                            {{ $question->question }}
                        </h3>

                        <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500">
                            <span>
                                Product: {{ $question->product->name ?? 'Deleted Product' }}
                            </span>

                            <span>
                                Customer: {{ $question->user->name ?? 'Deleted Customer' }}
                            </span>

                            <span>
                                {{ $question->created_at->format('d M Y, h:i A') }}
                            </span>
                        </div>

                    </div>

                </div>

                {{-- Existing Answer --}}
                @if($question->answer)
                    <div class="mt-4 rounded-lg border border-blue-100 bg-blue-50 p-4">

                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-blue-700">
                            Admin Answer
                        </p>

                        <p class="whitespace-pre-line text-sm text-gray-700">
                            {{ $question->answer }}
                        </p>

                        @if($question->answeredBy)
                            <p class="mt-2 text-xs text-gray-500">
                                Answered by: {{ $question->answeredBy->name }}

                                @if($question->answered_at)
                                    · {{ $question->answered_at->format('d M Y, h:i A') }}
                                @endif
                            </p>
                        @endif

                    </div>
                @endif

                {{-- Answer Form --}}
                <div class="mt-4">

                    <form
                        action="{{ route('admin.questions.answer', $question) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            {{ $question->answer ? 'Update Answer' : 'Write Answer' }}
                        </label>

                        <textarea
                            name="answer"
                            rows="3"
                            required
                            minlength="2"
                            maxlength="3000"
                            placeholder="Write your answer..."
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:outline-none">{{ old('answer', $question->answer) }}</textarea>

                        @if($errors->any() && old('_question_id') == $question->id)
                            <p class="mt-1 text-sm text-red-600">
                                {{ $errors->first('answer') }}
                            </p>
                        @endif

                        <button
                            type="submit"
                            class="mt-3 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                            {{ $question->answer ? 'Update Answer' : 'Submit Answer & Approve' }}
                        </button>

                    </form>

                </div>

                {{-- Action Buttons --}}
                <div class="mt-4 flex flex-wrap gap-2">

                    @if($question->status !== 'approved')
                        <form action="{{ route('admin.questions.approve', $question) }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="rounded-lg border border-green-300 px-4 py-2 text-xs font-semibold text-green-700 hover:bg-green-50">
                                Approve
                            </button>
                        </form>
                    @endif

                    @if($question->status !== 'rejected')
                        <form action="{{ route('admin.questions.reject', $question) }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="rounded-lg border border-yellow-300 px-4 py-2 text-xs font-semibold text-yellow-700 hover:bg-yellow-50">
                                Reject
                            </button>
                        </form>
                    @endif

                    <form
                        action="{{ route('admin.questions.destroy', $question) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this question?')">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="rounded-lg border border-red-300 px-4 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        @empty

            <div class="px-5 py-16 text-center">
                <div class="mb-3 text-4xl text-gray-300">?</div>

                <h3 class="font-semibold text-gray-700">
                    No Questions Found
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Customer product questions will appear here.
                </p>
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
