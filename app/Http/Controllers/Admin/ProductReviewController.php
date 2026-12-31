<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    /**
     * Display all product reviews.
     */
    public function index(Request $request)
    {
        $query = ProductReview::with(['product', 'user']);

        if (
            $request->filled('status') &&
            in_array($request->status, ['pending', 'approved', 'rejected'])
        ) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('product', function ($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%");
                })->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        $reviews = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => ProductReview::count(),
            'pending' => ProductReview::where('status', 'pending')->count(),
            'approved' => ProductReview::where('status', 'approved')->count(),
            'rejected' => ProductReview::where('status', 'rejected')->count(),
        ];

        return view('admin.reviews.index', compact('reviews', 'counts'));
    }

    /**
     * Approve a review.
     */
    public function approve(ProductReview $review)
    {
        $review->update([
            'status' => 'approved',
        ]);

        return back()->with('success', 'Review approved successfully.');
    }

    /**
     * Reject a review.
     */
    public function reject(ProductReview $review)
    {
        $review->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Review rejected successfully.');
    }

    /**
     * Delete a review.
     */
    public function destroy(ProductReview $review)
    {
        $review->delete();

        return back()->with('success', 'Review deleted successfully.');
    }
}
