@extends('layouts.admin')

@section('title', 'FAQ Management')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">FAQ Management</h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage frequently asked questions for your store.
            </p>
        </div>

        <button type="button"
                onclick="document.getElementById('addFaqModal').classList.remove('hidden')"
                class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
            + Add FAQ
        </button>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="rounded-lg bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Search and Filter --}}
    <form method="GET" action="{{ route('admin.faqs.index') }}"
          class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 sm:flex-row">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search question, answer or category..."
               class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none">

        <select name="status"
                class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none">
            <option value="">All Status</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>

        <button type="submit"
                class="rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-700">
            Filter
        </button>

        <a href="{{ route('admin.faqs.index') }}"
           class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Reset
        </a>
    </form>

    {{-- FAQ Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Question</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4">Order</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($faqs as $faq)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $faqs->firstItem() + $loop->index }}
                            </td>

                            <td class="max-w-md px-5 py-4">
                                <p class="font-semibold text-gray-900">
                                    {{ $faq->question }}
                                </p>
                                <p class="mt-1 truncate text-xs text-gray-500">
                                    {{ $faq->answer }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $faq->category ?: 'General' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $faq->sort_order }}
                            </td>

                            <td class="px-5 py-4">
                                <form action="{{ route('admin.faqs.toggle-status', $faq) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="rounded-full px-3 py-1 text-xs font-semibold
                                            {{ $faq->is_active
                                                ? 'bg-green-100 text-green-700'
                                                : 'bg-gray-100 text-gray-600' }}">
                                        {{ $faq->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <button type="button"
                                            onclick="openEditFaqModal({{ json_encode([
                                                'id' => $faq->id,
                                                'question' => $faq->question,
                                                'answer' => $faq->answer,
                                                'category' => $faq->category,
                                                'sort_order' => $faq->sort_order,
                                                'is_active' => $faq->is_active,
                                            ]) }})"
                                            class="rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-50">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.faqs.destroy', $faq) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this FAQ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-gray-500">
                                No FAQs found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 px-5 py-4">
            {{ $faqs->links() }}
        </div>
    </div>
</div>

{{-- Add FAQ Modal --}}
<div id="addFaqModal"
     class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 p-4">
    <div class="mx-auto mt-10 max-w-xl rounded-xl bg-white p-6 shadow-xl">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">Add New FAQ</h2>
            <button type="button"
                    onclick="closeFaqModal('addFaqModal')"
                    class="text-2xl text-gray-400 hover:text-gray-700">&times;</button>
        </div>

        <form action="{{ route('admin.faqs.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-700">Question</label>
                <input type="text" name="question" required maxlength="255"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-700">Answer</label>
                <textarea name="answer" rows="4" required maxlength="10000"
                          class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm"></textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-700">Category</label>
                <input type="text" name="category" maxlength="100"
                       placeholder="e.g. Orders, Payments, Delivery"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-700">Sort Order</label>
                    <input type="number" name="sort_order" min="0" value="0"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
                </div>

                <div class="flex items-center gap-2 pt-7">
                    <input type="checkbox" name="is_active" value="1" checked
                           class="h-4 w-4 rounded border-gray-300 text-red-600">
                    <label class="text-sm text-gray-700">Active</label>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="closeFaqModal('addFaqModal')"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">
                    Cancel
                </button>

                <button type="submit"
                        class="rounded-lg bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700">
                    Save FAQ
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Edit FAQ Modal --}}
<div id="editFaqModal"
     class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 p-4">
    <div class="mx-auto mt-10 max-w-xl rounded-xl bg-white p-6 shadow-xl">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">Edit FAQ</h2>
            <button type="button"
                    onclick="closeFaqModal('editFaqModal')"
                    class="text-2xl text-gray-400 hover:text-gray-700">&times;</button>
        </div>

        <form id="editFaqForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-700">Question</label>
                <input type="text" id="editQuestion" name="question" required maxlength="255"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-700">Answer</label>
                <textarea id="editAnswer" name="answer" rows="4" required maxlength="10000"
                          class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm"></textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-700">Category</label>
                <input type="text" id="editCategory" name="category" maxlength="100"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-700">Sort Order</label>
                    <input type="number" id="editSortOrder" name="sort_order" min="0"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
                </div>

                <div class="flex items-center gap-2 pt-7">
                    <input type="checkbox" id="editIsActive" name="is_active" value="1"
                           class="h-4 w-4 rounded border-gray-300 text-red-600">
                    <label class="text-sm text-gray-700">Active</label>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="closeFaqModal('editFaqModal')"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">
                    Cancel
                </button>

                <button type="submit"
                        class="rounded-lg bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700">
                    Update FAQ
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function closeFaqModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function openEditFaqModal(faq) {
        const form = document.getElementById('editFaqForm');

        form.action = "{{ url('/admin/faqs') }}/" + faq.id;

        document.getElementById('editQuestion').value = faq.question;
        document.getElementById('editAnswer').value = faq.answer;
        document.getElementById('editCategory').value = faq.category || '';
        document.getElementById('editSortOrder').value = faq.sort_order;
        document.getElementById('editIsActive').checked = faq.is_active;

        document.getElementById('editFaqModal').classList.remove('hidden');
    }
</script>
@endsection
