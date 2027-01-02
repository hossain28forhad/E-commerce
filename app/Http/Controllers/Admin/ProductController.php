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
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
     * Export all or selected products as CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'mode' => [
                'required',
                Rule::in(['all', 'selected']),
            ],
            'ids' => [
                'required_if:mode,selected',
                'array',
                'min:1',
                'max:100',
            ],
            'ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
        ]);

        $query = Product::with(['category', 'brand'])
            ->orderBy('id');

        if ($validated['mode'] === 'selected') {
            $query->whereIn('id', $validated['ids']);
        }

        $filename = 'products-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $file = fopen('php://output', 'w');

            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'ID',
                'Product Name',
                'SKU',
                'Slug',
                'Category',
                'Brand',
                'Regular Price',
                'Discount Price',
                'Stock Quantity',
                'Active',
                'Featured',
                'Created At',
            ]);

            $query->chunk(500, function ($products) use ($file) {
                foreach ($products as $product) {
                    fputcsv($file, [
                        $product->id,
                        $product->name,
                        $product->sku,
                        $product->slug,
                        $product->category?->name ?? '',
                        $product->brand?->name ?? '',
                        $product->price,
                        $product->discount_price,
                        $product->stock_quantity,
                        $product->is_active ? 'Yes' : 'No',
                        $product->is_featured ? 'Yes' : 'No',
                        $product->created_at?->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Import products from CSV.
     */
    public function import(Request $request): JsonResponse
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:10240',
            ],
        ]);

        $file = fopen($request->file('file')->getRealPath(), 'r');

        if (!$file) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to read the uploaded CSV file.',
            ], 422);
        }

        $headers = fgetcsv($file, null, ',', '"', '');

        if (!$headers) {
            fclose($file);

            return response()->json([
                'success' => false,
                'message' => 'The CSV file is empty.',
            ], 422);
        }

        // Remove UTF-8 BOM and normalize header names.
        $headers = array_map(function ($header) {
            $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header);

            return strtolower(trim($header));
        }, $headers);

        $requiredHeaders = [
            'product name',
            'sku',
            'category',
            'regular price',
            'stock quantity',
        ];

        $missingHeaders = array_diff($requiredHeaders, $headers);

        if (!empty($missingHeaders)) {
            fclose($file);

            return response()->json([
                'success' => false,
                'message' => 'Missing required CSV columns: '
                    . implode(', ', $missingHeaders),
            ], 422);
        }

        $imported = 0;
        $failed = 0;
        $errors = [];
        $rowNumber = 1;

        while (($columns = fgetcsv($file, null, ',', '"', '')) !== false) {
            $rowNumber++;

            // Skip completely empty rows.
            if (
                count(array_filter(
                    $columns,
                    fn($value) => trim((string) $value) !== ''
                )) === 0
            ) {
                continue;
            }

            $row = [];

            foreach ($headers as $index => $header) {
                $row[$header] = trim((string) ($columns[$index] ?? ''));
            }

            $categoryName = $row['category'] ?? '';
            $brandName = $row['brand'] ?? '';

            $category = Category::where('name', $categoryName)->first();

            $brand = $brandName !== ''
                ? Brand::where('name', $brandName)->first()
                : null;

            $active = $this->parseCsvBoolean(
                $row['active'] ?? 'Yes',
                true
            );

            $featured = $this->parseCsvBoolean(
                $row['featured'] ?? 'No',
                false
            );

            $data = [
                'name' => $row['product name'] ?? '',
                'sku' => $row['sku'] ?? '',
                'price' => $row['regular price'] ?? '',
                'discount_price' => ($row['discount price'] ?? '') !== ''
                    ? $row['discount price']
                    : null,
                'stock_quantity' => $row['stock quantity'] ?? '',
                'is_active' => $active,
                'is_featured' => $featured,
            ];

            $validator = Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'sku' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('products', 'sku'),
                ],
                'price' => ['required', 'numeric', 'min:0'],
                'discount_price' => [
                    'nullable',
                    'numeric',
                    'min:0',
                    'lt:price',
                ],
                'stock_quantity' => [
                    'required',
                    'integer',
                    'min:0',
                ],
                'is_active' => ['required', 'boolean'],
                'is_featured' => ['required', 'boolean'],
            ]);

            $rowErrors = $validator->errors()->all();

            if (!$category) {
                $rowErrors[] = "Category '{$categoryName}' was not found.";
            }

            if ($brandName !== '' && !$brand) {
                $rowErrors[] = "Brand '{$brandName}' was not found.";
            }

            if ($active === null) {
                $rowErrors[] = 'Invalid Active value. Use Yes or No.';
            }

            if ($featured === null) {
                $rowErrors[] = 'Invalid Featured value. Use Yes or No.';
            }

            if (!empty($rowErrors)) {
                $failed++;

                $errors[] = [
                    'row' => $rowNumber,
                    'sku' => $data['sku'],
                    'errors' => $rowErrors,
                ];

                continue;
            }

            try {
                DB::transaction(function () use (
                    $data,
                    $row,
                    $category,
                    $brand
                ) {
                    $slugValue = ($row['slug'] ?? '') !== ''
                        ? $row['slug']
                        : $data['name'];

                    $slug = $this->generateSlug($slugValue);

                    Product::create([
                        'category_id' => $category->id,
                        'brand_id' => $brand?->id,
                        'name' => $data['name'],
                        'slug' => $slug,
                        'sku' => $data['sku'],
                        'price' => $data['price'],
                        'discount_price' => $data['discount_price'],
                        'stock_quantity' => $data['stock_quantity'],
                        'is_active' => $data['is_active'],
                        'is_featured' => $data['is_featured'],
                    ]);
                });

                $imported++;
            } catch (\Throwable $exception) {
                $failed++;

                $errors[] = [
                    'row' => $rowNumber,
                    'sku' => $data['sku'],
                    'errors' => [
                        'Unable to import this product. Check its data and try again.',
                    ],
                ];
            }
        }

        fclose($file);

        return response()->json([
            'success' => true,
            'message' => 'Product import completed.',
            'imported' => $imported,
            'failed' => $failed,
            'errors' => $errors,
        ]);
    }

    /**
     * Convert CSV Yes/No values to boolean.
     */
    private function parseCsvBoolean(
        ?string $value,
        bool $default = false
    ): ?bool {
        if ($value === null || trim($value) === '') {
            return $default;
        }

        return match (strtolower(trim($value))) {
            'yes', '1', 'true' => true,
            'no', '0', 'false' => false,
            default => null,
        };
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
            'ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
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

            $message = $products->count()
                . ' product(s) activated successfully.';
        } elseif ($validated['action'] === 'deactivate') {
            Product::whereIn('id', $products->pluck('id'))
                ->update(['is_active' => false]);

            $message = $products->count()
                . ' product(s) deactivated successfully.';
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

            $message = $products->count()
                . ' product(s) deleted successfully.';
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
