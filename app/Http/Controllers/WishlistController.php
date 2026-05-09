<?php

namespace App\Http\Controllers;

use App\Models\WishlistItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // عرض قائمة المفضلة
    public function index()
    {
        $wishlistItems = WishlistItem::with('product')
                                    ->where('user_id', Auth::id())
                                    ->get();

        return response()->json([
            'success' => true,
            'data' => $wishlistItems,
            'count' => $wishlistItems->count()
        ]);
    }

    // إضافة منتج للمفضلة
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $wishlistItem = WishlistItem::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $validated['product_id']
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المنتج للمفضلة',
            'data' => $wishlistItem
        ]);
    }

    // حذف من المفضلة
    public function remove($id)
    {
        $wishlistItem = WishlistItem::where('id', $id)
                                   ->where('user_id', Auth::id())
                                   ->firstOrFail();

        $wishlistItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المنتج من المفضلة'
        ]);
    }

    // التحقق من وجود منتج في المفضلة
    public function check($productId)
    {
        $exists = WishlistItem::where('user_id', Auth::id())
                             ->where('product_id', $productId)
                             ->exists();

        return response()->json([
            'success' => true,
            'exists' => $exists
        ]);
    }

    // عدد العناصر في المفضلة
    public function count()
    {
        $count = WishlistItem::where('user_id', Auth::id())->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    // تفريغ المفضلة
    public function clear()
    {
        WishlistItem::where('user_id', Auth::id())->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم تفريغ المفضلة'
        ]);
    }
}
