@extends('layouts.store')

@section('title', 'Checkout')

@section('content')
@php
$appliedCoupon = session('applied_coupon');
$couponDiscount = (float) ($appliedCoupon['discount'] ?? 0);
$finalTotal = max(0, $subtotal - $couponDiscount);
@endphp

<div class="mx-auto max-w-7xl px-4 py-10">

    <h1 class="mb-8 text-3xl font-bold text-gray-900">
        Checkout
    </h1>

    @if ($errors->any())
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
        <ul class="list-inside list-disc">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

        {{-- Customer Information --}}
        <div class="lg:col-span-2">
            <form action="{{ route('checkout.place') }}"
                method="POST"
                class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                @csrf

                <h2 class="mb-6 text-xl font-bold text-gray-900">
                    Shipping Information
                </h2>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Full Name *
                    </label>
                    <input type="text"
                        name="customer_name"
                        value="{{ old('customer_name', $customer?->name) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Phone Number *
                    </label>
                    <input type="text"
                        name="phone"
                        value="{{ old('phone', $customer?->phone) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Email Address
                    </label>
                    <input type="email"
                        name="email"
                        value="{{ old('email', $customer?->email) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Shipping Address *
                    </label>
                    <textarea name="shipping_address"
                        rows="4"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none"
                        placeholder="House, Road, Area, City">{{ old('shipping_address') }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Order Note (Optional)
                    </label>
                    <textarea name="customer_note"
                        rows="3"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-500 focus:outline-none"
                        placeholder="Any special instructions?">{{ old('customer_note') }}</textarea>
                </div>

                {{-- Payment Method --}}
                <div class="mb-6">
                    <h3 class="mb-4 text-lg font-bold text-gray-900">
                        Select Payment Method
                    </h3>

                    <div class="space-y-3">

                        {{-- Cash on Delivery --}}
                        <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 p-4 transition hover:border-red-400">
                            <input type="radio"
                                name="payment_method"
                                value="cod"
                                checked
                                class="h-4 w-4 accent-red-600">

                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">
                                    Cash on Delivery
                                </p>
                                <p class="text-sm text-gray-500">
                                    Pay when your order is delivered.
                                </p>
                            </div>
                        </label>

                        {{-- bKash --}}
                        <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 p-4 transition hover:border-red-400">
                            <input type="radio"
                                name="payment_method"
                                value="bkash"
                                class="h-4 w-4 accent-red-600">

                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">
                                    bKash
                                </p>
                                <p class="text-sm text-gray-500">
                                    Pay securely using bKash.
                                </p>
                            </div>

                            <span class="font-bold text-pink-600">bKash</span>
                        </label>

                        {{-- Nagad --}}
                        <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 p-4 transition hover:border-red-400">
                            <input type="radio"
                                name="payment_method"
                                value="nagad"
                                class="h-4 w-4 accent-red-600">

                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">
                                    Nagad
                                </p>
                                <p class="text-sm text-gray-500">
                                    Pay securely using Nagad.
                                </p>
                            </div>

                            <span class="font-bold text-orange-600">Nagad</span>
                        </label>

                    </div>
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-red-600 px-6 py-3 font-semibold text-white hover:bg-red-700">
                    Place Order
                </button>

            </form>
        </div>

        {{-- Order Summary --}}
        <div>
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h2 class="mb-5 text-xl font-bold text-gray-900">
                    Your Order
                </h2>

                <div class="space-y-4">
                    @foreach ($cart as $item)
                    <div class="flex justify-between gap-4 border-b border-gray-100 pb-4">

                        <div>
                            <p class="font-medium text-gray-900">
                                {{ $item['name'] }}
                            </p>

                            @if (!empty($item['variation']))
                            <p class="text-sm text-gray-500">
                                {{ $item['variation'] }}
                            </p>
                            @endif

                            <p class="text-sm text-gray-500">
                                Quantity: {{ $item['quantity'] }}
                            </p>
                        </div>

                        <p class="whitespace-nowrap font-semibold text-gray-900">
                            ৳{{ number_format($item['price'] * $item['quantity'], 2) }}
                        </p>

                    </div>
                    @endforeach
                </div>

                {{-- Coupon Section --}}
                <div class="mt-6 border-b border-gray-200 pb-5">
                    <h3 class="mb-3 font-semibold text-gray-900">
                        Have a Coupon?
                    </h3>

                    <div id="couponInputSection"
                        class="{{ $appliedCoupon ? 'hidden' : '' }}">

                        <div class="flex gap-2">
                            <input type="text"
                                id="couponCode"
                                placeholder="Enter coupon code"
                                class="min-w-0 flex-1 rounded-lg border border-gray-300 px-3 py-2.5 text-sm uppercase focus:border-red-500 focus:outline-none">

                            <button type="button"
                                id="applyCouponBtn"
                                class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                                Apply
                            </button>
                        </div>

                        <p id="couponError"
                            class="mt-2 hidden text-sm text-red-600"></p>
                    </div>

                    <div id="appliedCouponSection"
                        class="{{ $appliedCoupon ? '' : 'hidden' }}">

                        <div class="flex items-center justify-between rounded-lg border border-green-200 bg-green-50 p-3">
                            <div>
                                <p class="text-sm font-bold text-green-700"
                                    id="appliedCouponCode">
                                    {{ $appliedCoupon['code'] ?? '' }}
                                </p>
                                <p class="mt-1 text-xs text-green-600">
                                    Coupon applied successfully
                                </p>
                            </div>

                            <button type="button"
                                id="removeCouponBtn"
                                class="text-sm font-semibold text-red-600 hover:text-red-700">
                                Remove
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Price Summary --}}
                <div class="mt-5 space-y-3">

                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span id="subtotalAmount">
                            ৳{{ number_format($subtotal, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span>৳0.00</span>
                    </div>

                    <div id="discountRow"
                        class="{{ $couponDiscount > 0 ? '' : 'hidden' }} flex justify-between text-green-600">
                        <span>Coupon Discount</span>
                        <span id="discountAmount">
                            -৳{{ number_format($couponDiscount, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between border-t border-gray-200 pt-4 text-lg font-bold text-gray-900">
                        <span>Total</span>
                        <span id="totalAmount">
                            ৳{{ number_format($finalTotal, 2) }}
                        </span>
                    </div>

                </div>

                <a href="{{ route('cart.index') }}"
                    class="mt-6 block text-center text-sm font-medium text-red-600 hover:text-red-700">
                    ← Back to Cart
                </a>

            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    window.addEventListener('jquery:ready', function() {
        const $ = window.jQuery;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        });

        function formatMoney(amount) {
            return '৳' + Number(amount).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function showCouponError(message) {
            $('#couponError').text(message).removeClass('hidden');
        }

        function updateCouponSummary(coupon) {
            $('#appliedCouponCode').text(coupon.code);
            $('#discountAmount').text('-' + formatMoney(coupon.discount));
            $('#totalAmount').text(formatMoney(coupon.total));

            $('#discountRow').removeClass('hidden').addClass('flex');
            $('#couponInputSection').addClass('hidden');
            $('#appliedCouponSection').removeClass('hidden');

            $('#couponError').addClass('hidden').text('');
            $('#couponCode').val('');
        }

        $('#applyCouponBtn').on('click', function() {
            const code = $('#couponCode').val().trim();

            if (!code) {
                showCouponError('Please enter a coupon code.');
                return;
            }

            const button = $(this);

            button.prop('disabled', true).text('Applying...');
            $('#couponError').addClass('hidden').text('');

            $.ajax({
                url: '{{ route("coupon.apply") }}',
                method: 'POST',
                data: {
                    code: code
                },

                success: function(response) {
                    if (response.success) {
                        updateCouponSummary(response.coupon);
                        toastr.success(response.message);
                    }
                },

                error: function(xhr) {
                    const message = xhr.responseJSON?.message ||
                        'Unable to apply coupon.';

                    showCouponError(message);
                },

                complete: function() {
                    button.prop('disabled', false).text('Apply');
                }
            });
        });

        $('#couponCode').on('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $('#applyCouponBtn').trigger('click');
            }
        });

        $('#removeCouponBtn').on('click', function() {
            const button = $(this);

            button.prop('disabled', true).text('Removing...');

            $.ajax({
                url: '{{ route("coupon.remove") }}',
                method: 'DELETE',

                success: function(response) {
                    $('#appliedCouponSection').addClass('hidden');
                    $('#couponInputSection').removeClass('hidden');

                    $('#discountRow').addClass('hidden').removeClass('flex');

                    $('#totalAmount').text(
                        $('#subtotalAmount').text()
                    );

                    $('#couponCode').val('');
                    toastr.success(response.message);
                },

                error: function(xhr) {
                    toastr.error(
                        xhr.responseJSON?.message || 'Unable to remove coupon.'
                    );
                },

                complete: function() {
                    button.prop('disabled', false).text('Remove');
                }
            });
        });
    });
</script>
@endpush