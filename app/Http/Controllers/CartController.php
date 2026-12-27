<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('store.cart', compact('cart', 'subtotal'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variation_id' => ['nullable', 'integer', 'exists:product_variations,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->findOrFail($validated['product_id']);

        $variation = null;

        if ($product->variations()->where('is_active', true)->exists()) {
            if (empty($validated['variation_id'])) {
                return back()->with('error', 'Please select a product variation.');
            }

            $variation = ProductVariation::where('product_id', $product->id)
                ->where('is_active', true)
                ->findOrFail($validated['variation_id']);
        } elseif (!empty($validated['variation_id'])) {
            return back()->with('error', 'Invalid product variation.');
        }

        $stock = $variation
            ? $variation->stock_quantity
            : $product->stock_quantity;

        $price = $variation
            ? ($variation->discount_price !== null && $variation->discount_price < ($variation->price ?? $product->price)
                ? $variation->discount_price
                : ($variation->price ?? $product->price))
            : $product->effective_price;

        if ($stock < 1) {
            return back()->with('error', 'This product is out of stock.');
        }

        $key = $variation
            ? 'variation_' . $variation->id
            : 'product_' . $product->id;

        $cart = session()->get('cart', []);

        $newQuantity = ($cart[$key]['quantity'] ?? 0) + $validated['quantity'];

        if ($newQuantity > $stock) {
            return back()->with('error', 'Only ' . $stock . ' items are available.');
        }

        $cart[$key] = [
            'product_id' => $product->id,
            'variation_id' => $variation?->id,
            'name' => $product->name,
            'variation' => $variation
                ? trim(($variation->size ?? '') . ' ' . ($variation->color ?? ''))
                : null,
            'sku' => $variation?->sku ?? $product->sku,
            'image' => $variation?->image ?? $product->image,
            'price' => (float) $price,
            'quantity' => $newQuantity,
            'stock' => $stock,
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Product added to cart successfully.');
    }

    public function update(Request $request, string $key)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        abort_unless(isset($cart[$key]), 404);

        $item = $cart[$key];

        // Refresh stock and price from database.
        $product = Product::where('is_active', true)->findOrFail($item['product_id']);

        if ($item['variation_id']) {
            $variation = ProductVariation::where('product_id', $product->id)
                ->where('is_active', true)
                ->findOrFail($item['variation_id']);

            $stock = $variation->stock_quantity;
            $basePrice = $variation->price ?? $product->price;
            $price = $variation->discount_price !== null && $variation->discount_price < $basePrice
                ? $variation->discount_price
                : $basePrice;
        } else {
            $stock = $product->stock_quantity;
            $price = $product->effective_price;
        }

        if ($validated['quantity'] > $stock) {
            return back()->with('error', 'Only ' . $stock . ' items are available.');
        }

        $cart[$key]['quantity'] = $validated['quantity'];
        $cart[$key]['price'] = (float) $price;
        $cart[$key]['stock'] = $stock;

        session()->put('cart', $cart);

        return back()->with('success', 'Cart updated successfully.');
    }

    public function remove(string $key)
    {
        $cart = session()->get('cart', []);

        abort_unless(isset($cart[$key]), 404);

        unset($cart[$key]);

        session()->put('cart', $cart);

        return back()->with('success', 'Product removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared successfully.');
    }
}

