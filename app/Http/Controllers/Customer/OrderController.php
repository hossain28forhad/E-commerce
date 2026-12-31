<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Customer can only view their own order.
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load([
            'items',
            'statusHistories.changedBy',
        ]);

        return view('customer.orders.show', compact('order'));
    }
}