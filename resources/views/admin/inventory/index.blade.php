@extends('layouts.admin')

@section('page_title', 'Inventory Management')
@section('content_width', 'max-w-7xl')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Inventory Management</h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage product and variation stock independently.
            </p>
        </div>

        <a href="{{ route('admin.inventory.export') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700">

            <i class="fa-solid fa-file-csv"></i>
            Export CSV
        </a>

        <a href="{{ route('admin.inventory.history') }}"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            View Stock History →
        </a>
    </div>

    {{-- Statistics --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Total Stock Units</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">
                {{ number_format($totalStock) }}
            </p>
        </div>

        <div class="rounded-xl border border-orange-200 bg-white p-5">
            <p class="text-sm text-gray-500">Low Stock Items</p>
            <p class="mt-2 text-3xl font-bold text-orange-600">
                {{ number_format($lowStock) }}
            </p>
        </div>

        <div class="rounded-xl border border-red-200 bg-white p-5">
            <p class="text-sm text-gray-500">Out of Stock Items</p>
            <p class="mt-2 text-3xl font-bold text-red-600">
                {{ number_format($outOfStock) }}
            </p>
        </div>
    </div>

    {{-- Stock Adjustment --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-900">Stock Adjustment</h2>
        <p class="mt-1 text-sm text-gray-500">
            Select a product and adjust its stock or a specific variation.
        </p>

        <form id="stockAdjustmentForm" class="mt-6 space-y-5">
            @csrf

            <div class="grid gap-5 md:grid-cols-2">

                {{-- Product --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Select Product
                    </label>

                    <select name="product_id" id="stockProduct"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                        required>
                        <option value="">Choose a product</option>

                        @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            data-stock="{{ $product->stock_quantity }}"
                            data-has-variations="{{ $product->variations->isNotEmpty() ? '1' : '0' }}">
                            {{ $product->name }} ({{ $product->sku }})
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Variation --}}
                <div id="variationWrapper" class="hidden">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Select Variation
                    </label>

                    <select name="variation_id" id="stockVariation"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                        <option value="">Choose a variation</option>

                        @foreach($products as $product)
                        @foreach($product->variations as $variation)
                        <option value="{{ $variation->id }}"
                            data-product-id="{{ $product->id }}"
                            data-stock="{{ $variation->stock_quantity }}">
                            {{ $variation->size ?: 'No Size' }}
                            /
                            {{ $variation->color ?: 'No Color' }}
                            — {{ $variation->sku }}
                            (Stock: {{ $variation->stock_quantity }})
                        </option>
                        @endforeach
                        @endforeach
                    </select>
                </div>

                {{-- Current Stock --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Current Stock
                    </label>

                    <input type="text" id="currentStock"
                        value="Select a product"
                        class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm"
                        readonly>
                </div>

                {{-- Action --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Adjustment Type
                    </label>

                    <select name="action" id="stockAction"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                        required>
                        <option value="add">Add Stock (+)</option>
                        <option value="remove">Remove Stock (-)</option>
                        <option value="set">Set Exact Stock (=)</option>
                    </select>
                </div>

                {{-- Quantity --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Quantity
                    </label>

                    <input type="number" name="quantity"
                        min="0" max="1000000"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                        placeholder="Enter quantity" required>
                </div>

                {{-- Reason --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Reason
                    </label>

                    <select name="reason"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                        required>
                        <option value="purchase">New Purchase</option>
                        <option value="return">Customer Return</option>
                        <option value="damage">Damaged Products</option>
                        <option value="correction">Stock Correction</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                {{-- Note --}}
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Note (Optional)
                    </label>

                    <input type="text" name="note" maxlength="1000"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                        placeholder="Write a short note">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" id="adjustStockButton"
                    class="rounded-lg bg-red-600 px-6 py-3 text-sm font-semibold text-white hover:bg-red-700">
                    Update Stock
                </button>
            </div>
        </form>
    </div>

    {{-- Product and Variation Overview --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-bold text-gray-900">
                Product & Variation Stock Overview
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">SKU</th>
                        <th class="px-6 py-4">Variation</th>
                        <th class="px-6 py-4">Available Stock</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($products as $product)

                    @if($product->variations->isNotEmpty())

                    @foreach($product->variations as $variation)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-semibold text-gray-900">
                            {{ $product->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-500">
                            {{ $variation->sku }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $variation->size ?: '—' }}
                            /
                            {{ $variation->color ?: '—' }}
                        </td>

                        <td class="px-6 py-4 font-bold">
                            {{ number_format($variation->stock_quantity) }}
                        </td>

                        <td class="px-6 py-4">
                            @if(!$variation->is_active)
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                Inactive
                            </span>
                            @elseif($variation->stock_quantity <= 0)
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                Out of Stock
                                </span>
                                @elseif($variation->stock_quantity <= config('inventory.low_stock_threshold', 5))
                                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                                    Low Stock
                                    </span>
                                    @else
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        In Stock
                                    </span>
                                    @endif
                        </td>
                    </tr>
                    @endforeach

                    @else

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-semibold text-gray-900">
                            {{ $product->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-500">
                            {{ $product->sku }}
                        </td>

                        <td class="px-6 py-4 text-gray-400">No Variation</td>

                        <td class="px-6 py-4 font-bold">
                            {{ number_format($product->stock_quantity) }}
                        </td>

                        <td class="px-6 py-4">
                            @if($product->stock_quantity <= 0)
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                Out of Stock
                                </span>
                                @elseif($product->stock_quantity <= config('inventory.low_stock_threshold', 5))
                                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                                    Low Stock
                                    </span>
                                    @else
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        In Stock
                                    </span>
                                    @endif
                        </td>
                    </tr>

                    @endif

                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                            No products found.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.addEventListener('jquery:ready', function() {
        const $ = window.jQuery;

        const form = $('#stockAdjustmentForm');
        const productSelect = $('#stockProduct');
        const variationSelect = $('#stockVariation');
        const variationWrapper = $('#variationWrapper');
        const currentStock = $('#currentStock');
        const button = $('#adjustStockButton');

        function updateCurrentStock() {
            const productOption = productSelect.find(':selected');
            const variationId = variationSelect.val();

            if (variationWrapper.is(':visible')) {
                const variationOption = variationSelect.find(':selected');

                currentStock.val(
                    variationId ?
                    variationOption.data('stock') :
                    'Select a variation'
                );

                return;
            }

            const stock = productOption.data('stock');

            currentStock.val(
                productSelect.val() ? stock : 'Select a product'
            );
        }

        productSelect.on('change', function() {
            const productId = $(this).val();
            const hasVariations = $(this).find(':selected').data('has-variations') == 1;

            variationSelect.val('');

            variationSelect.find('option').each(function() {
                const option = $(this);

                if (!option.val()) {
                    option.prop('hidden', false);
                    return;
                }

                option.prop(
                    'hidden',
                    option.data('product-id') != productId
                );
            });

            if (hasVariations) {
                variationWrapper.removeClass('hidden');
                variationSelect.prop('required', true);
            } else {
                variationWrapper.addClass('hidden');
                variationSelect.prop('required', false);
            }

            updateCurrentStock();
        });

        variationSelect.on('change', updateCurrentStock);

        form.on('submit', function(e) {
            e.preventDefault();

            if (variationWrapper.is(':visible') && !variationSelect.val()) {
                if (window.Swal) {
                    Swal.fire('Select Variation', 'Please select a product variation.', 'warning');
                } else {
                    alert('Please select a product variation.');
                }
                return;
            }

            const formData = new FormData(this);

            button.prop('disabled', true).text('Updating...');

            $.ajax({
                url: @json(route('admin.inventory.adjust')),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (window.Swal) {
                        Swal.fire('Success', response.message, 'success')
                            .then(() => window.location.reload());
                    } else {
                        alert(response.message);
                        window.location.reload();
                    }
                },
                error: function(xhr) {
                    let message = xhr.responseJSON?.message || 'Unable to update stock.';

                    if (xhr.responseJSON?.errors) {
                        message = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    }

                    if (window.Swal) {
                        Swal.fire('Error', message, 'error');
                    } else {
                        alert(message);
                    }
                },
                complete: function() {
                    button.prop('disabled', false).text('Update Stock');
                }
            });
        });
    });
</script>
@endpush