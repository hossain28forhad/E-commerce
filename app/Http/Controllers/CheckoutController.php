<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\StockMovement;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')
                ->with('error', 'Your cart is empty.');
        }

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $customer = Auth::user();

        return view('store.checkout', compact(
            'cart',
            'subtotal',
            'customer'
        ));
    }

    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:2000'],
            'customer_note' => ['nullable', 'string', 'max:2000'],
            'payment_method' => ['required', 'in:cod,bkash,nagad'],
        ]);

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')
                ->with('error', 'Your cart is empty.');
        }

        // Read coupon information from session.
        $appliedCoupon = Session::get('applied_coupon');

        $order = DB::transaction(function () use (
            $validated,
            $cart,
            $appliedCoupon
        ) {
            $orderItems = [];
            $subtotal = 0;

            /*
             * Validate products, variations and stock.
             */
            foreach ($cart as $key => $item) {

                $product = Product::where('is_active', true)
                    ->whereHas('category', function ($query) {
                        $query->where('is_active', true);
                    })
                    ->lockForUpdate()
                    ->find($item['product_id']);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product in your cart is no longer available.',
                    ]);
                }

                $variation = null;

                if (!empty($item['variation_id'])) {

                    $variation = ProductVariation::where('product_id', $product->id)
                        ->where('is_active', true)
                        ->lockForUpdate()
                        ->find($item['variation_id']);

                    if (!$variation) {
                        throw ValidationException::withMessages([
                            'cart' => 'A selected product variation is no longer available.',
                        ]);
                    }
                }

                $stock = $variation
                    ? $variation->stock_quantity
                    : $product->stock_quantity;

                $quantity = (int) $item['quantity'];

                if ($quantity < 1 || $quantity > $stock) {
                    throw ValidationException::withMessages([
                        'cart' => $product->name
                            . ' has insufficient stock. Available: ' . $stock,
                    ]);
                }

                // Calculate current price from database.
                if ($variation) {
                    $basePrice = $variation->price ?? $product->price;
                    $discountPrice = $variation->discount_price;

                    $price = $discountPrice !== null && $discountPrice < $basePrice
                        ? $discountPrice
                        : $basePrice;
                } else {
                    $price = $product->effective_price;
                }

                $price = (float) $price;
                $lineTotal = round($price * $quantity, 2);

                $subtotal += $lineTotal;

                $orderItems[] = [
                    'product' => $product,
                    'variation_model' => $variation,
                    'product_id' => $product->id,
                    'variation_id' => $variation?->id,
                    'product_name' => $product->name,
                    'sku' => $variation?->sku ?? $product->sku,
                    'variation' => $variation
                        ? trim(($variation->size ?? '') . ' ' . ($variation->color ?? ''))
                        : null,
                    'price' => $price,
                    'quantity' => $quantity,
                    'total' => $lineTotal,
                ];
            }

            /*
             * Validate coupon again inside transaction.
             */
            $coupon = null;
            $discount = 0;

            if ($appliedCoupon) {

                $coupon = Coupon::where('id', $appliedCoupon['coupon_id'])
                    ->lockForUpdate()
                    ->first();

                if (
                    !$coupon ||
                    $coupon->code !== $appliedCoupon['code'] ||
                    !$coupon->isValid()
                ) {
                    throw ValidationException::withMessages([
                        'coupon' => 'This coupon is no longer available.',
                    ]);
                }

                if ($subtotal < (float) $coupon->min_order_amount) {
                    throw ValidationException::withMessages([
                        'coupon' => 'Your order does not meet the minimum amount for this coupon.',
                    ]);
                }

                /*
                 * Check per-customer usage limit.
                 */
                if ($coupon->per_customer_limit !== null) {

                    $usageQuery = CouponUsage::where(
                        'coupon_id',
                        $coupon->id
                    );

                    if (Auth::check()) {
                        $usageQuery->where('user_id', Auth::id());
                    } else {
                        $usageQuery->where(function ($query) use ($validated) {
                            $query->where(
                                'customer_phone',
                                $validated['phone']
                            );

                            if (!empty($validated['email'])) {
                                $query->orWhereRaw(
                                    'LOWER(customer_email) = ?',
                                    [strtolower($validated['email'])]
                                );
                            }
                        });
                    }

                    if ($usageQuery->count() >= $coupon->per_customer_limit) {
                        throw ValidationException::withMessages([
                            'coupon' => 'You have reached the usage limit for this coupon.',
                        ]);
                    }
                }

                // Calculate discount using fresh database subtotal.
                $discount = $coupon->calculateDiscount($subtotal);

                if ($discount <= 0) {
                    throw ValidationException::withMessages([
                        'coupon' => 'This coupon cannot be applied to your order.',
                    ]);
                }
            }

            /*
             * Calculate final order amount.
             */
            $shippingCharge = 0;

            $discount = round($discount, 2);

            $total = max(
                0,
                round($subtotal + $shippingCharge - $discount, 2)
            );

            /*
             * Create order.
             */
            $order = Order::create([
                'user_id' => Auth::id(),
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,

                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),

                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'shipping_address' => $validated['shipping_address'],

                'subtotal' => $subtotal,
                'shipping_charge' => $shippingCharge,
                'discount' => $discount,
                'total' => $total,

                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'order_status' => 'pending',

                'customer_note' => $validated['customer_note'] ?? null,
            ]);

            /*
             * Create order items and reduce stock.
             */

            foreach ($orderItems as $orderItem) {

                $order->items()->create([
                    'product_id' => $orderItem['product_id'],
                    'variation_id' => $orderItem['variation_id'],
                    'product_name' => $orderItem['product_name'],
                    'sku' => $orderItem['sku'],
                    'variation' => $orderItem['variation'],
                    'price' => $orderItem['price'],
                    'quantity' => $orderItem['quantity'],
                    'total' => $orderItem['total'],
                ]);

                $stockable = $orderItem['variation_model']
                    ?? $orderItem['product'];

                $previousQuantity = (int) $stockable->stock_quantity;
                $orderedQuantity = (int) $orderItem['quantity'];

                $stockable->decrement('stock_quantity', $orderedQuantity);

                $newQuantity = (int) $stockable->fresh()->stock_quantity;

                StockMovement::create([
                    'product_id' => $orderItem['product_id'],
                    'variation_id' => $orderItem['variation_id'],
                    'user_id' => Auth::id(),
                    'type' => 'order',
                    'quantity' => -$orderedQuantity,
                    'previous_quantity' => $previousQuantity,
                    'new_quantity' => $newQuantity,
                    'reason' => 'order',
                    'note' => 'Stock deducted for Order: ' . $order->order_number,
                ]);
            }


            /*
             * Record coupon usage and increment usage count.
             */
            if ($coupon) {

                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'order_id' => $order->id,
                    'user_id' => Auth::id(),
                    'customer_email' => $validated['email'] ?? null,
                    'customer_phone' => $validated['phone'],
                    'discount_amount' => $discount,
                ]);

                $coupon->increment('used_count');
            }

            return $order;
        });

        // Clear session only after successful transaction.
        Session::forget([
            'cart',
            'applied_coupon',
        ]);

        if (!Auth::check()) {
            Session::put('guest_order_id', $order->id);
        }

        return redirect()->route('checkout.success', $order->id)
            ->with('success', 'Your order has been placed successfully.');
    }

    public function success(Order $order)
    {
        if (Auth::check()) {
            abort_unless($order->user_id === Auth::id(), 403);
        } else {
            abort_unless(
                $order->user_id === null &&
                    Session::get('guest_order_id') === $order->id,
                403
            );
        }

        $order->load('items');

        return view('store.order-success', compact('order'));
    }
}
