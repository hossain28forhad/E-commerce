<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductVariationRequest;
use App\Http\Requests\UpdateProductVariationRequest;
use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class ProductVariationController extends Controller
{
    /**
     * Display product variations page.
     */
    public function index()
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'sku']);

        return view('admin.product-variations.index', compact('products'));
    }

    /**
     * Return variations for DataTable.
     */
    public function data(): JsonResponse
    {
        $variations = ProductVariation::with('product')
            ->latest()
            ->get()
            ->map(function (ProductVariation $variation) {
                return [
                    'id' => $variation->id,
                    'product_id' => $variation->product_id,
                    'product' => $variation->product?->name,
                    'sku' => $variation->sku,
                    'size' => $variation->size,
                    'color' => $variation->color,
                    'price' => $variation->price,
                    'discount_price' => $variation->discount_price,
                    'stock_quantity' => $variation->stock_quantity,
                    'image' => $variation->image
                        ? Storage::url($variation->image)
                        : null,
                    'is_active' => $variation->is_active,
                ];
            });

        return response()->json([
            'data' => $variations,
        ]);
    }

    /**
     * Store a new variation.
     */
    public function store(
        StoreProductVariationRequest $request
    ): JsonResponse {
        $validated = $request->validated();

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('product-variations', 'public');
        }

        $variation = ProductVariation::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product variation created successfully.',
            'variation' => $variation,
        ], 201);
    }

    /**
     * Update an existing variation.
     */
    public function update(
        UpdateProductVariationRequest $request,
        ProductVariation $productVariation
    ): JsonResponse {
        $validated = $request->validated();

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($productVariation->image) {
                Storage::disk('public')->delete($productVariation->image);
            }

            $validated['image'] = $request->file('image')
                ->store('product-variations', 'public');
        }

        $productVariation->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product variation updated successfully.',
        ]);
    }

    /**
     * Delete a variation.
     */
    public function destroy(
        ProductVariation $productVariation
    ): JsonResponse {
        if ($productVariation->image) {
            Storage::disk('public')->delete($productVariation->image);
        }

        $productVariation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product variation deleted successfully.',
        ]);
    }
}
