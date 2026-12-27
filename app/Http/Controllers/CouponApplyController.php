<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CouponApplyController extends Controller
{
    public function apply(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return response()->json([
                'message' => 'Your cart is empty.',
            ], 422);
        }

        $subtotal = collect($cart)->sum(
            fn ($item) => (float) $item['price'] * (int) $item['quantity']
        );

        $coupon = Coupon::where('code', strtoupper(trim($validated['code'])))
            ->lockForUpdate()
            ->first();

        if (!$coupon || !$coupon->isValid()) {
            return response()->json([
                'message' => 'This coupon is invalid, expired or unavailable.',
            ], 422);
        }

        if ($subtotal < (float) $coupon->min_order_amount) {
            return response()->json([
                'message' => 'Minimum order amount for this coupon is ৳'
                    . number_format((float) $coupon->min_order_amount, 2),
            ], 422);
        }

        if (auth()->check()) {
            $userUsage = CouponUsage::where('coupon_id', $coupon->id)
                ->where('user_id', auth()->id())
                ->count();

            if (
                $coupon->per_customer_limit !== null &&
                $userUsage >= $coupon->per_customer_limit
            ) {
                return response()->json([
                    'message' => 'You have reached the usage limit for this coupon.',
                ], 422);
            }
        }

        $discount = $coupon->calculateDiscount($subtotal);

        if ($discount <= 0) {
            return response()->json([
                'message' => 'This coupon cannot be applied to your cart.',
            ], 422);
        }

        session([
            'applied_coupon' => [
                'coupon_id' => $coupon->id,
                'code' => $coupon->code,
                'discount' => $discount,
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Coupon applied successfully.',
            'coupon' => [
                'code' => $coupon->code,
                'discount' => number_format($discount, 2, '.', ''),
                'total' => number_format(max(0, $subtotal - $discount), 2, '.', ''),
            ],
        ]);
    }

    public function remove(): JsonResponse
    {
        session()->forget('applied_coupon');

        return response()->json([
            'success' => true,
            'message' => 'Coupon removed successfully.',
        ]);
    }
}
