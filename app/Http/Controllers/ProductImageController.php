<?php

namespace App\Http\Controllers;

use App\Models\ProductImage;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    // إضافة صورة للمنتج
    public function store(Request $request, $productId)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'is_primary' => 'nullable|boolean',
            'sort_order' => 'nullable|integer'
        ]);

        $product = Product::findOrFail($productId);

        if ($request->file('image')) {
            $path = $request->file('image')->store('products', 'public');

            $image = ProductImage::create([
                'product_id' => $productId,
                'path' => $path,
                'is_primary' => $validated['is_primary'] ?? false,
                'sort_order' => $validated['sort_order'] ?? 0
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة الصورة بنجاح',
                'data' => $image
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'فشل تحميل الصورة'
        ], 400);
    }

    // تحديث الصورة
    public function update(Request $request, $id)
    {
        $image = ProductImage::findOrFail($id);

        $validated = $request->validate([
            'is_primary' => 'nullable|boolean',
            'sort_order' => 'nullable|integer'
        ]);

        $image->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الصورة',
            'data' => $image
        ]);
    }

    // حذف الصورة
    public function destroy($id)
    {
        $image = ProductImage::findOrFail($id);

        if (file_exists(storage_path('app/public/' . $image->path))) {
            unlink(storage_path('app/public/' . $image->path));
        }

        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الصورة'
        ]);
    }

    // حذف جميع صور المنتج
    public function deleteAll($productId)
    {
        $images = ProductImage::where('product_id', $productId)->get();

        foreach ($images as $image) {
            if (file_exists(storage_path('app/public/' . $image->path))) {
                unlink(storage_path('app/public/' . $image->path));
            }
            $image->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم حذف جميع الصور'
        ]);
    }
}
