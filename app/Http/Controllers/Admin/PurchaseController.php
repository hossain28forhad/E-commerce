<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\StockMovement;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user'])
            ->withCount('items')
            ->latest()
            ->paginate(15);

        return view('admin.purchases.index', compact('purchases'));
    }


    public function create()
    {
        $suppliers = Supplier::where('is_active', true)
            ->orderBy('company_name')
            ->get(['id', 'company_name']);

        $products = Product::with([
            'variations:id,product_id,sku,size,color,price,discount_price,stock_quantity,is_active',
        ])
            ->where('is_active', true)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'sku',
                'stock_quantity',
                'is_active',
            ]);

        // Prepare product data for JavaScript.
        $productData = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'has_variations' => $product->variations->isNotEmpty(),

                'variations' => $product->variations->map(function ($variation) {
                    return [
                        'id' => $variation->id,
                        'sku' => $variation->sku,
                        'size' => $variation->size,
                        'color' => $variation->color,
                        'stock' => $variation->stock_quantity,
                        'active' => (bool) $variation->is_active,
                    ];
                })->values()->all(),
            ];
        })->values()->all();

        return view('admin.purchases.create', compact(
            'suppliers',
            'products',
            'productData'
        ));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => [
                'required',
                'integer',
                'exists:suppliers,id',
            ],
            'purchase_date' => [
                'required',
                'date',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'items.*.variation_id' => [
                'nullable',
                'integer',
                'exists:product_variations,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],
            'items.*.unit_cost' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999',
            ],
        ]);

        $purchase = DB::transaction(function () use ($validated) {
            $supplier = Supplier::whereKey($validated['supplier_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$supplier->is_active) {
                throw ValidationException::withMessages([
                    'supplier_id' => 'Selected supplier is inactive.',
                ]);
            }

            $purchase = Purchase::create([
                'supplier_id' => $supplier->id,
                'user_id' => auth()->id(),
                'purchase_number' => 'PUR-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8)),
                'purchase_date' => $validated['purchase_date'],
                'subtotal' => 0,
                'total_amount' => 0,
                'status' => 'draft',
                'notes' => $validated['notes'] ?? null,
            ]);

            $subtotal = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "Product {$product->name} is inactive.",
                    ]);
                }

                $variation = null;

                if (!empty($item['variation_id'])) {
                    $variation = ProductVariation::whereKey($item['variation_id'])
                        ->where('product_id', $product->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$variation) {
                        throw ValidationException::withMessages([
                            'items' => "Invalid variation selected for {$product->name}.",
                        ]);
                    }

                    if (!$variation->is_active) {
                        throw ValidationException::withMessages([
                            'items' => "Selected variation of {$product->name} is inactive.",
                        ]);
                    }
                } elseif ($product->variations()->exists()) {
                    throw ValidationException::withMessages([
                        'items' => "Please select a variation for {$product->name}.",
                    ]);
                }

                $quantity = (int) $item['quantity'];
                $unitCost = (float) $item['unit_cost'];
                $lineTotal = round($quantity * $unitCost, 2);

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'variation_id' => $variation?->id,

                    // Product snapshot
                    'product_name' => $product->name,
                    'product_sku' => $variation?->sku ?? $product->sku,

                    // Variation snapshot
                    'variation_details' => $variation
                        ? collect([
                            $variation->size ? 'Size: ' . $variation->size : null,
                            $variation->color ? 'Color: ' . $variation->color : null,
                        ])->filter()->implode(', ')
                        : null,

                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'subtotal' => $lineTotal,
                ]);

                $subtotal += $lineTotal;
            }

            $purchase->update([
                'subtotal' => $subtotal,
                'total_amount' => $subtotal,
            ]);

            return $purchase;
        });

        return redirect()
            ->route('admin.purchases.show', $purchase)
            ->with('success', 'Purchase created successfully as draft.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load([
            'supplier',
            'user',
            'items.product',
            'items.variation',
        ]);

        return view('admin.purchases.show', compact('purchase'));
    }


    public function receive(Purchase $purchase)
    {
        DB::transaction(function () use ($purchase) {

            // Lock purchase to prevent duplicate receiving.
            $purchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only draft purchases can be received.
            if ($purchase->status !== 'draft') {
                throw ValidationException::withMessages([
                    'purchase' => 'This purchase has already been received or cannot be received.',
                ]);
            }

            $items = PurchaseItem::where('purchase_id', $purchase->id)
                ->orderBy('id')
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'purchase' => 'Cannot receive a purchase without items.',
                ]);
            }

            foreach ($items as $item) {

                // Lock product.
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$product->is_active) {
                    throw ValidationException::withMessages([
                        'purchase' => "Product {$product->name} is inactive.",
                    ]);
                }

                if ($item->variation_id) {

                    // Receive variation stock.
                    $variation = ProductVariation::whereKey($item->variation_id)
                        ->where('product_id', $product->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (!$variation->is_active) {
                        throw ValidationException::withMessages([
                            'purchase' => "A variation of {$product->name} is inactive.",
                        ]);
                    }

                    $previousQuantity = (int) $variation->stock_quantity;
                    $newQuantity = $previousQuantity + (int) $item->quantity;

                    $variation->update([
                        'stock_quantity' => $newQuantity,
                    ]);
                } else {

                    // Products with variations must receive variation stock.
                    if ($product->variations()->exists()) {
                        throw ValidationException::withMessages([
                            'purchase' => "A variation is required for {$product->name}.",
                        ]);
                    }

                    // Receive main product stock.
                    $previousQuantity = (int) $product->stock_quantity;
                    $newQuantity = $previousQuantity + (int) $item->quantity;

                    $product->update([
                        'stock_quantity' => $newQuantity,
                    ]);
                }

                // Record stock movement.
                StockMovement::create([
                    'product_id' => $product->id,
                    'variation_id' => $item->variation_id,
                    'purchase_id' => $purchase->id,
                    'user_id' => auth()->id(),
                    'type' => 'purchase',
                    'quantity' => (int) $item->quantity,
                    'previous_quantity' => $previousQuantity,
                    'new_quantity' => $newQuantity,
                    'reason' => 'purchase',
                    'note' => 'Stock received from purchase: ' . $purchase->purchase_number,
                ]);
            }

            // Mark purchase as received.
            $purchase->update([
                'status' => 'received',
                'received_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.purchases.show', $purchase)
            ->with('success', 'Purchase received successfully. Inventory stock has been updated.');
    }
}
