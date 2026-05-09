<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // عرض جميع الفئات
    public function index()
    {
        $categories = Category::where('active', true)
                            ->with('products')
                            ->orderBy('name')
                            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    // عرض فئة واحدة مع منتجاتها
    public function show($id)
    {
        $category = Category::with('products')
                          ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }

    // إنشاء فئة جديدة (Admin)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'active' => 'nullable|boolean'
        ]);

        $validated['slug'] = \Str::slug($validated['name']);
        $category = Category::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء الفئة بنجاح',
            'data' => $category
        ], 201);
    }

    // تحديث فئة
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'active' => 'nullable|boolean'
        ]);

        if (isset($validated['name']) && $validated['name'] !== $category->name) {
            $validated['slug'] = \Str::slug($validated['name']);
        }

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الفئة',
            'data' => $category
        ]);
    }

    // حذف فئة
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // تحقق من وجود منتجات مرتبطة
        if ($category->products()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف فئة بها منتجات'
            ], 400);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الفئة'
        ]);
    }
}
