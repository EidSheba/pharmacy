<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // عرض جميع المنتجات
    public function index(Request $request)
    {
        $query = Product::with('category', 'images')
                        ->withAvg(['reviews' => fn($q) => $q->where('active', true)], 'rating');

        if (!$request->boolean('active_only', false)) {
            $query->where('active', true);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', $s)
                  ->orWhere('brand', 'like', $s)
                  ->orWhere('description', 'like', $s);
            });
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', (float) $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', (float) $request->price_max);
        }

        if ($request->boolean('has_discount')) {
            $query->where('discount', '>', 0);
        }

        $sortBy = $request->get('sort', 'latest');
        match ($sortBy) {
            'price_low'  => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'popular'    => $query->orderBy('featured', 'desc')->orderBy('created_at', 'desc'),
            default      => $query->orderBy('created_at', 'desc'),
        };

        $perPage = min((int) $request->get('per_page', 12), 50);
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $products,
            'categories' => Category::all()
        ]);
    }

    // عرض منتج واحد
    public function show($id)
    {
        $product = Product::with('images', 'category')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    // إنشاء منتج جديد (Dashboard)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'brand'              => 'nullable|string|max:255',
            'category_id'        => 'required|exists:categories,id',
            'price'              => 'required|numeric|min:0',
            'original_price'     => 'nullable|numeric|min:0',
            'discount'           => 'nullable|integer|min:0|max:100',
            'description'        => 'nullable|string',
            'ingredients'        => 'nullable|string',
            'how_to_use'         => 'nullable|string',
            'stock'              => 'required|integer|min:0',
            'sku'                => 'nullable|string|unique:products', // ignored — auto-generated below
            'featured'           => 'nullable|boolean',
            'active'             => 'nullable|boolean',
            'primary_image'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'additional_images'  => 'nullable|array|max:4',
            'additional_images.*'=> 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $validated['slug'] = \Str::slug($validated['name']);
        $validated['sku']  = $this->generateSku($validated['category_id']);
        $product = Product::create(\Arr::except($validated, ['primary_image', 'additional_images']));

        if ($request->hasFile('primary_image')) {
            $path = $request->file('primary_image')->store('products', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'path'       => $path,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        if ($request->hasFile('additional_images')) {
            foreach (array_slice($request->file('additional_images'), 0, 4) as $i => $img) {
                $path = $img->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path'       => $path,
                    'is_primary' => false,
                    'sort_order' => $i + 1,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء المنتج بنجاح',
            'data'    => $product->load('images')
        ], 201);
    }

    // تحديث منتج (Dashboard)
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name'               => 'sometimes|string|max:255',
            'brand'              => 'nullable|string|max:255',
            'category_id'        => 'sometimes|exists:categories,id',
            'price'              => 'sometimes|numeric|min:0',
            'original_price'     => 'nullable|numeric|min:0',
            'discount'           => 'nullable|integer|min:0|max:100',
            'description'        => 'nullable|string',
            'ingredients'        => 'nullable|string',
            'how_to_use'         => 'nullable|string',
            'stock'              => 'sometimes|integer|min:0',
            'sku'                => 'nullable|string|unique:products,sku,' . $id,
            'featured'           => 'nullable|boolean',
            'active'             => 'nullable|boolean',
            'primary_image'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'additional_images'  => 'nullable|array|max:4',
            'additional_images.*'=> 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'delete_image_ids'   => 'nullable|string',
        ]);

        if (isset($validated['name']) && $validated['name'] !== $product->name) {
            $validated['slug'] = \Str::slug($validated['name']);
        }

        $product->update(\Arr::except($validated, ['primary_image', 'additional_images', 'delete_image_ids']));

        // Delete selected images
        if ($request->filled('delete_image_ids')) {
            $ids = array_filter(explode(',', $request->delete_image_ids));
            foreach ($ids as $imgId) {
                $img = ProductImage::where('id', $imgId)->where('product_id', $id)->first();
                if ($img) {
                    Storage::disk('public')->delete($img->path);
                    $img->delete();
                }
            }
        }

        // Replace primary image
        if ($request->hasFile('primary_image')) {
            $existing = ProductImage::where('product_id', $id)->where('is_primary', true)->first();
            if ($existing) {
                Storage::disk('public')->delete($existing->path);
                $existing->delete();
            }
            $path = $request->file('primary_image')->store('products', 'public');
            ProductImage::create([
                'product_id' => $id,
                'path'       => $path,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        // Add new additional images (max 4 total)
        if ($request->hasFile('additional_images')) {
            $currentCount = ProductImage::where('product_id', $id)->where('is_primary', false)->count();
            $slots = max(0, 4 - $currentCount);
            foreach (array_slice($request->file('additional_images'), 0, $slots) as $i => $img) {
                $path = $img->store('products', 'public');
                ProductImage::create([
                    'product_id' => $id,
                    'path'       => $path,
                    'is_primary' => false,
                    'sort_order' => $currentCount + $i + 1,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث المنتج بنجاح',
            'data'    => $product->load('images')
        ]);
    }

    // حذف منتج
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->images()->delete();
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المنتج بنجاح'
        ]);
    }

    private function generateSku(int $categoryId): string
    {
        $prefix = 'PHR-' . str_pad($categoryId, 2, '0', STR_PAD_LEFT) . '-';
        do {
            $sku = $prefix . strtoupper(\Str::random(6));
        } while (Product::where('sku', $sku)->exists());

        return $sku;
    }

    // المنتجات المميزة
    public function featured()
    {
        $products = Product::where('active', true)
                          ->where('featured', true)
                          ->with('category', 'images')
                          ->withAvg(['reviews' => fn($q) => $q->where('active', true)], 'rating')
                          ->limit(8)
                          ->get();

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }
}
