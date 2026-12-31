<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Display customer wishlist.
     */
    public function index(Request $request)
    {
        $wishlists = $request->user()
            ->wishlists()
            ->with(['product.category', 'product.brand'])
            ->whereHas('product', function ($query) {
                $query->where('is_active', true)
                    ->whereHas('category', function ($categoryQuery) {
                        $categoryQuery->where('is_active', true);
                    });
            })
            ->latest()
            ->paginate(12);

        return view('customer.wishlist.index', compact('wishlists'));
    }

    /**
     * Add product to wishlist.
     */
    public function store(Request $request, Product $product)
    {
        if (
            !$product->is_active ||
            !$product->category ||
            !$product->category->is_active
        ) {
            return back()->with('error', 'This product is not available.');
        }

        $request->user()->wishlists()->firstOrCreate([
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Product added to wishlist.');
    }

    /**
     * Remove product from wishlist.
     */
    public function destroy(Request $request, Wishlist $wishlist)
    {
        $wishlist = $request->user()
            ->wishlists()
            ->whereKey($wishlist->id)
            ->firstOrFail();

        $wishlist->delete();

        return back()->with('success', 'Product removed from wishlist.');
    }

    /**
     * Add wishlist product to cart.
     */
    public function addToCart(Request $request, Wishlist $wishlist)
    {
        $wishlist = $request->user()
            ->wishlists()
            ->with('product.category')
            ->whereKey($wishlist->id)
            ->firstOrFail();

        $product = $wishlist->product;

        if (
            !$product ||
            !$product->is_active ||
            !$product->category ||
            !$product->category->is_active
        ) {
            return back()->with('error', 'This product is not available.');
        }

        // Products with variations must be selected from product details.
        if ($product->variations()->where('is_active', true)->exists()) {
            return redirect()
                ->route('products.show', $product->slug)
                ->with('error', 'Please select product variation before adding to cart.');
        }

        if ($product->stock_quantity < 1) {
            return back()->with('error', 'This product is out of stock.');
        }

        $cart = session()->get('cart', []);

        $cartKey = 'product_' . $product->id;

        $currentQuantity = $cart[$cartKey]['quantity'] ?? 0;

        $newQuantity = $currentQuantity + 1;

        if ($newQuantity > $product->stock_quantity) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cart[$cartKey] = [
            'product_id' => $product->id,
            'variation_id' => null,
            'name' => $product->name,
            'variation' => null,
            'sku' => $product->sku,
            'image' => $product->image,
            'price' => (float) $product->effective_price,
            'quantity' => $newQuantity,
            'stock' => $product->stock_quantity,
        ];

        session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product added to cart.');
    }
}
