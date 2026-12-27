<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        return view('admin.coupons.index');
    }

    public function data(Request $request): JsonResponse
    {
        $query = Coupon::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        return response()->json([
            'data' => $query->latest()->get()->map(fn ($coupon) => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'description' => $coupon->description ?? '—',
                'type' => ucfirst($coupon->type),
                'value' => $coupon->type === 'percentage'
                    ? number_format((float) $coupon->value, 2) . '%'
                    : '৳' . number_format((float) $coupon->value, 2),
                'min_order_amount' => '৳' . number_format((float) $coupon->min_order_amount, 2),
                'usage' => $coupon->used_count . ' / ' . ($coupon->usage_limit ?? '∞'),
                'expires_at' => $coupon->expires_at?->format('d M Y') ?? 'Never',
                'status' => $coupon->is_active ? 'Active' : 'Inactive',
            ]),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => [
                'required', 'string', 'max:50',
                'regex:/^[A-Za-z0-9_-]+$/',
                'unique:coupons,code',
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::in(['fixed', 'percentage'])],
            'value' => ['required', 'numeric', 'gt:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'gt:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'per_customer_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($validated['type'] === 'percentage' && $validated['value'] > 100) {
            return response()->json([
                'message' => 'Percentage discount cannot exceed 100%.',
                'errors' => ['value' => ['Percentage discount cannot exceed 100%.']],
            ], 422);
        }

        if ($validated['type'] === 'fixed' && isset($validated['max_discount_amount'])) {
            return response()->json([
                'message' => 'Maximum discount limit is only applicable to percentage coupons.',
                'errors' => ['max_discount_amount' => ['Remove maximum discount for fixed coupons.']],
            ], 422);
        }

        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->boolean('is_active');

        Coupon::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Coupon created successfully.',
        ], 201);
    }

    public function show(Coupon $coupon): JsonResponse
    {
        return response()->json([
            'coupon' => $coupon,
        ]);
    }

    public function update(Request $request, Coupon $coupon): JsonResponse
    {
        $validated = $request->validate([
            'code' => [
                'required', 'string', 'max:50',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('coupons', 'code')->ignore($coupon->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::in(['fixed', 'percentage'])],
            'value' => ['required', 'numeric', 'gt:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'gt:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'per_customer_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($validated['type'] === 'percentage' && $validated['value'] > 100) {
            return response()->json([
                'message' => 'Percentage discount cannot exceed 100%.',
                'errors' => ['value' => ['Percentage discount cannot exceed 100%.']],
            ], 422);
        }

        if ($validated['type'] === 'fixed' && isset($validated['max_discount_amount'])) {
            return response()->json([
                'message' => 'Maximum discount limit is only applicable to percentage coupons.',
                'errors' => ['max_discount_amount' => ['Remove maximum discount for fixed coupons.']],
            ], 422);
        }

        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->boolean('is_active');

        $coupon->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Coupon updated successfully.',
        ]);
    }

    public function destroy(Coupon $coupon): JsonResponse
    {
        $coupon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Coupon deleted successfully.',
        ]);
    }
}
