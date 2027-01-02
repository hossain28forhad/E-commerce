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

        return view('admin.purchases.create', compact(
            'suppliers',
            'products'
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
}
