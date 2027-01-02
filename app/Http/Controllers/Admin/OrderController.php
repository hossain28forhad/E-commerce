<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\StockMovement;

class OrderController extends Controller
{
    public function index()
    {
        return view('admin.orders.index');
    }

    public function data(Request $request)
    {
        $query = Order::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('order_status')) {
            $query->where('order_status', $request->order_status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        return response()->json([
            'data' => $query->latest()->get()->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer_name' => $order->customer_name,
                    'phone' => $order->phone,
                    'total' => number_format($order->total, 2),
                    'order_status' => $order->order_status,
                    'payment_status' => $order->payment_status,
                    'date' => $order->created_at->format('d M Y'),
                    'show_url' => route('admin.orders.show', $order),
                ];
            }),
        ]);
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => [
                'required',
                Rule::in([
                    'pending',
                    'processing',
                    'shipped',
                    'delivered',
                    'cancelled',
                ]),
            ],
            'payment_status' => [
                'required',
                Rule::in([
                    'pending',
                    'paid',
                    'failed',
                    'refunded',
                ]),
            ],
            'payment_verification_note' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'transaction_id' => [
                'nullable',
                'string',
                'max:255',
            ],

            'payment_reference' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        // Online payment requires a transaction ID before marking as paid.
        if (
            $validated['payment_status'] === 'paid' &&
            in_array($order->payment_method, ['bkash', 'nagad'], true) &&
            blank($validated['transaction_id'] ?? $order->transaction_id)
        ) {
            throw ValidationException::withMessages([
                'transaction_id' => 'Transaction ID is required to verify online payment.',
            ]);
        }

        DB::transaction(function () use ($order, $validated) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $validated['order_status'];
            $oldStatus = $lockedOrder->order_status;

            // A cancelled order cannot be reactivated.
            if (
                $oldStatus === 'cancelled' &&
                $newStatus !== 'cancelled'
            ) {
                throw ValidationException::withMessages([
                    'order_status' => 'A cancelled order cannot be reactivated.',
                ]);
            }

            // Delivered orders cannot be cancelled.
            if (
                $oldStatus === 'delivered' &&
                $newStatus === 'cancelled'
            ) {
                throw ValidationException::withMessages([
                    'order_status' => 'A delivered order cannot be cancelled.',
                ]);
            }


            // Restore stock and record movements only on first cancellation.
            if (
                $newStatus === 'cancelled' &&
                $oldStatus !== 'cancelled'
            ) {
                $lockedOrder->load('items.product', 'items.variation');

                foreach ($lockedOrder->items as $item) {

                    $stockable = null;
                    $variationId = null;

                    if ($item->variation_id) {

                        if (!$item->variation) {
                            continue;
                        }

                        $stockable = $item->variation;
                        $variationId = $item->variation_id;
                    } else {

                        $isVariationItem = filled($item->variation) ||
                            (
                                $item->sku &&
                                $item->product &&
                                $item->sku !== $item->product->sku
                            );

                        if ($isVariationItem || !$item->product) {
                            continue;
                        }

                        $stockable = $item->product;
                    }

                    $previousQuantity = (int) $stockable->stock_quantity;
                    $restoredQuantity = (int) $item->quantity;

                    $stockable->increment('stock_quantity', $restoredQuantity);

                    $newQuantity = (int) $stockable->fresh()->stock_quantity;

                    StockMovement::create([
                        'product_id' => $item->product_id,
                        'variation_id' => $variationId,
                        'user_id' => auth()->id(),
                        'type' => 'cancellation',
                        'quantity' => $restoredQuantity,
                        'previous_quantity' => $previousQuantity,
                        'new_quantity' => $newQuantity,
                        'reason' => 'cancellation',
                        'note' => 'Stock restored for Order: ' . $lockedOrder->order_number,
                    ]);
                }
            }


            // Handle payment timestamp.
            $updateData = $validated;

            if ($validated['payment_status'] === 'paid') {

                // Set paid_at only when payment becomes paid.
                if ($lockedOrder->payment_status !== 'paid') {
                    $updateData['paid_at'] = now();
                }
            } else {
                // Clear paid_at when payment is no longer paid.
                $updateData['paid_at'] = null;
            }

            $lockedOrder->update($updateData);

            // Save order status history only when status changes.
            if ($oldStatus !== $newStatus) {
                $lockedOrder->statusHistories()->create([
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'changed_by' => auth()->id(),
                    'note' => null,
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Order updated successfully.',
        ]);
    }
}
