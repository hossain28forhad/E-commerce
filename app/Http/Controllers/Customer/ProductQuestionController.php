<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductQuestionController extends Controller
{
    /**
     * Display customer's own questions.
     */
    public function index()
    {
        $questions = ProductQuestion::with(['product', 'answeredBy'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.questions.index', compact('questions'));
    }

    /**
     * Store a product question.
     */
    public function store(Request $request, Product $product)
    {
        // Validate question.
        $validated = $request->validate([
            'question' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ]);

        // Only active products can receive questions.
        abort_unless(
            $product->is_active &&
            $product->category &&
            $product->category->is_active,
            404
        );

        // Prevent duplicate pending or approved questions.
        $duplicate = ProductQuestion::where('product_id', $product->id)
            ->where('user_id', Auth::id())
            ->where('question', $validated['question'])
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'question' => 'You have already submitted this question.',
                ]);
        }

        // Create question.
        ProductQuestion::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'question' => $validated['question'],
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Your question has been submitted and is waiting for approval.'
        );
    }

    /**
     * Delete customer's own pending question.
     */
    public function destroy(ProductQuestion $question)
    {
        // Ensure question belongs to authenticated customer.
        abort_unless($question->user_id === Auth::id(), 403);

        // Only pending questions can be deleted.
        if ($question->status !== 'pending') {
            return back()->with(
                'error',
                'Only pending questions can be deleted.'
            );
        }

        $question->delete();

        return back()->with(
            'success',
            'Your question has been deleted successfully.'
        );
    }
}
