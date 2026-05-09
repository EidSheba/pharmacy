<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // عرض طلبات المستخدم
    public function myOrders()
    {
        $orders = Order::with('items.product')
                      ->where('user_id', Auth::id())
                      ->orderBy('created_at', 'desc')
                      ->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    // عرض تفاصيل طلب واحد
    public function show($id)
    {
        $order = Order::with('items.product')
                     ->where('user_id', Auth::id())
                     ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    // إنشاء طلب جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:1000',
            'coupon_code' => 'nullable|string|max:50'
        ]);

        // الحصول على عناصر السلة
        $cartItems = CartItem::where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'السلة فارغة'
            ], 400);
        }

        // حساب الإجمالي
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->quantity * $item->product->price;
        }

        // تطبيق الكوبون إن وجد
        $discount = 0;
        if (isset($validated['coupon_code'])) {
            $coupon = Coupon::where('code', $validated['coupon_code'])
                           ->where('active', true)
                           ->first();

            if ($coupon) {
                if ($coupon->type === 'percentage') {
                    $discount = ($total * $coupon->value) / 100;
                } else {
                    $discount = $coupon->value;
                }
                $total -= $discount;
            }
        }

        // إنشاء الطلب
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'ORD-' . time(),
            'total' => $total,
            'discount' => $discount,
            'status' => 'pending',
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'] ?? null,
            'notes' => $validated['notes'] ?? null
        ]);

        // إضافة عناصر الطلب
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price
            ]);

            // تحديث المخزون
            $item->product->decrement('stock', $item->quantity);
        }

        // تفريغ السلة
        CartItem::where('user_id', Auth::id())->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء الطلب بنجاح',
            'data' => $order
        ], 201);
    }

    // عرض جميع الطلبات (Admin)
    public function allOrders(Request $request)
    {
        $query = Order::with('user:id,name,email', 'items.product:id,name,price')
                      ->orderBy('created_at', 'desc');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('order_number', 'like', $s)
                  ->orWhere('customer_name', 'like', $s)
                  ->orWhere('customer_email', 'like', $s)
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', $s)->orWhere('email', 'like', $s));
            });
        }

        $orders = $query->paginate(25);

        return response()->json([
            'success' => true,
            'data'    => $orders,
            'total'   => $orders->total(),
        ]);
    }

    // تحديث حالة الطلب (Admin only)
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث حالة الطلب',
            'data' => $order
        ]);
    }
}
