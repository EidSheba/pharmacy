@extends('layouts.app')
@section('title', 'PharmaCare — Your Trusted Online Pharmacy')
@section('main_padding', 'pb-5 sm:pb-7')

@section('content')

{{-- ══════════════════════════════════════════════════
     FLASH SALE BANNER
══════════════════════════════════════════════════ --}}
<div class="relative overflow-hidden rounded-2xl mb-0 shimmer-bar"
     style="margin: 20px; background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 40%, #4f46e5 75%, #6d28d9 100%); ">
    {{-- decorative circles --}}
    <div class="absolute -top-8 -left-8 w-40 h-40 bg-white/5 rounded-full blur-2xl"></div>
    <div class="absolute -bottom-8 -right-8 w-56 h-56 bg-purple-400/10 rounded-full blur-3xl"></div>

    <div class="relative z-10 flex flex-col sm:flex-row items-center px-5 sm:px-8 py-5 gap-4">

        {{-- Left: Icon + Text --}}
        <div class="flex items-center gap-5 flex-1 min-w-0">
            <div class="text-4xl leading-none flex-shrink-0">🔥</div>
            <div class="min-w-0">
                <p class="text-slate-800 text-[10px] font-bold tracking-[0.2em] uppercase mb-1">Limited Time Offer</p>
                <h2 class="offer-title text-slate-900 font-black text-xl sm:text-2xl leading-tight">Grab the Deal Before It's Gone!</h2>
                <p class="offer-subtitle text-slate-700 text-xs mt-1">Exclusive discounts on top health products — <span class="offer-discount font-bold text-slate-900">up to 50% off</span></p>
            </div>
        </div>

        {{-- Center: Countdown --}}
        <div class="hidden sm:flex items-center gap-2 flex-shrink-0">
            @foreach([['cd-h','Hrs'],['cd-m','Min'],['cd-s','Sec']] as [$id,$label])
            <div class="bg-black/10 backdrop-blur-sm border border-black/10 rounded-xl px-4 py-2.5 text-center min-w-[64px]">
                <div class="text-slate-900 font-black text-2xl leading-none" id="{{ $id }}">--</div>
                <div class="text-slate-700 text-[9px] font-semibold tracking-widest uppercase mt-1">{{ $label }}</div>
            </div>
            @if(!$loop->last)<span class="text-slate-600 text-xl font-light">:</span>@endif
            @endforeach
        </div>

        {{-- Right: CTA --}}
        <a href="/products"
           class="flex-shrink-0 bg-yellow-400 hover:bg-yellow-300 text-slate-900 font-black text-sm px-7 py-3.5 rounded-xl transition-all hover:shadow-2xl hover:shadow-yellow-500/30 hover:-translate-y-0.5">
            Shop Now →
        </a>

    </div>
</div>

{{-- ══════════════════════════════════════════════════
     SLIDERS ROW
══════════════════════════════════════════════════ --}}
<div class="flex flex-col lg:flex-row gap-4 mb-8 mt-0">

    {{-- ── BANNER SLIDER 70% ──────────────────────── --}}
    <div class="relative rounded-2xl overflow-hidden shadow-2xl shadow-slate-900/20 lg:w-[70%]" style="height:420px">
        <div id="bannerSlider" class="relative w-full h-full bg-slate-800 overflow-hidden">
            {{-- Slides injected by JS --}}
            <div id="banner-empty" class="absolute inset-0 flex flex-col items-center justify-center text-slate-500">
                <span class="text-5xl mb-3">🖼️</span>
                <p class="font-semibold">No banners added yet</p>
                <a href="/admin/slider" class="mt-3 text-blue-400 text-sm hover:underline">Add from Dashboard →</a>
            </div>
        </div>
        <div class="absolute bottom-5 left-10 flex gap-1" id="bannerDots"></div>
        <button onclick="moveBanner(-1)" id="bannerPrev"
                class="hidden absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/40 hover:bg-black/70 backdrop-blur-sm border border-white/10 rounded-xl flex items-center justify-center text-white transition-all hover:scale-110">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button onclick="moveBanner(1)" id="bannerNext"
                class="hidden absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/40 hover:bg-black/70 backdrop-blur-sm border border-white/10 rounded-xl flex items-center justify-center text-white transition-all hover:scale-110">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
        <div class="hidden absolute bottom-5 right-5 bg-black/50 backdrop-blur-sm text-white text-[11px] font-semibold px-3 py-1 rounded-full border border-white/10" id="bannerCounterWrap">
            <span id="bannerCounter">1</span> / <span id="bannerTotal">1</span>
        </div>
    </div>

    {{-- ── BEST SELLERS SLIDER 30% ─────────────────── --}}
    <div class="flex flex-col bg-white rounded-2xl shadow-xl border border-slate-100 lg:w-[30%]" style="height:420px">

        {{-- Header --}}
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-blue-600 uppercase tracking-wider mb-0.5">Trending Now</p>
                <h3 class="text-slate-800 font-bold text-sm">Best Sellers</h3>
            </div>
            <span class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center text-lg">⭐</span>
        </div>

        {{-- Product Slides — injected by JS --}}
        <div class="flex-1 overflow-hidden" id="productSlider">
            <div id="product-slide-empty" class="p-6 flex flex-col items-center justify-center h-full text-slate-400 text-sm text-center">
                <span class="text-3xl mb-2">📦</span>
                <p>No featured products yet</p>
                <a href="/admin/products" class="text-blue-500 text-xs mt-1 hover:underline">Mark products as featured →</a>
            </div>
        </div>
        <div class="py-3 flex items-center justify-center gap-1" id="productDots"></div>

    </div>
</div>

{{-- ══════════════════════════════════════════════════
     CATEGORIES
══════════════════════════════════════════════════ --}}
<section class="mb-10">
    <div class="flex items-center justify-between mb-5">
        <div>
            <p class="text-blue-600 text-xs font-bold uppercase tracking-wider mb-1">Browse by</p>
            <h3 class="text-slate-800 font-black text-xl">Shop Categories</h3>
        </div>
        <a href="/products" class="text-sm font-semibold text-slate-500 hover:text-blue-600 transition-colors flex items-center gap-1">
            View All <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
    <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
        @foreach([
            ['💊','Medicines','320+ items','bg-blue-50 group-hover:bg-blue-100','text-blue-600'],
            ['🧴','Skin & Beauty','180+ items','bg-pink-50 group-hover:bg-pink-100','text-pink-600'],
            ['🦷','Dental Care','95+ items','bg-cyan-50 group-hover:bg-cyan-100','text-cyan-600'],
            ['🌿','Vitamins','240+ items','bg-green-50 group-hover:bg-green-100','text-green-600'],
            ['🩺','Medical Equip.','130+ items','bg-slate-100 group-hover:bg-slate-200','text-slate-600'],
            ['👶','Baby & Mom','210+ items','bg-amber-50 group-hover:bg-amber-100','text-amber-600'],
        ] as [$icon,$label,$count,$bg,$tc])
        <a href="/products"
           class="group lift bg-white rounded-2xl p-3 sm:p-5 text-center border border-slate-100 hover:border-blue-100 cursor-pointer">
            <div class="w-10 h-10 sm:w-12 sm:h-12 {{ $bg }} rounded-xl flex items-center justify-center text-xl sm:text-2xl mx-auto mb-2 sm:mb-3 transition-colors">{{ $icon }}</div>
            <p class="text-slate-800 font-semibold text-xs sm:text-sm leading-tight mb-0.5">{{ $label }}</p>
            <p class="text-[10px] sm:text-[11px] {{ $tc }} font-medium hidden sm:block">{{ $count }}</p>
        </a>
        @endforeach
    </div>
</section>

{{-- ══════════════════════════════════════════════════
     TRUST BADGES
══════════════════════════════════════════════════ --}}
<section>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['🚚','Free Delivery','Free shipping on all orders over $50','bg-blue-50','text-blue-600'],
            ['✅','100% Genuine','All products licensed & quality verified','bg-emerald-50','text-emerald-600'],
            ['↩️','Easy Returns','No-hassle returns within 14 days','bg-amber-50','text-amber-600'],
            ['💬','Pharmacist 24/7','Expert advice available around the clock','bg-violet-50','text-violet-600'],
        ] as [$icon,$title,$desc,$bg,$tc])
        <div class="bg-white rounded-2xl border border-slate-100 px-5 py-4 flex items-center gap-4 hover:border-blue-100 transition-colors">
            <div class="w-11 h-11 {{ $bg }} rounded-xl flex items-center justify-center text-xl flex-shrink-0">{{ $icon }}</div>
            <div>
                <p class="text-slate-800 font-semibold text-sm mb-0.5">{{ $title }}</p>
                <p class="text-slate-400 text-[11px] leading-tight">{{ $desc }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

@endsection

@push('scripts')
<script>
// ── BANNER SLIDER ──────────────────────────────
let bIdx = 0, bSlides = [], bDotsEl = [], bTimer;
const BADGE_COLORS = { blue:'bg-blue-600', teal:'bg-teal-600', amber:'bg-amber-500', red:'bg-red-600', green:'bg-green-600', purple:'bg-purple-600' };

async function loadBanners() {
    try {
        const res = await fetch('/api/slider-banners');
        const data = await res.json();
        if (!data.success || !data.data.length) return;

        document.getElementById('banner-empty')?.remove();
        const slider  = document.getElementById('bannerSlider');
        const dotsWrap = document.getElementById('bannerDots');
        const total   = data.data.length;

        document.getElementById('bannerTotal').textContent  = total;
        document.getElementById('bannerCounterWrap').classList.remove('hidden');
        document.getElementById('bannerPrev').classList.remove('hidden');
        document.getElementById('bannerNext').classList.remove('hidden');

        data.data.forEach((b, i) => {
            const badgeCls = BADGE_COLORS[b.badge_color] || 'bg-blue-600';
            const slide = document.createElement('div');
            slide.className = `slide ${i === 0 ? 'active' : ''} absolute inset-0`;
            slide.innerHTML = `
                <img src="/storage/${b.image_path}" alt="${b.title || ''}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-slate-900/85 via-slate-900/40 to-transparent">
                    <div class="absolute inset-0 flex items-center px-5 sm:px-10">
                        <div class="max-w-sm">
                            ${b.badge_text ? `<span class="inline-flex items-center gap-1.5 ${badgeCls} text-white text-[10px] font-black px-3 py-1.5 rounded-full uppercase tracking-wider mb-4"><span class="w-1.5 h-1.5 bg-white rounded-full"></span>${b.badge_text}</span>` : ''}
                            ${b.title ? `<h3 class="text-white font-black text-xl sm:text-3xl lg:text-4xl leading-[1.1] mb-2 sm:mb-3">${b.title}</h3>` : ''}
                            ${b.subtitle ? `<p class="text-slate-300 text-sm leading-relaxed mb-4 hidden sm:block">${b.subtitle}</p>` : ''}
                            <a href="${b.button_url || '/products'}" class="inline-block bg-white text-slate-900 hover:bg-blue-50 font-bold px-6 py-3 rounded-xl text-sm transition-all hover:shadow-xl">${b.button_text || 'Shop Now'}</a>
                        </div>
                    </div>
                </div>`;
            slider.appendChild(slide);

            const dot = document.createElement('span');
            dot.className = `dot ${i === 0 ? 'active' : ''}`;
            dot.addEventListener('click', () => {
                clearInterval(bTimer);
                goToBanner(i);
                bTimer = setInterval(() => moveBanner(1), 5000);
            });
            dotsWrap.appendChild(dot);
        });

        bSlides  = slider.querySelectorAll('.slide');
        bDotsEl  = dotsWrap.querySelectorAll('.dot');
        bTimer   = setInterval(() => moveBanner(1), 5000);
    } catch(e) { console.error('Banner load error', e); }
}

function goToBanner(i) {
    bSlides[bIdx]?.classList.remove('active');
    bDotsEl[bIdx]?.classList.remove('active');
    bIdx = i;
    bSlides[bIdx]?.classList.add('active');
    bDotsEl[bIdx]?.classList.add('active');
    const c = document.getElementById('bannerCounter');
    if (c) c.textContent = bIdx + 1;
}
function moveBanner(dir) {
    if (!bSlides.length) return;
    goToBanner((bIdx + dir + bSlides.length) % bSlides.length);
}

// ── PRODUCT SLIDER ─────────────────────────────
let pIdx = 0, pSlides = [], pDotsEl = [];

async function loadFeaturedProducts() {
    try {
        const res = await fetch('/api/products/featured');
        const data = await res.json();
        if (!data.success || !data.data.length) return;

        document.getElementById('product-slide-empty')?.remove();
        const slider   = document.getElementById('productSlider');
        const dotsWrap = document.getElementById('productDots');

        data.data.forEach((p, i) => {
            const img      = p.primary_image ? `/storage/${p.primary_image}` : 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=220&fit=crop';
            const catName  = p.category?.name || '';
            const price    = parseFloat(p.price).toFixed(2);
            const origPrice = p.original_price ? parseFloat(p.original_price).toFixed(2) : null;
            const rating   = Math.round(p.avg_rating || 0);
            const stars    = '★'.repeat(rating) + '☆'.repeat(5 - rating);

            const slide = document.createElement('div');
            slide.className = `slide ${i === 0 ? 'active' : ''} p-4`;
            slide.innerHTML = `
                <div class="relative rounded-xl overflow-hidden mb-3">
                    <img src="${img}" alt="${p.name}" class="w-full h-36 sm:h-44 object-cover"
                         onerror="this.src='https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=220&fit=crop'">
                    ${p.discount > 0 ? `<span class="absolute top-2.5 left-2.5 bg-red-500 text-white text-[9px] font-black px-2 py-1 rounded-md">-${p.discount}%</span>` : ''}
                    <span class="absolute top-2.5 ${p.discount > 0 ? 'left-14' : 'left-2.5'} bg-blue-600 text-white text-[9px] font-black px-2 py-1 rounded-md">Featured</span>
                </div>
                <p class="text-blue-600 text-[10px] font-semibold uppercase tracking-wider mb-1">${catName}</p>
                <a href="/products/${p.id}" class="text-slate-800 font-bold text-sm leading-tight mb-2 hover:text-blue-600 transition-colors block line-clamp-2">${p.name}</a>
                <div class="flex items-center gap-1 mb-3 text-amber-400 text-xs">${stars} <span class="text-slate-400 text-[11px] ml-1">${rating > 0 ? rating.toFixed(1) : ''}</span></div>
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-slate-800 font-black text-base">${price} EGP</span>
                        ${origPrice ? `<span class="text-slate-400 text-xs line-through ml-1">${origPrice}</span>` : ''}
                    </div>
                    <div class="flex gap-1.5">
                        <button onclick="addToWishlist(${p.id})" class="w-8 h-8 rounded-xl border border-slate-200 hover:border-rose-300 flex items-center justify-center text-slate-300 hover:text-rose-500 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <button onclick="addToCart(${p.id})" class="w-8 h-8 rounded-xl bg-blue-600 hover:bg-blue-700 flex items-center justify-center text-white transition-all hover:shadow-lg hover:shadow-blue-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </button>
                    </div>
                </div>`;
            slider.appendChild(slide);

            const dot = document.createElement('span');
            dot.className = `dot-blue dot ${i === 0 ? 'active' : ''}`;
            dot.addEventListener('click', () => goToProduct(i));
            dotsWrap.appendChild(dot);
        });

        pSlides  = slider.querySelectorAll('.slide');
        pDotsEl  = dotsWrap.querySelectorAll('.dot');
        setInterval(() => {
            if (!pSlides.length) return;
            goToProduct((pIdx + 1) % pSlides.length);
        }, 4000);
    } catch(e) { console.error('Featured products error', e); }
}

function goToProduct(i) {
    pSlides[pIdx]?.classList.remove('active');
    pDotsEl[pIdx]?.classList.remove('active');
    pIdx = i;
    pSlides[pIdx]?.classList.add('active');
    pDotsEl[pIdx]?.classList.add('active');
}

// ── COUNTDOWN FROM BACKEND ────────────────────
let countdownEnd = null;
let countdownTimer = null;

async function loadOfferSettings() {
    try {
        const res = await App.get('/settings/offers/get');
        if (res.success) {
            const s = res.data;
            if (s.offer_title) {
                const titleEl = document.querySelector('.offer-title');
                if (titleEl) titleEl.textContent = s.offer_title;
            }
            if (s.offer_subtitle) {
                const subEl = document.querySelector('.offer-subtitle');
                if (subEl) subEl.textContent = s.offer_subtitle;
            }
            if (s.offer_discount) {
                const discEl = document.querySelector('.offer-discount');
                if (discEl) discEl.textContent = 'up to ' + s.offer_discount + '% off';
            }
            if (s.offer_end_date) {
                countdownEnd = new Date(s.offer_end_date);
            } else {
                countdownEnd = new Date(); countdownEnd.setHours(23, 59, 59, 0);
            }
            startCountdown();
        }
    } catch(e) {
        countdownEnd = new Date(); countdownEnd.setHours(23, 59, 59, 0);
        startCountdown();
    }
}

function startCountdown() {
    if (countdownTimer) clearInterval(countdownTimer);
    function tick() {
        let diff = countdownEnd - Date.now();
        if (diff < 0) diff = 0;
        const h = Math.floor(diff / 3600000);
        const m = Math.floor(diff % 3600000 / 60000);
        const s = Math.floor(diff % 60000 / 1000);
        const cdH = document.getElementById('cd-h');
        const cdM = document.getElementById('cd-m');
        const cdS = document.getElementById('cd-s');
        if (cdH) cdH.textContent = String(h).padStart(2,'0');
        if (cdM) cdM.textContent = String(m).padStart(2,'0');
        if (cdS) cdS.textContent = String(s).padStart(2,'0');
    }
    tick();
    countdownTimer = setInterval(tick, 1000);
}

document.addEventListener('DOMContentLoaded', () => {
    loadOfferSettings();
    loadBanners();
    loadFeaturedProducts();
});
</script>
@endpush
