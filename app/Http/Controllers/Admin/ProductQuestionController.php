<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductQuestionController extends Controller
{
    /**
     * Display all product questions.
     */
    public function index(Request $request)
    {
        $query = ProductQuestion::with([
            'product',
            'user',
            'answeredBy',
        ]);

        // Search questions, answers, products and customers.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $questions = $query->latest()->paginate(15)->withQueryString();

        return view('admin.questions.index', compact('questions'));
    }

    /**
     * Answer a product question.
     */
    public function answer(Request $request, ProductQuestion $question)
    {
        $validated = $request->validate([
            'answer' => [
                'required',
                'string',
                'min:2',
                'max:3000',
            ],
        ]);

        $question->update([
            'answer' => $validated['answer'],
            'answered_by' => Auth::id(),
            'answered_at' => now(),
            'status' => 'approved',
        ]);

        return back()->with(
            'success',
            'Answer submitted and question approved successfully.'
        );
    }

    /**
     * Approve a product question.
     */
    public function approve(ProductQuestion $question)
    {
        $question->update([
            'status' => 'approved',
        ]);

        return back()->with(
            'success',
            'Question approved successfully.'
        );
    }

    /**
     * Reject a product question.
     */
    public function reject(ProductQuestion $question)
    {
        $question->update([
            'status' => 'rejected',
        ]);

        return back()->with(
            'success',
            'Question rejected successfully.'
        );
    }

    /**
     * Delete a product question.
     */
    public function destroy(ProductQuestion $question)
    {
        $question->delete();

        return back()->with(
            'success',
            'Question deleted successfully.'
        );
    }
}
