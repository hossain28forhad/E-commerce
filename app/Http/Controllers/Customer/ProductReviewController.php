<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    /**
     * Store a product review.
     */
    public function store(Request $request, Product $product)
    {
        $user = $request->user();

        // Check whether the customer has a delivered order
        // containing this product.
        $hasPurchased = Order::where('user_id', $user->id)
            ->where('order_status', 'delivered')
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();

        if (! $hasPurchased) {
            return back()->with(
                'error',
                'You can review this product only after your order is delivered.'
            );
        }

        // Prevent duplicate reviews.
        $existingReview = $user->productReviews()
            ->where('product_id', $product->id)
            ->exists();

        if ($existingReview) {
            return back()->withErrors([
                'review' => 'You have already reviewed this product.',
            ]);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:2000'],
        ]);

        $user->productReviews()->create([
            'product_id' => $product->id,
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Your review has been submitted and is waiting for approval.'
        );
    }

    /**
     * Update customer's own review.
     */
    public function update(Request $request, ProductReview $review)
    {
        abort_unless(
            $review->user_id === $request->user()->id,
            403,
            'Unauthorized action.'
        );

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:2000'],
        ]);

        $review->update([
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Your review has been updated and is waiting for approval.'
        );
    }

    /**
     * Delete customer's own review.
     */
    public function destroy(Request $request, ProductReview $review)
    {
        abort_unless(
            $review->user_id === $request->user()->id,
            403,
            'Unauthorized action.'
        );

        $review->delete();

        return back()->with(
            'success',
            'Your review has been deleted successfully.'
        );
    }
}
