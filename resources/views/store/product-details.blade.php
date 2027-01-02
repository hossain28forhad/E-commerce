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

    @if($errors->any())
    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="list-inside list-disc">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Product Details --}}
    <div class="grid gap-8 md:grid-cols-2">

        {{-- Product Image Gallery --}}
        <div class="rounded-xl border border-gray-200 bg-white p-4">

            @php
                $mainImage = $product->image
                    ? Storage::url($product->image)
                    : ($product->images->first()
                        ? Storage::url($product->images->first()->image)
                        : null);
            @endphp

            @if($mainImage)

                {{-- Main Product Image --}}
                <div class="flex h-[400px] items-center justify-center overflow-hidden rounded-lg bg-gray-50">
                    <img
                        id="mainProductImage"
                        src="{{ $mainImage }}"
                        alt="{{ $product->name }}"
                        class="h-full w-full object-contain transition duration-300">
                </div>

                {{-- Gallery Thumbnails --}}
                <div class="mt-4 flex flex-wrap gap-3">

                    {{-- Main Image Thumbnail --}}
                    @if($product->image)
                    <button
                        type="button"
                        class="gallery-thumbnail h-20 w-20 overflow-hidden rounded-lg border-2 border-red-500 p-1"
                        data-image="{{ Storage::url($product->image) }}">

                        <img
                            src="{{ Storage::url($product->image) }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-contain">
                    </button>
                    @endif

                    {{-- Additional Gallery Images --}}
                    @foreach($product->images as $galleryImage)
                    <button
                        type="button"
                        class="gallery-thumbnail h-20 w-20 overflow-hidden rounded-lg border-2 border-transparent p-1 transition hover:border-red-400"
                        data-image="{{ Storage::url($galleryImage->image) }}">

                        <img
                            src="{{ Storage::url($galleryImage->image) }}"
                            alt="{{ $product->name }} Gallery Image"
                            class="h-full w-full object-contain">
                    </button>
                    @endforeach

                </div>

            @else

                <div class="flex h-[400px] items-center justify-center rounded-lg bg-gray-100 text-gray-400">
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

            <p class="mb-3 text-sm text-gray-500">
                SKU: {{ $product->sku }}
            </p>

            {{-- Product Rating Summary --}}
            <div class="mb-5 flex flex-wrap items-center gap-2">
                <div class="flex items-center">
                    @for($i = 1; $i <= 5; $i++)
                    <span class="{{ $i <= round($averageRating) ? 'text-yellow-400' : 'text-gray-300' }} text-lg">
                        ★
                    </span>
                    @endfor
                </div>

                <span class="text-sm font-semibold text-gray-700">
                    {{ number_format($averageRating, 1) }}/5
                </span>

                <a href="#product-reviews" class="text-sm text-red-600 hover:underline">
                    ({{ $reviewCount }} {{ Str::plural('Review', $reviewCount) }})
                </a>
            </div>

            {{-- Price --}}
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

                <p id="variationError" class="mt-2 hidden text-sm text-red-600">
                    Please select a variation first.
                </p>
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

            {{-- Add to Wishlist --}}
            @auth
                @if(auth()->user()->isCustomer())
                <form
                    action="{{ route('customer.wishlist.store', $product->id) }}"
                    method="POST"
                    class="mb-4">

                    @csrf

                    <button
                        type="submit"
                        class="w-full rounded-lg border border-pink-500 px-6 py-3 font-semibold text-pink-600 hover:bg-pink-50">
                        ♡ Add to Wishlist
                    </button>
                </form>
                @endif
            @else
                <a
                    href="{{ route('login') }}"
                    class="mb-4 block rounded-lg border border-pink-500 px-6 py-3 text-center font-semibold text-pink-600 hover:bg-pink-50">
                    ♡ Login to Add Wishlist
                </a>
            @endauth

            {{-- Add to Compare --}}
            <form
                action="{{ route('compare.store', $product->id) }}"
                method="POST"
                class="mb-4">

                @csrf

                <button
                    type="submit"
                    class="w-full rounded-lg border border-blue-500 px-6 py-3 font-semibold text-blue-600 transition hover:bg-blue-50">
                    ⇄ Add to Compare
                </button>
            </form>

            {{-- Add to Cart --}}
            <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">

                @csrf

                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if($product->variations->count())
                <input type="hidden" name="variation_id" id="variationId">
                @endif

                <div class="mb-5">
                    <label class="mb-2 block font-semibold">
                        Quantity
                    </label>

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

        <h2 class="mb-4 text-xl font-bold">
            Product Description
        </h2>

        <div class="whitespace-pre-line text-gray-600">
            {{ $product->description }}
        </div>

    </div>
    @endif

    {{-- Product Reviews Section --}}
    <div id="product-reviews" class="mt-12 rounded-xl border border-gray-200 bg-white p-6">

        <div class="mb-8 border-b border-gray-100 pb-5">

            <h2 class="text-2xl font-bold text-gray-900">
                Customer Reviews & Ratings
            </h2>

            <div class="mt-4 flex flex-wrap items-center gap-4">

                <div>
                    <p class="text-4xl font-bold text-gray-900">
                        {{ number_format($averageRating, 1) }}
                        <span class="text-xl text-gray-400">/ 5</span>
                    </p>

                    <div class="mt-1 flex text-xl">
                        @for($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= round($averageRating) ? 'text-yellow-400' : 'text-gray-300' }}">
                            ★
                        </span>
                        @endfor
                    </div>

                    <p class="mt-1 text-sm text-gray-500">
                        Based on {{ $reviewCount }} reviews
                    </p>
                </div>

            </div>
        </div>

        {{-- Customer Review Form --}}
        @auth
            @if(auth()->user()->isCustomer())

                @if($userReview)

                <div class="mb-8 rounded-xl border border-gray-200 bg-gray-50 p-5">

                    <h3 class="mb-3 font-bold text-gray-900">
                        Your Review
                    </h3>

                    <div class="mb-2 flex items-center gap-2">

                        <div class="flex text-lg">
                            @for($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $userReview->rating ? 'text-yellow-400' : 'text-gray-300' }}">
                                ★
                            </span>
                            @endfor
                        </div>

                        <span class="text-xs font-semibold uppercase
                            {{ $userReview->status === 'approved' ? 'text-green-600' : ($userReview->status === 'rejected' ? 'text-red-600' : 'text-yellow-600') }}">
                            {{ $userReview->status }}
                        </span>

                    </div>

                    <p class="mb-4 whitespace-pre-line text-sm text-gray-600">
                        {{ $userReview->review ?: 'No written review.' }}
                    </p>

                    {{-- Edit Review --}}
                    <form
                        method="POST"
                        action="{{ route('customer.reviews.update', $userReview) }}"
                        class="space-y-4">

                        @csrf
                        @method('PUT')

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Update Rating
                            </label>

                            <select
                                name="rating"
                                required
                                class="w-full max-w-xs rounded-lg border border-gray-300 px-4 py-2.5">

                                @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected($userReview->rating == $i)>
                                    {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                </option>
                                @endfor

                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Update Review
                            </label>

                            <textarea
                                name="review"
                                rows="3"
                                maxlength="2000"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none"
                                placeholder="Write your review...">{{ $userReview->review }}</textarea>
                        </div>

                        <button
                            type="submit"
                            class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                            Update Review
                        </button>

                    </form>

                    {{-- Delete Review --}}
                    <form
                        method="POST"
                        action="{{ route('customer.reviews.destroy', $userReview) }}"
                        class="mt-3"
                        onsubmit="return confirm('Are you sure you want to delete your review?')">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="text-sm font-semibold text-red-600 hover:text-red-800">
                            Delete My Review
                        </button>

                    </form>

                </div>

                @elseif($canReview)

                <div class="mb-8 rounded-xl border border-red-100 bg-red-50/40 p-5">

                    <h3 class="mb-4 text-lg font-bold text-gray-900">
                        Write a Product Review
                    </h3>

                    <p class="mb-4 text-sm text-gray-600">
                        Share your experience with this product.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('customer.reviews.store', $product) }}"
                        class="space-y-4">

                        @csrf

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Your Rating
                            </label>

                            <select
                                name="rating"
                                required
                                class="w-full max-w-xs rounded-lg border border-gray-300 px-4 py-2.5">

                                <option value="">Select Rating</option>

                                @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected(old('rating') == $i)>
                                    {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                </option>
                                @endfor

                            </select>

                            @error('rating')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Your Review
                            </label>

                            <textarea
                                name="review"
                                rows="4"
                                maxlength="2000"
                                placeholder="Write your experience..."
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none">{{ old('review') }}</textarea>

                            @error('review')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="rounded-lg bg-red-600 px-6 py-3 text-sm font-semibold text-white hover:bg-red-700">
                            Submit Review
                        </button>

                    </form>

                    <p class="mt-3 text-xs text-gray-500">
                        Your review will be visible after admin approval.
                    </p>

                </div>

                @else

                <div class="mb-8 rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <p class="text-sm text-gray-600">
                        You can submit a review after your order containing this product has been delivered.
                    </p>
                </div>

                @endif

            @endif
        @else

        <div class="mb-8 rounded-lg border border-gray-200 bg-gray-50 p-4">
            <p class="text-sm text-gray-600">
                Please
                <a href="{{ route('login') }}" class="font-semibold text-red-600 hover:underline">
                    login
                </a>
                to participate in product reviews.
            </p>
        </div>

        @endauth

        {{-- Approved Reviews List --}}
        <div class="space-y-5">

            <h3 class="border-b border-gray-100 pb-3 text-lg font-bold text-gray-900">
                Customer Feedback
            </h3>

            @forelse($reviews as $review)

            <div class="border-b border-gray-100 pb-5 last:border-0">

                <div class="flex flex-wrap items-center justify-between gap-3">

                    <div>
                        <h4 class="font-semibold text-gray-900">
                            {{ $review->user?->name ?? 'Customer' }}
                        </h4>

                        <p class="mt-1 text-xs text-gray-400">
                            {{ $review->created_at->format('d M Y') }}
                        </p>
                    </div>

                    <div class="flex items-center">
                        @for($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }} text-lg">
                            ★
                        </span>
                        @endfor
                    </div>

                </div>

                @if($review->review)
                <p class="mt-3 whitespace-pre-line text-sm leading-6 text-gray-600">
                    {{ $review->review }}
                </p>
                @endif

            </div>

            @empty

            <div class="py-8 text-center">
                <div class="mb-2 text-4xl text-gray-300">★</div>

                <h4 class="font-semibold text-gray-700">
                    No Reviews Yet
                </h4>

                <p class="mt-1 text-sm text-gray-500">
                    Be the first customer to review this product.
                </p>
            </div>

            @endforelse

        </div>

        {{-- Review Pagination --}}
        @if($reviews->hasPages())
        <div class="mt-6 border-t border-gray-100 pt-5">
            {{ $reviews->fragment('product-reviews')->links() }}
        </div>
        @endif

    </div>

    {{-- Product Questions & Answers Section --}}
    <section class="mt-12 border-t border-gray-200 pt-10">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">
                Questions & Answers
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Have a question about this product? Ask us below.
            </p>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
        @endif

        {{-- Ask Question Form --}}
        @auth
            @if(auth()->user()->isCustomer())

            <form
                action="{{ route('customer.questions.store', $product) }}"
                method="POST"
                class="mb-8 rounded-xl border border-gray-200 bg-gray-50 p-5">

                @csrf

                <label for="question" class="mb-2 block text-sm font-semibold text-gray-800">
                    Ask a Question
                </label>

                <textarea
                    name="question"
                    id="question"
                    rows="3"
                    required
                    minlength="5"
                    maxlength="2000"
                    placeholder="Write your question about this product..."
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-100">{{ old('question') }}</textarea>

                @error('question')
                <p class="mt-2 text-sm text-red-600">
                    {{ $message }}
                </p>
                @enderror

                <button
                    type="submit"
                    class="mt-3 rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                    Submit Question
                </button>

            </form>

            @endif
        @else

        <div class="mb-8 rounded-xl border border-gray-200 bg-gray-50 p-5">
            <p class="text-sm text-gray-700">
                Please
                <a href="{{ route('login') }}" class="font-semibold text-red-600 hover:underline">
                    login
                </a>
                to ask a question.
            </p>
        </div>

        @endauth

        {{-- Approved Questions --}}
        <div class="space-y-5">

            @forelse($productQuestions as $item)

            <div class="rounded-xl border border-gray-200 p-5">

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-semibold text-gray-900">
                        Q: {{ $item->question }}
                    </p>

                    <span class="text-xs text-gray-500">
                        {{ $item->created_at->format('d M Y') }}
                    </span>
                </div>

                <p class="mt-2 text-sm text-gray-500">
                    Asked by {{ $item->user->name }}
                </p>

                @if($item->answer)

                <div class="mt-4 rounded-lg bg-gray-50 p-4">

                    <p class="text-sm font-semibold text-gray-800">
                        Answer
                    </p>

                    <p class="mt-1 whitespace-pre-line text-sm text-gray-700">
                        {{ $item->answer }}
                    </p>

                    @if($item->answeredBy)
                    <p class="mt-2 text-xs text-gray-500">
                        Answered by {{ $item->answeredBy->name }}
                    </p>
                    @endif

                </div>

                @else

                <p class="mt-3 text-sm text-gray-500">
                    This question has been approved. Answer is pending.
                </p>

                @endif

            </div>

            @empty

            <div class="rounded-xl border border-dashed border-gray-300 p-8 text-center">
                <p class="text-sm text-gray-500">
                    No questions have been answered or approved yet.
                </p>
            </div>

            @endforelse

        </div>

        {{-- Questions Pagination --}}
        @if($productQuestions->hasPages())
        <div class="mt-6">
            {{ $productQuestions->links() }}
        </div>
        @endif

    </section>

    {{-- Related Products --}}
    @if($relatedProducts->count())

    <div class="mt-12">

        <h2 class="mb-6 text-2xl font-bold">
            Related Products
        </h2>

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

                <h3 class="font-semibold">
                    {{ $related->name }}
                </h3>

                <p class="mt-2 font-bold text-red-600">
                    ৳{{ number_format((float) $related->effective_price, 2) }}
                </p>

            </a>

            @endforeach

        </div>

    </div>

    @endif

    {{-- Recently Viewed Products --}}
    @if($recentlyViewedProducts->isNotEmpty())

    <div class="mt-12">

        <h2 class="mb-6 text-2xl font-bold">
            Recently Viewed Products
        </h2>

        <div class="grid grid-cols-2 gap-5 md:grid-cols-4">

            @foreach($recentlyViewedProducts as $recent)

            <a
                href="{{ route('products.show', $recent->slug) }}"
                class="rounded-xl border border-gray-200 bg-white p-3 transition hover:shadow-md">

                @if($recent->image)

                <img
                    src="{{ Storage::url($recent->image) }}"
                    alt="{{ $recent->name }}"
                    class="mb-3 h-40 w-full rounded-lg object-contain">

                @else

                <div class="mb-3 flex h-40 items-center justify-center rounded-lg bg-gray-100 text-gray-400">
                    No Image
                </div>

                @endif

                <h3 class="font-semibold text-gray-800">
                    {{ $recent->name }}
                </h3>

                @if($recent->brand)
                <p class="mt-1 text-sm text-gray-500">
                    {{ $recent->brand->name }}
                </p>
                @endif

                <p class="mt-2 font-bold text-red-600">
                    ৳{{ number_format((float) $recent->effective_price, 2) }}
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

        // Product Gallery Thumbnail Click
        $('.gallery-thumbnail').on('click', function() {

            const image = $(this).data('image');

            $('#mainProductImage').attr('src', image);

            // Reset all thumbnail borders
            $('.gallery-thumbnail')
                .removeClass('border-red-500')
                .addClass('border-transparent');

            // Highlight selected thumbnail
            $(this)
                .removeClass('border-transparent')
                .addClass('border-red-500');

        });

        // Variation Selection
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

            const effectivePrice = discount > 0 && discount < price
                ? discount
                : price;

            $('#selectedPrice').text('৳' + effectivePrice.toFixed(2));
            $('#selectedStock').text(stock);

            $('#quantity').val(1).attr('max', stock);

            // Show selected variation image
            const image = option.data('image');

            if (image) {

                $('#mainProductImage').attr('src', image);

                $('.gallery-thumbnail')
                    .removeClass('border-red-500')
                    .addClass('border-transparent');

            }

        });

        // Add to Cart Validation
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
