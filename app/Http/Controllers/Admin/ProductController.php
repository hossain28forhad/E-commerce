<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display product management page.
     */
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $brands = Brand::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.products.index', compact(
            'categories',
            'brands'
        ));
    }

    /**
     * Return products for DataTable AJAX.
     */
    public function data(): JsonResponse
    {
        $products = Product::with(['category', 'brand', 'images'])
            ->latest()
            ->get()
            ->map(function (Product $product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'sku' => $product->sku,

                    'category' => $product->category?->name,
                    'category_id' => $product->category_id,

                    'brand' => $product->brand?->name,
                    'brand_id' => $product->brand_id,

                    'image' => $product->image
                        ? Storage::url($product->image)
                        : null,

                    'gallery_images' => $product->images->map(function ($image) {
                        return [
                            'id' => $image->id,
                            'image' => Storage::url($image->image),
                            'sort_order' => $image->sort_order,
                        ];
                    })->values(),

                    'price' => $product->price,
                    'discount_price' => $product->discount_price,
                    'stock_quantity' => $product->stock_quantity,

                    'is_active' => $product->is_active,
                    'is_featured' => $product->is_featured,

                    'short_description' => $product->short_description,
                    'description' => $product->description,

                    'created_at' => $product->created_at?->format('d M Y'),
                ];
            });

        return response()->json([
            'data' => $products,
        ]);
    }

    /**
     * Store a new product.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?? $validated['name']
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'product' => $product->load(['category', 'brand']),
        ], 201);
    }

    /**
     * Update an existing product.
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ): JsonResponse {
        $validated = $request->validated();

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?? $validated['name'],
            $product->id
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully.',
        ]);
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product): JsonResponse
    {
        $images = [];

        if ($product->image) {
            $images[] = $product->image;
        }

        foreach ($product->images as $image) {
            $images[] = $image->image;
        }

        $product->delete();

        if (!empty($images)) {
            Storage::disk('public')->delete($images);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.',
        ]);
    }

    /**
     * Perform bulk actions on selected products.
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'action' => [
                'required',
                Rule::in(['activate', 'deactivate', 'delete']),
            ],
        ]);

        $products = Product::with('images')
            ->whereIn('id', $validated['ids'])
            ->get();

        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No products found.',
            ], 404);
        }

        if ($validated['action'] === 'activate') {
            Product::whereIn('id', $products->pluck('id'))
                ->update(['is_active' => true]);

            $message = $products->count() . ' product(s) activated successfully.';
        } elseif ($validated['action'] === 'deactivate') {
            Product::whereIn('id', $products->pluck('id'))
                ->update(['is_active' => false]);

            $message = $products->count() . ' product(s) deactivated successfully.';
        } else {
            $filesToDelete = [];

            foreach ($products as $product) {
                if ($product->image) {
                    $filesToDelete[] = $product->image;
                }

                foreach ($product->images as $image) {
                    $filesToDelete[] = $image->image;
                }
            }

            DB::transaction(function () use ($products) {
                foreach ($products as $product) {
                    $product->delete();
                }
            });

            if (!empty($filesToDelete)) {
                Storage::disk('public')->delete($filesToDelete);
            }

            $message = $products->count() . ' product(s) deleted successfully.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    /**
     * Generate a unique product slug.
     */
    private function generateSlug(
        string $value,
        ?int $ignoreId = null
    ): string {
        $original = Str::slug($value);

        if ($original === '') {
            $original = 'product';
        }

        $slug = $original;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }
}
