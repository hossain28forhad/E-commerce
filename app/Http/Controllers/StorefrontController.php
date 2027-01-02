<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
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
                'products' => fn($query) => $query->where('is_active', true),
            ])
            ->orderBy('name')
            ->take(8)
            ->get();

        $featuredProducts = Product::with(['category', 'brand'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->whereHas('category', fn($query) => $query->where('is_active', true))
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::with(['category', 'brand'])
            ->where('is_active', true)
            ->whereHas('category', fn($query) => $query->where('is_active', true))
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
        $query = Product::with(['category', 'brand'])
            ->where('is_active', true)
            ->whereHas('category', fn($q) => $q->where('is_active', true));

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

        // Brand filter.
        if ($request->filled('brand')) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('slug', $request->brand)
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

        $brands = Brand::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('store.shop', compact(
            'products',
            'categories',
            'brands'
        ));
    }

    /**
     * Product details.
     */
    public function show(string $slug)
    {
        $product = Product::with([
            'category',
            'brand',
            'images',
            'variations' => fn($query) => $query->where('is_active', true),
        ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->whereHas('category', fn($query) => $query->where('is_active', true))
            ->firstOrFail();

        // Approved product reviews.
        $reviews = $product->reviews()
            ->with('user')
            ->where('status', 'approved')
            ->latest()
            ->paginate(10);

        // Average rating of approved reviews.
        $averageRating = round(
            (float) $product->reviews()
                ->where('status', 'approved')
                ->avg('rating'),
            1
        );

        // Total approved reviews.
        $reviewCount = $product->reviews()
            ->where('status', 'approved')
            ->count();

        // Approved product questions and answers.
        $productQuestions = $product->questions()
            ->with(['user', 'answeredBy'])
            ->where('status', 'approved')
            ->latest()
            ->paginate(10, ['*'], 'questions_page');

        // Customer review eligibility.
        $canReview = false;
        $userReview = null;

        if (auth()->check() && auth()->user()->isCustomer()) {
            $user = auth()->user();

            $canReview = Order::where('user_id', $user->id)
                ->where('order_status', 'delivered')
                ->whereHas('items', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                })
                ->exists();

            // Find this customer's existing review.
            $userReview = $product->reviews()
                ->where('user_id', $user->id)
                ->first();
        }

        // Recently viewed products (maximum 8).
        $recentlyViewed = session()->get('recently_viewed', []);

        // Remove current product if already exists.
        $recentlyViewed = array_values(
            array_filter(
                $recentlyViewed,
                fn($id) => (int) $id !== $product->id
            )
        );

        // Add current product at the beginning.
        array_unshift($recentlyViewed, $product->id);

        // Keep only latest 8 products.
        $recentlyViewed = array_slice($recentlyViewed, 0, 8);

        // Save to session.
        session()->put('recently_viewed', $recentlyViewed);

        // Related products.
        $relatedProducts = Product::with(['category', 'brand'])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        // Recently viewed products.
        $recentlyViewedProducts = Product::with(['category', 'brand'])
            ->whereIn('id', $recentlyViewed)
            ->where('is_active', true)
            ->whereHas('category', fn($query) => $query->where('is_active', true))
            ->get()
            ->sortBy(fn($item) => array_search($item->id, $recentlyViewed))
            ->values();

        return view('store.product-details', compact(
            'product',
            'relatedProducts',
            'reviews',
            'averageRating',
            'reviewCount',
            'canReview',
            'userReview',
            'productQuestions',
            'recentlyViewedProducts'
        ));
    }
}
