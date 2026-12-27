<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
        ]);

        DB::transaction(function () use ($order, $validated) {

            // Lock order to prevent duplicate cancellation.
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

            // Restore stock only on the first cancellation.
            if (
                $newStatus === 'cancelled' &&
                $oldStatus !== 'cancelled'
            ) {
                $lockedOrder->load('items.product', 'items.variation');

                foreach ($lockedOrder->items as $item) {

                    // Variation product: restore variation stock.
                    if ($item->variation_id) {
                        if ($item->variation) {
                            $item->variation->increment(
                                'stock_quantity',
                                $item->quantity
                            );
                        }

                        continue;
                    }

                    // A deleted variation may have a null foreign key.
                    // Do not mistakenly add its stock to the main product.
                    $isVariationItem = filled($item->variation) ||
                        (
                            $item->sku &&
                            $item->product &&
                            $item->sku !== $item->product->sku
                        );

                    if ($isVariationItem) {
                        continue;
                    }

                    // Regular product: restore product stock.
                    if ($item->product) {
                        $item->product->increment(
                            'stock_quantity',
                            $item->quantity
                        );
                    }
                }
            }

            $lockedOrder->update($validated);
        });

        return response()->json([
            'success' => true,
            'message' => 'Order updated successfully.',
        ]);
    }
}

