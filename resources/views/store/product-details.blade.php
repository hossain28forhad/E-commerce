@extends('layouts.store')

@section('title', $product->name)

@section('content')

<div class="mx-auto max-w-7xl px-4 py-8">

    {{-- Breadcrumb --}}
    <div class="mb-6 text-sm text-gray-500">
        <a href="{{ route('home') }}" class="hover:text-red-600">Home</a>
        /
        <a href="{{ route('shop') }}" class="hover:text-red-600">Shop</a>
        /
        <span class="text-gray-800">{{ $product->name }}</span>
    </div>

    {{-- Product Details --}}
    <div class="grid gap-8 md:grid-cols-2">

        {{-- Product Image --}}
        <div class="rounded-xl border bg-white p-4">
            @if($product->image)
            <img
                id="mainProductImage"
                src="{{ Storage::url($product->image) }}"
                alt="{{ $product->name }}"
                class="h-[400px] w-full rounded-lg object-contain">
            @else
            <div class="flex h-[400px] items-center justify-center bg-gray-100 text-gray-400">
                No Image Available
            </div>
            @endif
        </div>

        {{-- Product Information --}}
        <div>
            <p class="mb-2 text-sm text-gray-500">
                {{ $product->category->name }}
            </p>

            <h1 class="mb-3 text-3xl font-bold">
                {{ $product->name }}
            </h1>

            <p class="mb-4 text-sm text-gray-500">
                SKU: {{ $product->sku }}
            </p>

            <div class="mb-5">
                @if($product->discount_price && $product->discount_price < $product->price)
                    <span class="text-2xl font-bold text-red-600">
                        ৳{{ number_format((float) $product->discount_price, 2) }}
                    </span>

                    <span class="ml-2 text-lg text-gray-400 line-through">
                        ৳{{ number_format((float) $product->price, 2) }}
                    </span>
                    @else
                    <span class="text-2xl font-bold text-red-600">
                        ৳{{ number_format((float) $product->price, 2) }}
                    </span>
                    @endif
            </div>

            @if($product->short_description)
            <p class="mb-5 text-gray-600">
                {{ $product->short_description }}
            </p>
            @endif

            {{-- Variation Selection --}}
            @if($product->variations->count())
            <div class="mb-5">
                <label class="mb-2 block font-semibold">
                    Select Variation
                </label>

                <select
                    id="variationSelect"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3">
                    <option value="">Choose an option</option>

                    @foreach($product->variations as $variation)
                    <option
                        value="{{ $variation->id }}"
                        data-price="{{ $variation->price ?? $product->price }}"
                        data-discount="{{ $variation->discount_price ?? $product->discount_price }}"
                        data-stock="{{ $variation->stock_quantity }}"
                        data-image="{{ $variation->image ? Storage::url($variation->image) : '' }}">
                        {{ $variation->size ?? '' }}
                        {{ $variation->size && $variation->color ? ' / ' : '' }}
                        {{ $variation->color ?? '' }}
                        - SKU: {{ $variation->sku }}
                    </option>
                    @endforeach
                </select>
            </div>
            @else
            <p class="mb-5 text-sm text-gray-600">
                Available Stock: {{ $product->stock_quantity }}
            </p>
            @endif

            {{-- Price and Stock --}}
            <div class="mb-5 rounded-lg bg-gray-50 p-4">
                <p class="mb-2">
                    Price:
                    <strong id="selectedPrice">
                        ৳{{ number_format((float) $product->effective_price, 2) }}
                    </strong>
                </p>

                <p>
                    Available Stock:
                    <strong id="selectedStock">
                        {{ $product->stock_quantity }}
                    </strong>
                </p>
            </div>

            {{-- Quantity --}}
            <div class="mb-5">
                <label class="mb-2 block font-semibold">Quantity</label>

                <input
                    type="number"
                    id="quantity"
                    value="1"
                    min="1"
                    max="{{ $product->stock_quantity }}"
                    class="w-28 rounded-lg border border-gray-300 px-4 py-3">
            </div>

            {{-- Add to Cart (next module) --}}

            <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">
                @csrf

                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if($product->variations->count())
                <input type="hidden" name="variation_id" id="variationId">

                <p id="variationError" class="mb-2 hidden text-sm text-red-600">
                    Please select a variation first.
                </p>
                @endif

                {{-- Quantity অবশ্যই Form-এর ভিতরে থাকবে --}}
                <div class="mb-5">
                    <label class="mb-2 block font-semibold">Quantity</label>

                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        value="1"
                        min="1"
                        max="{{ $product->stock_quantity }}"
                        required
                        class="w-28 rounded-lg border border-gray-300 px-4 py-3">
                </div>

                <button
                    type="submit"
                    class="rounded-lg bg-red-600 px-8 py-3 font-semibold text-white hover:bg-red-700">
                    Add to Cart
                </button>
            </form>


        </div>
    </div>

    {{-- Description --}}
    @if($product->description)
    <div class="mt-12 rounded-xl border bg-white p-6">
        <h2 class="mb-4 text-xl font-bold">Product Description</h2>

        <div class="whitespace-pre-line text-gray-600">
            {{ $product->description }}
        </div>
    </div>
    @endif

    {{-- Related Products --}}
    @if($relatedProducts->count())
    <div class="mt-12">
        <h2 class="mb-6 text-2xl font-bold">Related Products</h2>

        <div class="grid grid-cols-2 gap-5 md:grid-cols-4">
            @foreach($relatedProducts as $related)
            <a
                href="{{ route('products.show', $related->slug) }}"
                class="rounded-xl border bg-white p-3 hover:shadow-md">
                @if($related->image)
                <img
                    src="{{ Storage::url($related->image) }}"
                    alt="{{ $related->name }}"
                    class="mb-3 h-40 w-full rounded-lg object-contain">
                @else
                <div class="mb-3 flex h-40 items-center justify-center bg-gray-100 text-gray-400">
                    No Image
                </div>
                @endif

                <h3 class="font-semibold">{{ $related->name }}</h3>

                <p class="mt-2 font-bold text-red-600">
                    ৳{{ number_format((float) $related->effective_price, 2) }}
                </p>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>

@endsection


@push('scripts')
<script>
    window.addEventListener('jquery:ready', function() {

        const $ = window.jQuery;

        $('#variationSelect').on('change', function() {
            const option = $(this).find(':selected');

            if (!option.val()) {
                $('#variationId').val('');
                return;
            }

            $('#variationId').val(option.val());

            const price = parseFloat(option.data('price')) || 0;
            const discount = parseFloat(option.data('discount'));
            const stock = parseInt(option.data('stock')) || 0;

            const effectivePrice = discount > 0 && discount < price ?
                discount :
                price;

            $('#selectedPrice').text('৳' + effectivePrice.toFixed(2));
            $('#selectedStock').text(stock);

            $('#quantity').val(1).attr('max', stock);

            const image = option.data('image');

            if (image) {
                $('#mainProductImage').attr('src', image);
            }
        });

        $('#addToCartForm').on('submit', function(e) {

            const variationSelect = $('#variationSelect');

            if (variationSelect.length && !variationSelect.val()) {
                e.preventDefault();

                $('#variationError').removeClass('hidden');

                return false;
            }

            $('#variationError').addClass('hidden');
        });

    });
</script>

@endpush