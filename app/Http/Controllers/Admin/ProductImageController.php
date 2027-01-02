<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    /**
     * Upload multiple product gallery images.
     */
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $uploadedPaths = [];

        try {
            DB::transaction(function () use ($validated, $product, &$uploadedPaths) {
                $nextOrder = (int) $product->images()->max('sort_order') + 1;

                foreach ($validated['images'] as $index => $image) {
                    $path = $image->store('products/gallery', 'public');

                    $uploadedPaths[] = $path;

                    $product->images()->create([
                        'image' => $path,
                        'sort_order' => $nextOrder + $index,
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($uploadedPaths);

            throw $exception;
        }

        return response()->json([
            'success' => true,
            'message' => 'Product images uploaded successfully.',
        ]);
    }

    /**
     * Delete a product gallery image.
     */
    public function destroy(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);

        $imagePath = $image->image;

        $image->delete();

        Storage::disk('public')->delete($imagePath);

        return response()->json([
            'success' => true,
            'message' => 'Product image deleted successfully.',
        ]);
    }

    /**
     * Reorder product gallery images.
     */
    public function reorder(Request $request, Product $product)
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => [
                'required',
                'integer',
                'distinct',
                'exists:product_images,id',
            ],
        ]);

        $submitted = array_map('intval', $validated['images']);

        $productImageIds = $product->images()
            ->whereIn('id', $submitted)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        abort_unless(
            count($productImageIds) === count($submitted)
            && count(array_diff($submitted, $productImageIds)) === 0,
            422
        );

        DB::transaction(function () use ($submitted) {
            foreach ($submitted as $position => $imageId) {
                ProductImage::whereKey($imageId)->update([
                    'sort_order' => $position,
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Product image order updated successfully.',
        ]);
    }
}