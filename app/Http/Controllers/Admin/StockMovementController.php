<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StockMovementController extends Controller
{
    public function index()
    {
        $products = Product::with([
            'variations:id,product_id,sku,size,color,stock_quantity,is_active'
        ])
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'sku',
                'stock_quantity',
                'is_active'
            ]);

        // Products without variations use their own stock.
        // Products with variations use variation stock instead.
        $stockItems = $products->flatMap(function ($product) {
            if ($product->variations->isNotEmpty()) {
                return $product->variations;
            }

            return collect([$product]);
        });

        $totalStock = $stockItems->sum('stock_quantity');

        $lowStock = $stockItems->filter(function ($item) use ($products) {
            $product = $item instanceof Product
                ? $item
                : $products->firstWhere('id', $item->product_id);

            return $product &&
                $product->is_active &&
                ($item instanceof Product || $item->is_active) &&
                $item->stock_quantity > 0 &&
                $item->stock_quantity <= config('inventory.low_stock_threshold', 5);
        })->count();

        $outOfStock = $stockItems->filter(function ($item) use ($products) {
            $product = $item instanceof Product
                ? $item
                : $products->firstWhere('id', $item->product_id);

            return $product &&
                $product->is_active &&
                ($item instanceof Product || $item->is_active) &&
                $item->stock_quantity <= 0;
        })->count();

        return view('admin.inventory.index', compact(
            'products',
            'totalStock',
            'lowStock',
            'outOfStock'
        ));
    }

    public function adjust(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'variation_id' => [
                'nullable',
                'integer',
                'exists:product_variations,id',
            ],
            'action' => [
                'required',
                Rule::in(['add', 'remove', 'set']),
            ],
            'quantity' => [
                'required',
                'integer',
                'min:0',
                'max:1000000',
            ],
            'reason' => [
                'required',
                Rule::in([
                    'purchase',
                    'return',
                    'damage',
                    'correction',
                    'other',
                ]),
            ],
            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        if (
            $validated['action'] !== 'set' &&
            $validated['quantity'] < 1
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Quantity must be greater than zero.',
            ], 422);
        }

        $movement = DB::transaction(function () use ($validated) {

            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $variation = null;

            if (!empty($validated['variation_id'])) {
                $variation = ProductVariation::whereKey($validated['variation_id'])
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                if (!$variation) {
                    abort(422, 'Selected variation does not belong to this product.');
                }
            }

            $stockable = $variation ?? $product;

            $previousQuantity = (int) $stockable->stock_quantity;
            $quantity = (int) $validated['quantity'];

            $newQuantity = match ($validated['action']) {
                'add' => $previousQuantity + $quantity,
                'remove' => $previousQuantity - $quantity,
                'set' => $quantity,
            };

            if ($newQuantity < 0) {
                abort(422, 'Insufficient stock for this adjustment.');
            }

            $stockable->update([
                'stock_quantity' => $newQuantity,
            ]);

            $difference = $newQuantity - $previousQuantity;

            return StockMovement::create([
                'product_id' => $product->id,
                'variation_id' => $variation?->id,
                'user_id' => auth()->id(),
                'type' => 'adjustment',
                'quantity' => $difference,
                'previous_quantity' => $previousQuantity,
                'new_quantity' => $newQuantity,
                'reason' => $validated['reason'],
                'note' => $validated['note'] ?? null,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Stock adjusted successfully.',
            'movement' => $movement->load('product', 'variation', 'user'),
        ]);
    }

    public function history(Request $request)
    {
        $query = StockMovement::with([
            'product:id,name,sku',
            'variation:id,sku,size,color',
            'user:id,name',
        ])->latest();

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('reason')) {
            $query->where('reason', $request->reason);
        }

        $movements = $query->paginate(20)->withQueryString();

        $products = Product::orderBy('name')
            ->get(['id', 'name', 'sku']);

        return view('admin.inventory.history', compact(
            'movements',
            'products'
        ));
    }


    public function export()
    {
        $products = Product::with([
            'variations:id,product_id,sku,size,color,stock_quantity,is_active',
        ])
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'sku',
                'stock_quantity',
                'is_active',
            ]);

        $threshold = (int) config('inventory.low_stock_threshold', 5);

        return response()->streamDownload(function () use ($products, $threshold) {
            $file = fopen('php://output', 'w');

            // Excel UTF-8 compatibility
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Product Name',
                'Product SKU',
                'Variation Size',
                'Variation Color',
                'Variation SKU',
                'Stock Quantity',
                'Stock Status',
                'Status',
            ]);

            foreach ($products as $product) {
                if ($product->variations->isNotEmpty()) {
                    foreach ($product->variations as $variation) {
                        $quantity = (int) $variation->stock_quantity;

                        $stockStatus = $quantity <= 0
                            ? 'Out of Stock'
                            : ($quantity <= $threshold ? 'Low Stock' : 'In Stock');

                        fputcsv($file, [
                            $product->name,
                            $product->sku,
                            $variation->size,
                            $variation->color,
                            $variation->sku,
                            $quantity,
                            $stockStatus,
                            ($product->is_active && $variation->is_active)
                                ? 'Active'
                                : 'Inactive',
                        ]);
                    }

                    continue;
                }

                $quantity = (int) $product->stock_quantity;

                $stockStatus = $quantity <= 0
                    ? 'Out of Stock'
                    : ($quantity <= $threshold ? 'Low Stock' : 'In Stock');

                fputcsv($file, [
                    $product->name,
                    $product->sku,
                    '',
                    '',
                    '',
                    $quantity,
                    $stockStatus,
                    $product->is_active ? 'Active' : 'Inactive',
                ]);
            }

            fclose($file);
        }, 'inventory-report-' . now()->format('Y-m-d-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
