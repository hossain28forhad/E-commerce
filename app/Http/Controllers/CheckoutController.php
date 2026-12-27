<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Display checkout page.
     */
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

    /**
     * Place customer order.
     */
    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:2000'],
            'customer_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')
                ->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($validated, $cart) {

            $orderItems = [];
            $subtotal = 0;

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
                        'cart' => $product->name . ' has insufficient stock. Available: ' . $stock,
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

            // Shipping charge is currently zero.
            $shippingCharge = 0;
            $discount = 0;
            $total = $subtotal + $shippingCharge - $discount;

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'shipping_address' => $validated['shipping_address'],
                'subtotal' => $subtotal,
                'shipping_charge' => $shippingCharge,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'customer_note' => $validated['customer_note'] ?? null,
            ]);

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

                // Reduce stock.
                if ($orderItem['variation_model']) {
                    $orderItem['variation_model']->decrement(
                        'stock_quantity',
                        $orderItem['quantity']
                    );
                } else {
                    $orderItem['product']->decrement(
                        'stock_quantity',
                        $orderItem['quantity']
                    );
                }
            }

            return $order;
        });

        // Clear cart only after successful order creation.
        Session::forget('cart');

        if (!Auth::check()) {
            Session::put('guest_order_id', $order->id);
        }

        return redirect()->route('checkout.success', $order->id)
            ->with('success', 'Your order has been placed successfully.');
    }

    /**
     * Display order confirmation.
     */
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
