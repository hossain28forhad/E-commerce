@extends('layouts.admin')

@section('page_title', 'Supplier Management')
@section('content_width', 'max-w-7xl')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-red-600">
                Inventory Management
            </p>
            <h1 class="mt-1 text-2xl font-bold text-gray-900">
                Supplier Management
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage your suppliers and contact information.
            </p>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Please fix the following errors:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Add Supplier --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="text-lg font-bold text-gray-900">
            Add New Supplier
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            Enter the supplier's company and contact details.
        </p>

        <form action="{{ route('admin.suppliers.store') }}"
              method="POST"
              class="mt-5 space-y-5">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Company Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="company_name"
                           value="{{ old('company_name') }}"
                           required
                           placeholder="Enter company name"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Contact Person
                    </label>
                    <input type="text"
                           name="contact_person"
                           value="{{ old('contact_person') }}"
                           placeholder="Contact person's name"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Phone Number
                    </label>
                    <input type="text"
                           name="phone"
                           value="{{ old('phone') }}"
                           placeholder="01XXXXXXXXX"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Email Address
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="supplier@example.com"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100">
                </div>

                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Address
                    </label>
                    <input type="text"
                           name="address"
                           value="{{ old('address') }}"
                           placeholder="Supplier address"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100">
                </div>

                <div class="md:col-span-2 lg:col-span-3">
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Notes
                    </label>
                    <textarea name="notes"
                              rows="2"
                              placeholder="Additional information..."
                              class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100">{{ old('notes') }}</textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           checked
                           class="h-4 w-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                    <label class="text-sm font-medium text-gray-700">
                        Active Supplier
                    </label>
                </div>
            </div>

            <div class="flex justify-end border-t border-gray-100 pt-4">
                <button type="submit"
                        class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                    Add Supplier
                </button>
            </div>
        </form>
    </div>

    {{-- Supplier List --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    All Suppliers
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Total suppliers: {{ $suppliers->total() }}
                </p>
            </div>

            <div class="w-full sm:w-72">
                <input type="search"
                       id="supplierSearch"
                       placeholder="Search suppliers..."
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left">
                <thead class="bg-gray-50">
                    <tr class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        <th class="px-5 py-4">Supplier</th>
                        <th class="px-5 py-4">Contact</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody id="supplierTable" class="divide-y divide-gray-100">
                    @forelse($suppliers as $supplier)
                        <tr class="supplier-row align-top hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-900">
                                    {{ $supplier->company_name }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $supplier->address ?: 'No address provided' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm text-gray-800">
                                    {{ $supplier->contact_person ?: '—' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $supplier->phone ?: 'No phone' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $supplier->email ?: '—' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($supplier->is_active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <button type="button"
                                            onclick="toggleSupplierEdit({{ $supplier->id }})"
                                            class="rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-50">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.suppliers.destroy', $supplier) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this supplier?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                        {{-- Edit Form --}}
                        <tr id="supplier-edit-{{ $supplier->id }}" class="hidden bg-blue-50/40">
                            <td colspan="5" class="px-5 py-5">

                                <form action="{{ route('admin.suppliers.update', $supplier) }}"
                                      method="POST"
                                      class="space-y-4">
                                    @csrf
                                    @method('PUT')

                                    <h3 class="font-bold text-gray-900">
                                        Edit: {{ $supplier->company_name }}
                                    </h3>

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-gray-600">
                                                Company Name *
                                            </label>
                                            <input type="text"
                                                   name="company_name"
                                                   value="{{ $supplier->company_name }}"
                                                   required
                                                   class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-gray-600">
                                                Contact Person
                                            </label>
                                            <input type="text"
                                                   name="contact_person"
                                                   value="{{ $supplier->contact_person }}"
                                                   class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-gray-600">
                                                Phone
                                            </label>
                                            <input type="text"
                                                   name="phone"
                                                   value="{{ $supplier->phone }}"
                                                   class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-gray-600">
                                                Email
                                            </label>
                                            <input type="email"
                                                   name="email"
                                                   value="{{ $supplier->email }}"
                                                   class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                                        </div>

                                        <div class="md:col-span-2">
                                            <label class="mb-1 block text-xs font-semibold text-gray-600">
                                                Address
                                            </label>
                                            <input type="text"
                                                   name="address"
                                                   value="{{ $supplier->address }}"
                                                   class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                                        </div>

                                        <div class="md:col-span-2 lg:col-span-3">
                                            <label class="mb-1 block text-xs font-semibold text-gray-600">
                                                Notes
                                            </label>
                                            <textarea name="notes"
                                                      rows="2"
                                                      class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">{{ $supplier->notes }}</textarea>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <input type="checkbox"
                                                   name="is_active"
                                                   value="1"
                                                   {{ $supplier->is_active ? 'checked' : '' }}
                                                   class="h-4 w-4 rounded border-gray-300 text-red-600">
                                            <label class="text-sm font-medium text-gray-700">
                                                Active Supplier
                                            </label>
                                        </div>
                                    </div>

                                    <div class="flex justify-end gap-2 border-t border-gray-200 pt-4">
                                        <button type="button"
                                                onclick="toggleSupplierEdit({{ $supplier->id }})"
                                                class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                            Cancel
                                        </button>

                                        <button type="submit"
                                                class="rounded-lg bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700">
                                            Update Supplier
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="font-semibold text-gray-700">
                                    No suppliers found
                                </p>
                                <p class="mt-1 text-sm text-gray-500">
                                    Add your first supplier using the form above.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suppliers->hasPages())
            <div class="border-t border-gray-200 px-5 py-4">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    function toggleSupplierEdit(id) {
        const row = document.getElementById('supplier-edit-' + id);

        if (row) {
            row.classList.toggle('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('supplierSearch');

        if (!searchInput) return;

        searchInput.addEventListener('input', function () {
            const search = this.value.toLowerCase().trim();

            document.querySelectorAll('.supplier-row').forEach(function (row) {
                const text = row.innerText.toLowerCase();
                const editRow = row.nextElementSibling;

                const matched = text.includes(search);

                row.style.display = matched ? '' : 'none';

                if (editRow && editRow.id.startsWith('supplier-edit-')) {
                    editRow.style.display = matched ? '' : 'none';
                }
            });
        });
    });
</script>
@endsection
