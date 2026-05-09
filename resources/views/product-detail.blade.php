@extends('layouts.app')

@php
use App\Models\Product;
use App\Models\Review;
$product = Product::with('category', 'images', 'reviews.user')->findOrFail($id);
$reviewCount = $product->reviews->count();
$avgRating   = $product->avg_rating;
$related     = Product::with('images', 'category')
    ->where('active', true)
    ->where('id', '!=', $product->id)
    ->where('category_id', $product->category_id)
    ->limit(4)
    ->get();

// Rating distribution
$ratingDist = [];
for ($s = 5; $s >= 1; $s--) {
    $cnt = $product->reviews->where('rating', $s)->count();
    $ratingDist[$s] = [
        'count' => $cnt,
        'pct'   => $reviewCount > 0 ? round($cnt / $reviewCount * 100) : 0,
    ];
}
@endphp

@section('title', $product->name . ' — PharmaCare')

@section('content')

{{-- Breadcrumb --}}
<nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
    <a href="/" class="hover:text-blue-600 transition-colors">Home</a>
    <span>›</span>
    <a href="/products" class="hover:text-blue-600 transition-colors">Products</a>
    <span>›</span>
    <span class="text-blue-600 font-medium">{{ $product->name }}</span>
</nav>

{{-- Main Product Section --}}
<div class="flex flex-col lg:flex-row gap-8 mb-12">

    {{-- ── IMAGE GALLERY ─────────────────────────── --}}
    <div class="w-full lg:w-[480px] flex-shrink-0">

        {{-- Main Image --}}
        @php
            $primaryImg = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
            $mainImgSrc = $primaryImg ? '/storage/' . $primaryImg->path : 'https://images.unsplash.com/photo-1550572017-edd951b55104?w=700&h=700&fit=crop&q=80';
        @endphp
        <div class="relative bg-slate-50 rounded-2xl overflow-hidden mb-3 border border-slate-100 h-[300px] sm:h-[400px] lg:h-[460px]">
            <img id="mainImg" src="{{ $mainImgSrc }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-contain transition-all duration-300"/>

            {{-- Discount badge --}}
            @if($product->discount > 0)
            <div class="absolute top-4 left-4">
                <span class="bg-red-500 text-white text-xs font-black px-3 py-1.5 rounded-xl">{{ $product->discount }}%</span>
            </div>
            @endif

            {{-- Zoom hint --}}
            <div class="absolute bottom-4 right-4 bg-black/40 text-white text-[10px] px-2.5 py-1 rounded-lg backdrop-blur-sm flex items-center gap-1.5">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                Click to zoom
            </div>
        </div>

        {{-- Thumbnails --}}
        <div class="flex gap-3">
            @forelse($product->images as $i => $img)
            <button onclick="switchImg('/storage/{{ $img->path }}', this)"
                    class="thumb flex-1 h-24 rounded-xl overflow-hidden border-2 transition-all {{ $img->is_primary ? 'border-blue-500' : 'border-slate-200 hover:border-blue-300' }}">
                <img src="/storage/{{ $img->path }}" alt="thumb" class="w-full h-full object-cover">
            </button>
            @empty
            <div class="flex-1 h-24 rounded-xl bg-slate-100 flex items-center justify-center text-slate-300 text-xs">No images</div>
            @endforelse
        </div>

    </div>

    {{-- ── PRODUCT INFO ──────────────────────────── --}}
    <div class="flex-1 min-w-0">

        {{-- Category + Stock --}}
        <div class="flex items-center justify-between mb-3">
            <span class="text-blue-600 text-xs font-bold uppercase tracking-wider bg-blue-50 px-3 py-1 rounded-full">
                {{ $product->category ? $product->category->name : 'N/A' }}
            </span>
            <span class="flex items-center gap-1.5 text-emerald-600 text-xs font-semibold">
                <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }} · {{ $product->stock }} units left
            </span>
        </div>

        {{-- Name & Brand --}}
        <h1 class="text-slate-900 font-black text-3xl leading-tight mb-1">{{ $product->name }}</h1>
        <p class="text-slate-400 text-sm mb-4">
            by <span class="text-blue-600 font-semibold hover:underline cursor-pointer">{{ $product->brand }}</span>
            &nbsp;·&nbsp; SKU: <span class="font-mono">{{ $product->sku }}</span>
        </p>

        {{-- Rating --}}
        <div class="flex items-center gap-3 mb-5 pb-5 border-b border-slate-100">
            <div class="flex items-center gap-1.5">
                @for($s=1; $s<=5; $s++)
                <svg class="w-5 h-5 {{ $s <= round($avgRating) ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                @endfor
            </div>
            <span class="text-slate-800 font-bold text-sm">{{ number_format($avgRating, 1) }}</span>
            <a href="#reviews" class="text-slate-400 text-sm hover:text-blue-600 transition-colors">{{ $reviewCount }} reviews</a>
            <span class="text-slate-200">|</span>
            <span class="text-emerald-600 text-sm font-medium">✓ Verified Product</span>
        </div>

        {{-- Price --}}
        <div class="flex items-end gap-3 mb-5">
            <span class="text-slate-900 font-black text-4xl">${{ number_format($product->price, 2) }}</span>
            @if($product->original_price && $product->original_price > $product->price)
            <span class="text-slate-400 text-lg line-through mb-1">${{ number_format($product->original_price, 2) }}</span>
            @endif
            @if($product->discount > 0)
            <span class="bg-red-50 text-red-600 text-sm font-black px-2.5 py-1 rounded-lg mb-1">Save {{ $product->discount }}%</span>
            @endif
        </div>

        {{-- Short Description --}}
        <p class="text-slate-500 text-sm leading-relaxed mb-6">{{ $product->description }}</p>

        {{-- Quantity --}}
        <div class="flex items-center gap-4 mb-6">
            <span class="text-slate-700 text-sm font-semibold">Quantity</span>
            <div class="flex items-center border-2 border-slate-200 rounded-xl overflow-hidden">
                <button id="qty-minus" onclick="changeQty(-1)"
                        class="w-10 h-10 flex items-center justify-center text-slate-500 hover:bg-slate-50 active:bg-slate-100 transition-colors font-bold text-lg select-none">−</button>
                <span id="qty-display" class="w-12 h-10 flex items-center justify-center text-slate-800 font-bold text-sm bg-white border-x-2 border-slate-200 select-none">1</span>
                <button id="qty-plus" onclick="changeQty(1)"
                        class="w-10 h-10 flex items-center justify-center text-slate-500 hover:bg-slate-50 active:bg-slate-100 transition-colors font-bold text-lg select-none">+</button>
            </div>
            <span class="text-slate-400 text-xs">Max {{ $product->stock }} units</span>
        </div>

        {{-- CTA Buttons --}}
        <div class="flex gap-3 mb-6">
            <button id="addCartBtn" onclick="handleAddToCart()"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold py-3.5 rounded-xl transition-all hover:shadow-xl hover:shadow-blue-200 flex items-center justify-center gap-2.5 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                Add to Cart
            </button>
            <button id="buyNowBtn" onclick="handleBuyNow()"
                    class="flex-1 bg-slate-900 hover:bg-slate-800 active:bg-slate-700 text-white font-bold py-3.5 rounded-xl transition-all hover:shadow-xl flex items-center justify-center gap-2.5 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Buy Now
            </button>
            <button id="wishBtn" onclick="handleWishlist()"
                    class="w-14 h-14 border-2 border-slate-200 hover:border-rose-400 rounded-xl flex items-center justify-center text-slate-400 hover:text-rose-500 transition-all flex-shrink-0"
                    title="Add to Wishlist">
                <svg id="wishIcon" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </button>
        </div>

        {{-- Trust Badges --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6">
            @foreach([
                ['🚚','Free Delivery','Orders over $50'],
                ['↩️','Easy Returns','14-day returns'],
                ['🔒','Secure Payment','SSL encrypted'],
            ] as [$icon,$t,$s])
            <div class="bg-slate-50 rounded-xl px-3 py-3 text-center border border-slate-100">
                <div class="text-xl mb-1">{{ $icon }}</div>
                <p class="text-slate-700 text-xs font-bold">{{ $t }}</p>
                <p class="text-slate-400 text-[10px]">{{ $s }}</p>
            </div>
            @endforeach
        </div>

        {{-- Meta --}}
        <div class="text-xs text-slate-400 space-y-1.5 pt-5 border-t border-slate-100">
            <p><span class="font-semibold text-slate-600">Category:</span>
                <a href="/products?category={{ $product->category_id }}" class="inline-block bg-slate-100 hover:bg-blue-50 hover:text-blue-600 text-slate-600 px-2.5 py-0.5 rounded-full ml-1 transition-colors">{{ $product->category ? $product->category->name : 'N/A' }}</a>
            </p>
            <p><span class="font-semibold text-slate-600">Brand:</span> {{ $product->brand }}</p>
            <p><span class="font-semibold text-slate-600">SKU:</span> <span class="font-mono">{{ $product->sku }}</span></p>
        </div>

    </div>
</div>

{{-- ══ TABS ══════════════════════════════════════════ --}}
<div class="mb-14">
    {{-- Tab Headers --}}
    <div class="flex border-b border-slate-200 mb-6 gap-0">
        @foreach(['description'=>'Description','ingredients'=>'Ingredients','how_to_use'=>'How to Use','reviews'=>'Reviews ('.$reviewCount.')'] as $tabId => $tabLabel)
        <button onclick="switchTab('tab-{{ $tabId }}', this)"
                class="tab-btn px-6 py-3.5 text-sm font-semibold border-b-2 transition-all {{ $loop->first ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-400 hover:text-slate-700' }}">
            {{ $tabLabel }}
        </button>
        @endforeach
    </div>

    {{-- Description --}}
    <div id="tab-description" class="tab-content">
        <div class="max-w-3xl">
            <p class="text-slate-600 leading-relaxed text-sm">{{ $product->description }}</p>
        </div>
    </div>

    {{-- Ingredients --}}
    <div id="tab-ingredients" class="tab-content hidden">
        <div class="max-w-3xl bg-slate-50 rounded-2xl p-6 border border-slate-100">
            <h4 class="font-bold text-slate-800 mb-3 text-sm">Active & Inactive Ingredients</h4>
            <p class="text-slate-600 text-sm leading-relaxed">{{ $product->ingredients }}</p>
            <div class="mt-4 bg-amber-50 border border-amber-100 rounded-xl p-4">
                <p class="text-amber-700 text-xs font-medium">⚠️ Always read the label. If you are pregnant, nursing, taking medication, or have a medical condition, consult your doctor before use.</p>
            </div>
        </div>
    </div>

    {{-- How to Use --}}
    <div id="tab-how_to_use" class="tab-content hidden">
        <div class="max-w-3xl">
            <div class="flex items-start gap-4 bg-blue-50 border border-blue-100 rounded-2xl p-6">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white text-lg flex-shrink-0">💊</div>
                <div>
                    <h4 class="font-bold text-slate-800 mb-2 text-sm">Dosage Instructions</h4>
                    <p class="text-slate-600 text-sm leading-relaxed">{{ $product->how_to_use }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Reviews --}}
    <div id="tab-reviews" class="tab-content hidden" id="reviews">
        <div class="flex flex-col sm:flex-row gap-8">
            {{-- Rating Summary --}}
            <div class="w-full sm:w-52 flex-shrink-0">
                <div class="text-center mb-5">
                    <div class="text-6xl font-black text-slate-900">{{ number_format($avgRating, 1) }}</div>
                    <div class="flex justify-center gap-1 my-2">
                        @for($s=1;$s<=5;$s++)
                        <svg class="w-5 h-5 {{ $s <= round($avgRating) ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-slate-400 text-sm">{{ $reviewCount }} reviews</p>
                </div>
                <div class="space-y-2">
                    @foreach($ratingDist as $stars => $data)
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500 w-3">{{ $stars }}</span>
                        <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <div class="flex-1 bg-slate-100 rounded-full h-2">
                            <div class="bg-amber-400 h-2 rounded-full" style="width:{{ $data['pct'] }}%"></div>
                        </div>
                        <span class="text-xs text-slate-400 w-8">{{ $data['count'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Reviews List + Write Review --}}
            <div class="flex-1 space-y-5">

                {{-- Write Review Form --}}
                <div id="review-form-wrap" class="bg-gradient-to-br from-blue-50 to-slate-50 border border-blue-100 rounded-2xl p-6">
                    <h4 class="text-slate-800 font-bold text-base mb-4">✍️ اكتب تقييمك</h4>

                    {{-- Not logged in state --}}
                    <div id="review-guest" class="text-center py-4 hidden">
                        <p class="text-slate-500 text-sm mb-3">سجّل الدخول لتتمكن من تقييم المنتج</p>
                        <button onclick="openAuthModal('login')"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2 rounded-xl text-sm transition-all">
                            تسجيل الدخول
                        </button>
                    </div>

                    {{-- Form --}}
                    <div id="review-form-inner">
                        {{-- Star Picker --}}
                        <div class="mb-4">
                            <label class="text-slate-600 text-sm font-semibold mb-2 block">التقييم <span class="text-red-500">*</span></label>
                            <div class="flex gap-1.5" id="star-picker">
                                @for($s = 1; $s <= 5; $s++)
                                <button type="button" onclick="setRating({{ $s }})" data-star="{{ $s }}"
                                        class="star-btn text-3xl transition-transform hover:scale-110 text-slate-300 leading-none"
                                        aria-label="{{ $s }} stars">★</button>
                                @endfor
                            </div>
                            <p id="star-label" class="text-slate-400 text-xs mt-1">اختر عدد النجوم</p>
                            <input type="hidden" id="review-rating" value="0">
                        </div>

                        {{-- Title --}}
                        <div class="mb-3">
                            <label class="text-slate-600 text-sm font-semibold mb-1 block">عنوان التقييم</label>
                            <input type="text" id="review-title" placeholder="مثال: منتج رائع!"
                                   class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 bg-white">
                        </div>

                        {{-- Body --}}
                        <div class="mb-4">
                            <label class="text-slate-600 text-sm font-semibold mb-1 block">تفاصيل تقييمك <span class="text-red-500">*</span></label>
                            <textarea id="review-body" rows="3" placeholder="شاركنا رأيك في المنتج..."
                                      class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 bg-white resize-none"></textarea>
                        </div>

                        <div class="flex items-center gap-3">
                            <button onclick="submitReview()"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                إرسال التقييم
                            </button>
                            <p id="review-status" class="text-sm font-semibold hidden"></p>
                        </div>
                    </div>
                </div>

                @forelse($product->reviews as $review)
                <div class="bg-white border border-slate-100 rounded-2xl p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                {{ substr($review->user ? $review->user->name : 'U', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-slate-800 font-semibold text-sm">{{ $review->user ? $review->user->name : 'Anonymous' }}</p>
                                <p class="text-slate-400 text-xs">{{ $review->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <div class="flex gap-0.5">
                            @for($s=1;$s<=$review->rating;$s++)
                            <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                    </div>
                    @if($review->title)
                    <p class="text-slate-800 font-semibold text-sm mb-1">{{ $review->title }}</p>
                    @endif
                    <p class="text-slate-600 text-sm leading-relaxed mb-3">{{ $review->body }}</p>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 text-xs">Helpful?</span>
                        <button class="text-xs text-slate-500 hover:text-blue-600 border border-slate-200 hover:border-blue-300 px-2.5 py-1 rounded-lg transition-all">👍 {{ $review->helpful_count }}</button>
                    </div>
                </div>
                @empty
                <div class="text-center py-12 text-slate-400">
                    <p class="text-lg font-medium mb-1">No reviews yet</p>
                    <p class="text-sm">Be the first to review this product</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ══ RELATED PRODUCTS ══════════════════════════════ --}}
<section>
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-slate-800 font-black text-xl">You Might Also Like</h3>
        <a href="/products" class="text-sm text-slate-400 hover:text-blue-600 transition-colors">View All →</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($related as $rp)
        <a href="/products/{{ $rp->id }}" class="group bg-white rounded-2xl overflow-hidden border border-slate-100 hover:border-blue-100 hover:shadow-lg transition-all">
            <div class="relative h-44 overflow-hidden bg-slate-50">
                <img src="{{ $rp->images->first() ? '/storage/' . $rp->images->first()->path : 'https://images.unsplash.com/photo-1550572017-edd951b55104?w=400&h=400&fit=crop' }}"
                     alt="{{ $rp->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @if($rp->discount > 0)
                <span class="absolute top-3 left-3 bg-red-500 text-white text-[9px] font-black px-2 py-1 rounded-lg">-{{ $rp->discount }}%</span>
                @endif
            </div>
            <div class="p-4">
                <p class="text-blue-600 text-[10px] font-bold uppercase tracking-wider mb-1">{{ $rp->category ? $rp->category->name : '' }}</p>
                <h4 class="text-slate-800 font-semibold text-sm mb-2">{{ $rp->name }}</h4>
                <div class="flex items-center justify-between">
                    <span class="text-slate-900 font-black">${{ number_format($rp->price, 2) }}</span>
                    @if($rp->original_price)
                    <span class="text-slate-400 text-xs line-through">${{ number_format($rp->original_price, 2) }}</span>
                    @endif
                </div>
            </div>
        </a>
        @empty
        <p class="col-span-4 text-center text-slate-400 py-6">No related products found</p>
        @endforelse
    </div>
</section>

@endsection

@push('scripts')
<script>
function switchImg(src, el) {
    document.getElementById('mainImg').src = src;
    document.querySelectorAll('.thumb').forEach(t => t.classList.replace('border-blue-500','border-slate-200'));
    el.classList.replace('border-slate-200','border-blue-500');
}
function switchTab(id, el) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.add('hidden'));
    document.getElementById(id).classList.remove('hidden');
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('border-blue-600','text-blue-600');
        b.classList.add('border-transparent','text-slate-400');
    });
    el.classList.add('border-blue-600','text-blue-600');
    el.classList.remove('border-transparent','text-slate-400');
}
const PRODUCT_ID = {{ $product->id }};

// ── Star Rating Picker ────────────────────────────────
const STAR_LABELS = ['','ضعيف','مقبول','جيد','جيد جداً','ممتاز'];
let selectedRating = 0;

function setRating(n) {
    selectedRating = n;
    document.getElementById('review-rating').value = n;
    document.getElementById('star-label').textContent = STAR_LABELS[n];
    document.querySelectorAll('.star-btn').forEach((btn, i) => {
        btn.classList.toggle('text-amber-400', i < n);
        btn.classList.toggle('text-slate-300', i >= n);
    });
}

document.querySelectorAll('.star-btn').forEach(btn => {
    btn.addEventListener('mouseenter', () => {
        const n = +btn.dataset.star;
        document.querySelectorAll('.star-btn').forEach((b, i) => {
            b.classList.toggle('text-amber-300', i < n);
            b.classList.toggle('text-slate-300', i >= n && i >= selectedRating);
        });
    });
    btn.addEventListener('mouseleave', () => setRating(selectedRating));
});

// ── Check auth for review form ────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    if (!App.token) {
        document.getElementById('review-form-inner').classList.add('hidden');
        document.getElementById('review-guest').classList.remove('hidden');
    }
});

// ── Submit Review ─────────────────────────────────────
async function submitReview() {
    const rating = parseInt(document.getElementById('review-rating').value);
    const title  = document.getElementById('review-title').value.trim();
    const body   = document.getElementById('review-body').value.trim();
    const status = document.getElementById('review-status');

    if (!App.token) { openAuthModal('login'); return; }
    if (rating < 1) { showAlert('من فضلك اختر عدد النجوم', 'warning'); return; }
    if (!body)      { showAlert('من فضلك اكتب تفاصيل تقييمك', 'warning'); return; }

    status.className   = 'text-sm font-semibold text-slate-400';
    status.textContent = 'جاري الإرسال...';
    status.classList.remove('hidden');

    try {
        const res = await App.post('/reviews', {
            product_id: PRODUCT_ID,
            rating,
            title: title || null,
            body,
        });

        if (res.success) {
            status.className   = 'text-sm font-semibold text-emerald-600';
            status.textContent = '✓ ' + res.message;
            document.getElementById('review-rating').value = '0';
            document.getElementById('review-title').value  = '';
            document.getElementById('review-body').value   = '';
            setRating(0);
            // Inject new review into list
            addReviewToDOM(res.data);
        } else {
            status.className   = 'text-sm font-semibold text-red-500';
            status.textContent = '✗ ' + (res.message || 'حدث خطأ');
        }
    } catch(e) {
        status.className   = 'text-sm font-semibold text-red-500';
        status.textContent = '✗ حدث خطأ في الاتصال';
    }
}

function addReviewToDOM(review) {
    const STAR_SVG = `<svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
    const stars = Array.from({length: review.rating}, () => STAR_SVG).join('');
    const name  = review.user?.name || 'أنت';
    const date  = new Date().toLocaleDateString('en-GB',{day:'numeric',month:'short',year:'numeric'});
    const initial = name[0].toUpperCase();

    const el = document.createElement('div');
    el.className = 'bg-white border border-slate-100 rounded-2xl p-6 hover:shadow-md transition-shadow';
    el.innerHTML = `
        <div class="flex items-start justify-between mb-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-sm">${initial}</div>
                <div>
                    <p class="text-slate-800 font-semibold text-sm">${name}</p>
                    <p class="text-slate-400 text-xs">${date}</p>
                </div>
            </div>
            <div class="flex gap-0.5">${stars}</div>
        </div>
        ${review.title ? `<p class="text-slate-800 font-semibold text-sm mb-1">${review.title}</p>` : ''}
        <p class="text-slate-600 text-sm leading-relaxed">${review.body}</p>
        <div class="mt-2 inline-block bg-emerald-50 text-emerald-600 text-xs font-bold px-2.5 py-0.5 rounded-full">✓ تقييم جديد</div>
    `;

    // Insert before the "no reviews" empty state or at top of list
    const emptyEl = document.querySelector('#tab-reviews .forelse-empty');
    const listWrap = document.querySelector('#tab-reviews .flex-1.space-y-5');
    if (listWrap) {
        const formWrap = document.getElementById('review-form-wrap');
        formWrap.insertAdjacentElement('afterend', el);
    }
}

function changeQty(d) {
    const el  = document.getElementById('qty-display');
    const max = {{ $product->stock }};
    const cur = parseInt(el.textContent) || 1;
    el.textContent = Math.min(max, Math.max(1, cur + d));
}

async function handleAddToCart() {
    const qty = parseInt(document.getElementById('qty-display').textContent) || 1;
    await addToCart(PRODUCT_ID, qty);
}

async function handleBuyNow() {
    const qty = parseInt(document.getElementById('qty-display').textContent) || 1;
    await addToCart(PRODUCT_ID, qty);
    window.location.href = '/cart';
}

async function handleWishlist() {
    await addToWishlist(PRODUCT_ID);
}
function toggleWish(btn) {
    const svg = btn.querySelector('svg');
    const on = svg.getAttribute('fill') === 'currentColor' && btn.classList.contains('text-rose-500');
    if (on) {
        svg.setAttribute('fill','none'); btn.classList.remove('text-rose-500','border-rose-400'); btn.classList.add('text-slate-400','border-slate-200');
    } else {
        svg.setAttribute('fill','currentColor'); btn.classList.add('text-rose-500','border-rose-400'); btn.classList.remove('text-slate-400','border-slate-200');
    }
}
</script>
@endpush
