<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // عرض السلة
    public function index()
    {
        $cartItems = CartItem::with('product')
                            ->where('user_id', Auth::id())
                            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return response()->json([
            'success' => true,
            'data' => $cartItems,
            'total' => $total,
            'count' => $cartItems->count()
        ]);
    }

    // إضافة منتج للسلة
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return response()->json([
                'success' => false,
                'message' => 'المخزون غير كافي'
            ], 400);
        }

        $cartItem = CartItem::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $validated['product_id']
            ],
            [
                'quantity' => $validated['quantity']
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المنتج للسلة',
            'data' => $cartItem
        ]);
    }

    // تحديث كمية المنتج
    public function update(Request $request, $id)
    {
        $cartItem = CartItem::where('id', $id)
                           ->where('user_id', Auth::id())
                           ->firstOrFail();

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if ($cartItem->product->stock < $validated['quantity']) {
            return response()->json([
                'success' => false,
                'message' => 'المخزون غير كافي'
            ], 400);
        }

        $cartItem->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الكمية',
            'data' => $cartItem
        ]);
    }

    // حذف منتج من السلة
    public function remove($id)
    {
        $cartItem = CartItem::where('id', $id)
                           ->where('user_id', Auth::id())
                           ->firstOrFail();

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المنتج من السلة'
        ]);
    }

    // تفريغ السلة
    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم تفريغ السلة'
        ]);
    }

    // عدد العناصر في السلة
    public function count()
    {
        $count = CartItem::where('user_id', Auth::id())->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }
}
