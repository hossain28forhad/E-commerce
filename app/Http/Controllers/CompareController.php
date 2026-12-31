<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    private const SESSION_KEY = 'compare_products';
    private const MAX_PRODUCTS = 4;

    /**
     * Display compared products.
     */
    public function index(Request $request)
    {
        $productIds = $request->session()->get(self::SESSION_KEY, []);

        $products = Product::with([
                'category',
                'brand',
                'variations',
                'reviews' => function ($query) {
                    $query->where('status', 'approved');
                },
            ])
            ->whereIn('id', $productIds)
            ->where('is_active', true)
            ->get();

        $products = $products->sortBy(
            fn ($product) => array_search($product->id, $productIds)
        )->values();

        return view('store.compare', compact('products'));
    }

    /**
     * Add product to comparison.
     */
    public function store(Request $request, Product $product)
    {
        if (!$product->is_active || !$product->category?->is_active) {
            return back()->with('error', 'This product is unavailable.');
        }

        $productIds = $request->session()->get(self::SESSION_KEY, []);

        if (in_array($product->id, $productIds)) {
            return back()->with('info', 'Product is already in comparison.');
        }

        if (count($productIds) >= self::MAX_PRODUCTS) {
            return back()->with(
                'error',
                'You can compare a maximum of 4 products.'
            );
        }

        $productIds[] = $product->id;

        $request->session()->put(self::SESSION_KEY, $productIds);

        return back()->with('success', 'Product added to comparison.');
    }

    /**
     * Remove product from comparison.
     */
    public function destroy(Request $request, Product $product)
    {
        $productIds = $request->session()->get(self::SESSION_KEY, []);

        $productIds = array_values(
            array_filter(
                $productIds,
                fn ($id) => (int) $id !== $product->id
            )
        );

        $request->session()->put(self::SESSION_KEY, $productIds);

        return back()->with('success', 'Product removed from comparison.');
    }

    /**
     * Clear comparison list.
     */
    public function clear(Request $request)
    {
        $request->session()->forget(self::SESSION_KEY);

        return back()->with('success', 'Comparison list cleared.');
    }
}

