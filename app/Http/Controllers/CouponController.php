<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    // عرض جميع الكوبونات (Admin)
    public function index()
    {
        $coupons = Coupon::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $coupons
        ]);
    }

    // إنشاء كوبون جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons|max:50',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'active' => 'nullable|boolean',
            'expires_at' => 'nullable|date'
        ]);

        $coupon = Coupon::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء الكوبون بنجاح',
            'data' => $coupon
        ], 201);
    }

    // تحديث كوبون
    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $validated = $request->validate([
            'code' => 'sometimes|string|unique:coupons,code,' . $id . '|max:50',
            'type' => 'sometimes|in:percent,fixed',
            'value' => 'sometimes|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'active' => 'nullable|boolean',
            'expires_at' => 'nullable|date'
        ]);

        $coupon->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الكوبون',
            'data' => $coupon
        ]);
    }

    // حذف كوبون
    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الكوبون'
        ]);
    }

    // التحقق من صحة الكوبون وحساب الخصم
    public function validate(Request $request)
    {
        $request->validate([
            'code'     => 'required|string',
            'subtotal' => 'nullable|numeric|min:0',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))
                        ->where('active', true)
                        ->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'الكوبون غير صحيح أو غير نشط',
            ], 422);
        }

        if ($coupon->expires_at && $coupon->expires_at < now()) {
            return response()->json([
                'success' => false,
                'message' => 'انتهت صلاحية الكوبون',
            ], 422);
        }

        if ($coupon->max_uses && $coupon->used_count >= $coupon->max_uses) {
            return response()->json([
                'success' => false,
                'message' => 'انتهت عدد الاستخدامات المسموحة للكوبون',
            ], 422);
        }

        $subtotal = (float) ($request->subtotal ?? 0);

        $discount = $coupon->type === 'percent'
            ? round($subtotal * $coupon->value / 100, 2)
            : min((float) $coupon->value, $subtotal);

        return response()->json([
            'success'  => true,
            'message'  => 'تم تطبيق الكوبون بنجاح',
            'discount' => $discount,
            'data'     => $coupon,
        ]);
    }
}
