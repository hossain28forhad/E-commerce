@extends('layouts.admin')

@section('page_title', 'Create Purchase')
@section('content_width', 'max-w-7xl')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-red-600">Inventory Management</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-900">Create Purchase</h1>
            <p class="mt-1 text-sm text-gray-500">Create a new supplier purchase order.</p>
        </div>

        <a href="{{ route('admin.purchases.index') }}"
           class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Back to Purchases
        </a>
    </div>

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

    <form action="{{ route('admin.purchases.store') }}" method="POST" id="purchaseForm">
        @csrf

        {{-- Purchase Information --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-lg font-bold text-gray-900">Purchase Information</h2>

            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Supplier <span class="text-red-500">*</span>
                    </label>

                    <select name="supplier_id" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-red-500 focus:outline-none">
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->company_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Purchase Date <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           name="purchase_date"
                           value="{{ old('purchase_date', now()->format('Y-m-d')) }}"
                           required
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-red-500 focus:outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Notes
                    </label>

                    <textarea name="notes" rows="2"
                              placeholder="Optional purchase notes..."
                              class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-red-500 focus:outline-none">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Purchase Items --}}
        <div class="mt-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Purchase Items</h2>
                    <p class="mt-1 text-sm text-gray-500">Add products and purchase quantities.</p>
                </div>

                <button type="button" id="addItem"
                        class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                    + Add Product
                </button>
            </div>

            <div id="purchaseItems" class="mt-5 space-y-4"></div>

            <div class="mt-6 flex justify-end border-t border-gray-200 pt-5">
                <div class="w-full max-w-sm space-y-2">
                    <div class="flex justify-between text-sm text-gray-500">
                        <span>Total Items</span>
                        <span id="totalItems">0</span>
                    </div>

                    <div class="flex justify-between text-lg font-bold text-gray-900">
                        <span>Grand Total</span>
                        <span>৳ <span id="grandTotal">0.00</span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="mt-6 flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('admin.purchases.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-5 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Cancel
            </a>

            <button type="submit"
                    class="rounded-lg bg-red-600 px-6 py-3 text-sm font-semibold text-white hover:bg-red-700">
                Create Purchase
            </button>
        </div>
    </form>
</div>

{{-- Product Data --}}
<script type="application/json" id="purchaseProductData">
@json($products->map(function ($product) {
    return [
        'id' => $product->id,
        'name' => $product->name,
        'sku' => $product->sku,
        'has_variations' => $product->variations->isNotEmpty(),
        'variations' => $product->variations->map(function ($variation) {
            return [
                'id' => $variation->id,
                'sku' => $variation->sku,
                'size' => $variation->size,
                'color' => $variation->color,
                'stock' => $variation->stock_quantity,
                'active' => $variation->is_active,
            ];
        })->values(),
    ];
})->values())
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const products = JSON.parse(
        document.getElementById('purchaseProductData').textContent
    );

    const container = document.getElementById('purchaseItems');
    const addButton = document.getElementById('addItem');

    let rowIndex = 0;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function addRow() {
        const index = rowIndex++;

        const productOptions = products.map(product => `
            <option value="${product.id}">
                ${escapeHtml(product.name)} (${escapeHtml(product.sku || 'No SKU')})
            </option>
        `).join('');

        const row = document.createElement('div');

        row.className = 'purchase-item-row rounded-xl border border-gray-200 bg-gray-50 p-4';

        row.innerHTML = `
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-bold text-gray-800">Purchase Item</h3>
                <button type="button" class="remove-item text-sm font-semibold text-red-600 hover:text-red-700">
                    Remove
                </button>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">

                <div class="lg:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold text-gray-600">Product</label>
                    <select name="items[${index}][product_id]" required
                            class="product-select w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm">
                        <option value="">Select Product</option>
                        ${productOptions}
                    </select>
                </div>

                <div class="variation-wrapper hidden">
                    <label class="mb-1.5 block text-xs font-semibold text-gray-600">Variation</label>
                    <select name="items[${index}][variation_id]"
                            class="variation-select w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm">
                        <option value="">Select Variation</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-600">Quantity</label>
                    <input type="number" min="1" max="1000000" required
                           name="items[${index}][quantity]" value="1"
                           class="quantity-input w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-600">Unit Cost (৳)</label>
                    <input type="number" min="0" max="9999999999" step="0.01" required
                           name="items[${index}][unit_cost]" value="0.00"
                           class="cost-input w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm">
                </div>

                <div class="flex items-end justify-between rounded-lg bg-white px-3 py-2.5 lg:col-span-2">
                    <span class="text-sm font-medium text-gray-500">Line Total</span>
                    <strong class="line-total text-base text-gray-900">৳ 0.00</strong>
                </div>
            </div>
        `;

        container.appendChild(row);

        row.querySelector('.remove-item').addEventListener('click', function () {
            row.remove();
            calculateTotal();
        });

        row.querySelector('.product-select').addEventListener('change', function () {
            updateVariations(row, this.value);
        });

        row.querySelector('.variation-select').addEventListener('change', function () {
            const selectedProduct = products.find(p =>
                String(p.id) === row.querySelector('.product-select').value
            );

            const variation = selectedProduct?.variations.find(v =>
                String(v.id) === this.value
            );

            if (variation) {
                row.querySelector('.cost-input').value = '0.00';
            }
        });

        row.querySelectorAll('.quantity-input, .cost-input').forEach(input => {
            input.addEventListener('input', calculateTotal);
        });

        calculateTotal();
    }

    function updateVariations(row, productId) {
        const product = products.find(p => String(p.id) === String(productId));

        const wrapper = row.querySelector('.variation-wrapper');
        const select = row.querySelector('.variation-select');

        select.innerHTML = '<option value="">Select Variation</option>';
        select.required = false;

        if (!product || !product.has_variations) {
            wrapper.classList.add('hidden');
            select.value = '';
            calculateTotal();
            return;
        }

        wrapper.classList.remove('hidden');
        select.required = true;

        product.variations.filter(v => v.active).forEach(variation => {
            const option = document.createElement('option');
            option.value = variation.id;

            option.textContent = [
                variation.size,
                variation.color,
                variation.sku
            ].filter(Boolean).join(' / ');

            select.appendChild(option);
        });

        calculateTotal();
    }

    function calculateTotal() {
        let total = 0;
        let itemCount = 0;

        container.querySelectorAll('.purchase-item-row').forEach(row => {
            const quantity = Number(row.querySelector('.quantity-input').value) || 0;
            const cost = Number(row.querySelector('.cost-input').value) || 0;

            const lineTotal = quantity * cost;

            row.querySelector('.line-total').textContent =
                '৳ ' + lineTotal.toFixed(2);

            total += lineTotal;
            itemCount += 1;
        });

        document.getElementById('grandTotal').textContent = total.toFixed(2);
        document.getElementById('totalItems').textContent = itemCount;
    }

    addButton.addEventListener('click', addRow);

    document.getElementById('purchaseForm').addEventListener('submit', function (event) {
        if (container.querySelectorAll('.purchase-item-row').length === 0) {
            event.preventDefault();
            alert('Please add at least one purchase item.');
        }
    });

    addRow();
});
</script>
@endsection
