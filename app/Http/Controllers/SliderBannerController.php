<?php

namespace App\Http\Controllers;

use App\Models\SliderBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderBannerController extends Controller
{
    public function index()
    {
        $banners = SliderBanner::where('active', true)
                               ->orderBy('sort_order')
                               ->get();

        return response()->json(['success' => true, 'data' => $banners]);
    }

    public function all()
    {
        $banners = SliderBanner::orderBy('sort_order')->get();
        return response()->json(['success' => true, 'data' => $banners]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image'       => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'title'       => 'nullable|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'badge_text'  => 'nullable|string|max:50',
            'badge_color' => 'nullable|string|max:30',
            'button_text' => 'nullable|string|max:50',
            'button_url'  => 'nullable|string|max:255',
            'sort_order'  => 'nullable|integer',
            'active'      => 'nullable|boolean',
        ]);

        $path = $request->file('image')->store('sliders', 'public');

        $banner = SliderBanner::create([
            'image_path'  => $path,
            'title'       => $request->title,
            'subtitle'    => $request->subtitle,
            'badge_text'  => $request->badge_text,
            'badge_color' => $request->badge_color ?? 'blue',
            'button_text' => $request->button_text ?? 'Shop Now',
            'button_url'  => $request->button_url ?? '/products',
            'sort_order'  => $request->sort_order ?? SliderBanner::max('sort_order') + 1,
            'active'      => $request->boolean('active', true),
        ]);

        return response()->json(['success' => true, 'message' => 'تم إضافة البانر', 'data' => $banner], 201);
    }

    public function update(Request $request, $id)
    {
        $banner = SliderBanner::findOrFail($id);

        $request->validate([
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'title'       => 'nullable|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'badge_text'  => 'nullable|string|max:50',
            'badge_color' => 'nullable|string|max:30',
            'button_text' => 'nullable|string|max:50',
            'button_url'  => 'nullable|string|max:255',
            'sort_order'  => 'nullable|integer',
            'active'      => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($banner->image_path);
            $banner->image_path = $request->file('image')->store('sliders', 'public');
        }

        $banner->update([
            'image_path'  => $banner->image_path,
            'title'       => $request->title ?? $banner->title,
            'subtitle'    => $request->subtitle ?? $banner->subtitle,
            'badge_text'  => $request->badge_text ?? $banner->badge_text,
            'badge_color' => $request->badge_color ?? $banner->badge_color,
            'button_text' => $request->button_text ?? $banner->button_text,
            'button_url'  => $request->button_url ?? $banner->button_url,
            'sort_order'  => $request->sort_order ?? $banner->sort_order,
            'active'      => $request->has('active') ? $request->boolean('active') : $banner->active,
        ]);

        return response()->json(['success' => true, 'message' => 'تم تحديث البانر', 'data' => $banner]);
    }

    public function destroy($id)
    {
        $banner = SliderBanner::findOrFail($id);
        Storage::disk('public')->delete($banner->image_path);
        $banner->delete();

        return response()->json(['success' => true, 'message' => 'تم حذف البانر']);
    }
}
