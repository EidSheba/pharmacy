<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function show($productId)
    {
        $reviews = Review::where('product_id', $productId)
                        ->where('active', true)
                        ->with('user:id,name')
                        ->orderBy('created_at', 'desc')
                        ->get();

        $avg = $reviews->avg('rating') ?? 0;

        $dist = [];
        for ($s = 5; $s >= 1; $s--) {
            $count = $reviews->where('rating', $s)->count();
            $dist[$s] = [
                'count' => $count,
                'pct'   => $reviews->count() > 0 ? round($count / $reviews->count() * 100) : 0,
            ];
        }

        return response()->json([
            'success'        => true,
            'data'           => $reviews->values(),
            'average_rating' => round($avg, 1),
            'total'          => $reviews->count(),
            'distribution'   => $dist,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'title'      => 'nullable|string|max:255',
            'body'       => 'required|string|max:2000',
        ]);

        // Prevent duplicate review from same user on same product
        $exists = Review::where('product_id', $validated['product_id'])
                        ->where('user_id', Auth::id())
                        ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'لقد قيّمت هذا المنتج من قبل',
            ], 422);
        }

        $review = Review::create([
            'product_id'        => $validated['product_id'],
            'user_id'           => Auth::id(),
            'rating'            => $validated['rating'],
            'title'             => $validated['title'] ?? null,
            'body'              => $validated['body'],
            'active'            => true,
            'verified_purchase' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'شكراً! تم إضافة تقييمك بنجاح',
            'data'    => $review->load('user:id,name'),
        ], 201);
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        if ($review->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'غير مسموح'], 403);
        }

        $review->delete();
        return response()->json(['success' => true, 'message' => 'تم حذف التقييم']);
    }

    public function index()
    {
        $reviews = Review::with('product:id,name', 'user:id,name')
                        ->orderBy('created_at', 'desc')
                        ->paginate(20);

        return response()->json(['success' => true, 'data' => $reviews]);
    }

    public function approve($id)
    {
        Review::findOrFail($id)->update(['active' => true]);
        return response()->json(['success' => true, 'message' => 'تم تفعيل التقييم']);
    }

    public function reject($id)
    {
        Review::findOrFail($id)->update(['active' => false]);
        return response()->json(['success' => true, 'message' => 'تم إخفاء التقييم']);
    }

    // Top rated products for dashboard
    public function topRated(Request $request)
    {
        $limit = $request->get('limit', 10);

        $top = Review::where('active', true)
            ->selectRaw('product_id, AVG(rating) as avg_rating, COUNT(*) as review_count')
            ->groupBy('product_id')
            ->having('review_count', '>=', 1)
            ->orderByDesc('avg_rating')
            ->orderByDesc('review_count')
            ->limit($limit)
            ->with('product:id,name,price,primary_image')
            ->get();

        return response()->json(['success' => true, 'data' => $top]);
    }
}
