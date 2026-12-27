<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    /**
     * Store homepage.
     */
    public function home()
    {
        $categories = Category::where('is_active', true)
            ->withCount([
                'products' => fn ($query) => $query->where('is_active', true),
            ])
            ->orderBy('name')
            ->take(8)
            ->get();

        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::with('category')
            ->where('is_active', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->latest()
            ->take(8)
            ->get();

        return view('store.home', compact(
            'categories',
            'featuredProducts',
            'latestProducts'
        ));
    }

    /**
     * Shop product listing.
     */
    public function shop(Request $request)
    {
        $query = Product::with('category')
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true));

        // Search products.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        // Category filter.
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category)
                    ->where('is_active', true);
            });
        }

        // Minimum price.
        if ($request->filled('min_price') && is_numeric($request->min_price)) {
            $query->whereRaw(
                'COALESCE(discount_price, price) >= ?',
                [(float) $request->min_price]
            );
        }

        // Maximum price.
        if ($request->filled('max_price') && is_numeric($request->max_price)) {
            $query->whereRaw(
                'COALESCE(discount_price, price) <= ?',
                [(float) $request->max_price]
            );
        }

        // Sorting.
        switch ($request->get('sort', 'latest')) {
            case 'price_low':
                $query->orderByRaw('COALESCE(discount_price, price) ASC');
                break;

            case 'price_high':
                $query->orderByRaw('COALESCE(discount_price, price) DESC');
                break;

            case 'name':
                $query->orderBy('name');
                break;

            case 'latest':
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('store.shop', compact('products', 'categories'));
    }

    /**
     * Product details.
     */
    public function show(string $slug)
    {
        $product = Product::with([
            'category',
            'variations' => fn ($query) => $query->where('is_active', true),
        ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->firstOrFail();

        $relatedProducts = Product::with('category')
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('store.product-details', compact(
            'product',
            'relatedProducts'
        ));
    }
}
