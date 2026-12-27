<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('admin.customers.index');
    }

    public function data(Request $request)
    {
        $query = User::query()
            ->where('role', User::ROLE_CUSTOMER)
            ->withCount('orders')
            ->withSum('orders', 'total');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        return response()->json([
            'data' => $query->latest()->get()->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => $customer->phone ?? '—',
                    'orders_count' => $customer->orders_count,
                    'total_spent' => number_format(
                        (float) ($customer->orders_sum_total ?? 0),
                        2
                    ),
                    'status' => $customer->is_active ? 'Active' : 'Inactive',
                    'show_url' => route('admin.customers.show', $customer),
                ];
            }),
        ]);
    }

    public function show(User $customer)
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);

        $customer->load([
            'orders' => fn ($query) => $query->latest(),
        ]);

        return view('admin.customers.show', compact('customer'));
    }

    public function updateStatus(User $customer)
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);

        $customer->update([
            'is_active' => ! $customer->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Customer status updated successfully.',
            'is_active' => $customer->is_active,
        ]);
    }
}

