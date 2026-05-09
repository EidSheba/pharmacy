@extends('layouts.app')
@section('title', 'Products — PharmaCare')

@section('content')

{{-- Page Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <p class="text-blue-600 text-xs font-bold uppercase tracking-wider mb-1">Our Catalog</p>
        <h1 class="text-slate-800 font-black text-2xl sm:text-3xl">All Products</h1>
        <p id="results-count" class="text-slate-400 text-sm mt-1">Loading products...</p>
    </div>
    <div class="flex items-center gap-2">
        {{-- Mobile filter toggle --}}
        <button onclick="toggleSidebar()" class="lg:hidden flex items-center gap-1.5 border border-slate-200 text-slate-600 text-sm font-semibold px-3 py-2 rounded-xl bg-white hover:bg-slate-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M7 12h10M11 20h2"/></svg>
            Filters
        </button>
        <nav class="hidden sm:flex items-center gap-1.5 text-xs text-slate-500">
            <a href="/" class="hover:text-blue-600 transition-colors">Home</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-medium">Products</span>
        </nav>
    </div>
</div>

<div class="flex gap-6 relative">

    {{-- SIDEBAR --}}
    <aside id="products-sidebar" class="hidden lg:block w-56 flex-shrink-0">
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden lg:sticky lg:top-[80px]">
            {{-- Mobile close --}}
            <div class="lg:hidden flex items-center justify-between px-4 pt-4">
                <span class="font-bold text-slate-800 text-sm">Filters</span>
                <button onclick="toggleSidebar()" class="text-slate-400 text-xl leading-none">&times;</button>
            </div>
            <div class="border-b border-slate-100 p-4">
                <h4 class="text-slate-800 font-bold text-xs uppercase tracking-wider mb-3">Category</h4>
                <div id="cat-filters" class="space-y-1">
                    <label class="flex items-center gap-2 group cursor-pointer py-1.5 px-2 rounded-lg hover:bg-slate-50 transition-colors">
                        <input type="radio" name="cat" value="" class="accent-blue-600 w-3.5 h-3.5" checked onchange="applyFilters()">
                        <span class="text-sm text-slate-600 font-medium">All Products</span>
                    </label>
                </div>
            </div>
            <div class="border-b border-slate-100 p-4">
                <h4 class="text-slate-800 font-bold text-xs uppercase tracking-wider mb-3">Price Range</h4>
                <div class="flex gap-2 mb-2">
                    <input type="number" id="price-min" placeholder="Min" class="w-full border border-slate-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:border-blue-500">
                    <input type="number" id="price-max" placeholder="Max" class="w-full border border-slate-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:border-blue-500">
                </div>
                <button onclick="applyPriceRange()" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-1.5 rounded-lg transition-colors">Apply</button>
                <p id="price-range-error" class="hidden text-red-500 text-[10px] mt-1.5 font-medium">⚠ Min must be less than Max</p>
            </div>
            <div class="border-b border-slate-100 p-4">
                <h4 class="text-slate-800 font-bold text-xs uppercase tracking-wider mb-3">Availability</h4>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="in-stock" class="accent-blue-600 w-3.5 h-3.5" onchange="applyFilters()">
                    <span class="text-sm text-slate-600 font-medium">In Stock Only</span>
                </label>
            </div>
            <div class="p-4">
                <h4 class="text-slate-800 font-bold text-xs uppercase tracking-wider mb-3">Offers</h4>
                <label class="flex items-center gap-2 cursor-pointer group py-1.5 px-2 rounded-lg hover:bg-red-50 transition-colors">
                    <input type="checkbox" id="has-discount" class="accent-red-500 w-3.5 h-3.5" onchange="applyFilters()">
                    <span class="text-sm text-slate-600 font-medium group-hover:text-red-600 transition-colors flex items-center gap-1.5">
                        <span class="bg-red-100 text-red-500 text-[10px] font-black px-1.5 py-0.5 rounded-md">SALE</span>
                        Discounted Products
                    </span>
                </label>
            </div>
        </div>
    </aside>

    {{-- PRODUCTS AREA --}}
    <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between mb-5 flex-wrap gap-2">
            <div class="flex items-center gap-2">
                <span class="text-slate-500 text-sm">Sort by:</span>
                <select id="sort-by" onchange="applyFilters()" class="border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-blue-500 bg-white text-slate-700">
                    <option value="latest">Newest First</option>
                    <option value="price_low">Price: Low to High</option>
                    <option value="price_high">Price: High to Low</option>
                    <option value="popular">Most Popular</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="setView('grid')" id="btn-grid" class="p-2 rounded-lg bg-blue-600 text-white">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h7v7H3V3zm11 0h7v7h-7V3zM3 14h7v7H3v-7zm11 0h7v7h-7v-7z"/></svg>
                </button>
                <button onclick="setView('list')" id="btn-list" class="p-2 rounded-lg bg-white border border-slate-200 text-slate-400 hover:border-slate-300">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 5h18v2H3V5zm0 6h18v2H3v-2zm0 6h18v2H3v-2z"/></svg>
                </button>
            </div>
        </div>

        <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @for($i = 0; $i < 6; $i++)
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden animate-pulse">
                <div class="bg-slate-100 h-48"></div>
                <div class="p-4 space-y-2">
                    <div class="h-3 bg-slate-100 rounded w-1/3"></div>
                    <div class="h-4 bg-slate-100 rounded w-2/3"></div>
                    <div class="h-5 bg-slate-100 rounded w-1/2"></div>
                    <div class="h-8 bg-slate-100 rounded"></div>
                </div>
            </div>
            @endfor
        </div>

        <div id="empty-state" class="hidden text-center py-20">
            <div class="text-6xl mb-4">🔍</div>
            <h3 class="text-slate-700 font-bold text-xl mb-2">No products found</h3>
            <p class="text-slate-400 text-sm mb-4">Try changing your search or filters</p>
            <button onclick="resetFilters()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl text-sm">Clear Filters</button>
        </div>

        <div id="pagination" class="flex items-center justify-center gap-2 mt-8"></div>
    </div>
</div>

@push('scripts')
<script>
let currentPage = 1;
let currentView = 'grid';
const urlParams = new URLSearchParams(window.location.search);

// productId → cartItemId
let cartMap = {};
// productId → wishlistItemId
let wishMap = {};

async function loadCartState() {
    if (!App.token) return;
    try {
        const res = await App.get('/cart');
        if (!res.success) return;
        cartMap = {};
        (res.data || []).forEach(item => {
            const pid = item.product_id ?? item.product?.id;
            if (pid) cartMap[pid] = item.id;
        });
    } catch(e) {}
}

async function loadWishState() {
    if (!App.token) return;
    try {
        const res = await App.get('/wishlist');
        if (!res.success) return;
        wishMap = {};
        (res.data || []).forEach(item => {
            const pid = item.product_id ?? item.product?.id;
            if (pid) wishMap[pid] = item.id;
        });
    } catch(e) {}
}

function updateCartButtons() {
    Object.keys(cartMap).forEach(pid => {
        const btn = document.getElementById('cart-btn-' + pid);
        if (btn) setRemoveState(btn);
    });
}

function updateWishButtons() {
    Object.keys(wishMap).forEach(pid => {
        const btn = document.getElementById('wish-btn-' + pid);
        if (btn) setWishActive(btn);
    });
}

const WISH_BASE = 'transition-all duration-200 flex items-center justify-center rounded-xl border';
const WISH_GRID = `${WISH_BASE} w-9 h-9 flex-shrink-0`;
const WISH_LIST = `${WISH_BASE} w-9 h-9`;

function setWishActive(btn) {
    const isGrid = btn.classList.contains('flex-shrink-0');
    btn.className = `${isGrid ? WISH_GRID : WISH_LIST} border-rose-400 bg-rose-50 text-rose-500 hover:bg-rose-100`;
    btn.querySelector('svg').setAttribute('fill', 'currentColor');
}

function setWishInactive(btn) {
    const isGrid = btn.classList.contains('flex-shrink-0');
    btn.className = `${isGrid ? WISH_GRID : WISH_LIST} border-slate-200 text-slate-400 hover:border-rose-200 hover:text-rose-500 hover:bg-rose-50`;
    btn.querySelector('svg').setAttribute('fill', 'none');
}

async function toggleWish(productId) {
    if (!App.token) { openAuthModal('login'); showToast('Please sign in first', 'warning'); return; }
    const btn = document.getElementById('wish-btn-' + productId);
    if (!btn) return;

    if (wishMap[productId]) {
        const res = await App.delete('/wishlist/' + wishMap[productId]);
        if (res.success) {
            delete wishMap[productId];
            setWishInactive(btn);
            updateCounts();
            showToast('Removed from wishlist', 'info');
        }
    } else {
        const res = await App.post('/wishlist/add', { product_id: productId });
        if (res._unauthenticated) { openAuthModal('login'); return; }
        if (res.success) {
            wishMap[productId] = res.data?.id;
            setWishActive(btn);
            updateCounts();
            showToast('Added to wishlist ❤️', 'success');
        }
    }
}

const TRASH_PATH = 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16';

function setAddState(btn) {
    btn.className = 'flex-1 flex items-center justify-center gap-1.5 font-bold text-[11px] py-2 rounded-xl transition-all duration-200 bg-blue-600 hover:bg-blue-700 active:scale-[.98] text-white shadow-sm hover:shadow-blue-200 hover:shadow-md';
    btn.innerHTML = `<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg> Add to Cart`;
}
function setRemoveState(btn) {
    btn.className = 'flex-1 flex items-center justify-center gap-1.5 font-bold text-[11px] py-2 rounded-xl transition-all duration-200 bg-red-500 hover:bg-red-600 active:scale-[.98] text-white shadow-sm';
    btn.innerHTML = `<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="${TRASH_PATH}"/></svg> Remove`;
}

async function toggleCart(productId) {
    if (!App.token) { openAuthModal('login'); showToast('Please sign in first', 'warning'); return; }
    const btn = document.getElementById('cart-btn-' + productId);
    if (!btn) return;

    if (cartMap[productId]) {
        // Already in cart → remove
        const res = await App.delete('/cart/' + cartMap[productId]);
        if (res.success) {
            delete cartMap[productId];
            setAddState(btn);
            updateCounts();
            showToast('Removed from cart', 'info');
        } else {
            showToast(res.message || 'Failed to remove', 'error');
        }
    } else {
        // Not in cart → add
        const res = await App.post('/cart/add', { product_id: productId, quantity: 1 });
        if (res._unauthenticated) { openAuthModal('login'); return; }
        if (res.success) {
            cartMap[productId] = res.data?.id ?? res.data?.cart_item_id ?? true;
            setRemoveState(btn);
            updateCounts();
            showToast('Added to cart! 🛒', 'success');
        } else {
            showToast(res.message || 'Failed to add', 'error');
        }
    }
}

function getFilters() {
    return {
        search: urlParams.get('search') || '',
        category_id: document.querySelector('[name=cat]:checked')?.value || '',
        price_min: document.getElementById('price-min')?.value || '',
        price_max: document.getElementById('price-max')?.value || '',
        has_discount: document.getElementById('has-discount')?.checked ? '1' : '',
        sort: document.getElementById('sort-by')?.value || 'latest',
        page: currentPage,
        per_page: 12,
    };
}

async function loadProducts() {
    document.getElementById('empty-state').classList.add('hidden');
    const filters = getFilters();
    const query = Object.entries(filters).filter(([,v]) => v !== '').map(([k,v]) => `${k}=${encodeURIComponent(v)}`).join('&');
    try {
        const res = await App.get('/products?' + query);
        if (!res.success) return;
        const products = res.data.data || [];
        const total = res.data.total || 0;
        document.getElementById('results-count').textContent = `Showing ${products.length} of ${total} products`;
        if (products.length === 0) {
            document.getElementById('products-grid').innerHTML = '';
            document.getElementById('empty-state').classList.remove('hidden');
            document.getElementById('pagination').innerHTML = '';
            return;
        }
        renderProducts(products);
        renderPagination(res.data.last_page || 1);
        updateCartButtons();
        updateWishButtons();
    } catch(e) { console.error(e); }
}

function toggleSidebar() {
    const sb = document.getElementById('products-sidebar');
    sb.classList.toggle('hidden');
    if (!sb.classList.contains('hidden')) {
        sb.classList.add('fixed','inset-0','z-50','w-72','bg-white','overflow-y-auto','shadow-2xl','p-2','lg:relative','lg:inset-auto','lg:z-auto','lg:shadow-none');
    } else {
        sb.classList.remove('fixed','inset-0','z-50','w-72','bg-white','overflow-y-auto','shadow-2xl','p-2');
    }
}

function renderProducts(products) {
    const grid = document.getElementById('products-grid');
    const isGrid = currentView === 'grid';
    grid.className = isGrid
        ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4'
        : 'flex flex-col gap-3';

    const STAR_PATH = 'M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z';
    const CART_PATH = 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z';
    const HEART_PATH = 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z';
    const fallback = 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=400&fit=crop';

    function starSvg(filled) {
        return `<svg class="w-3.5 h-3.5 ${filled ? 'text-amber-400' : 'text-slate-200'}" fill="currentColor" viewBox="0 0 20 20"><path d="${STAR_PATH}"/></svg>`;
    }
    function icon(path, size='4') {
        return `<svg class="w-${size} h-${size}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="${path}"/></svg>`;
    }

    grid.innerHTML = products.map(p => {
        const img      = p.primary_image ? `/storage/${p.primary_image}` : fallback;
        const hasDisc  = p.discount > 0;
        const inStock  = p.stock > 0;
        const rating   = Math.round(p.avg_rating || 0);
        const stars    = Array.from({length:5}, (_,i) => starSvg(i < rating)).join('');
        const catName  = p.category ? p.category.name : (p.brand || '');
        const price    = parseFloat(p.price).toFixed(2);
        const origPrice= p.original_price ? parseFloat(p.original_price).toFixed(2) : null;

        if (isGrid) return `
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden
            hover:shadow-lg hover:shadow-slate-200/80 hover:-translate-y-1
            transition-all duration-250 group flex flex-col">

  <!-- ── Image ── -->
  <div class="relative overflow-hidden bg-white" style="height:190px">
    <a href="/products/${p.id}" class="block w-full h-full">
      <img src="${img}" alt="${p.name}"
           class="w-full h-full object-contain p-3
                  group-hover:scale-[1.04] transition-transform duration-350 ease-out"
           onerror="this.src='${fallback}'">
    </a>

    <!-- discount pill -->
    ${hasDisc ? `
    <div class="absolute top-3 left-3">
      <span class="bg-red-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full tracking-wide shadow-sm">
        −${p.discount}%
      </span>
    </div>` : ''}

    <!-- out of stock overlay -->
    ${!inStock ? `
    <div class="absolute inset-0 bg-white/70 backdrop-blur-[2px] flex items-center justify-center">
      <span class="bg-slate-800 text-white text-xs font-bold px-3 py-1.5 rounded-full">Out of Stock</span>
    </div>` : ''}
  </div>

  <!-- ── Body ── -->
  <div class="flex flex-col flex-1 px-4 pt-3 pb-5 gap-1">

    <!-- category -->
    <span class="text-[10px] font-bold uppercase tracking-widest text-blue-500 truncate">${catName}</span>

    <!-- name -->
    <a href="/products/${p.id}">
      <h3 class="text-slate-800 font-semibold text-sm leading-[1.35] line-clamp-2
                 hover:text-blue-600 transition-colors"
          style="min-height:2.7em">${p.name}</h3>
    </a>

    <!-- stars -->
    <div class="flex items-center gap-0.5 mt-0.5">
      ${stars}
      ${rating > 0 ? `<span class="text-slate-400 text-[10px] ml-1">${(p.avg_rating||0).toFixed(1)}</span>` : ''}
    </div>

    <!-- divider -->
    <div class="border-t border-slate-100 my-2"></div>

    <!-- price -->
    <div class="flex items-end justify-between gap-2 mb-3">
      <div>
        <p class="text-blue-600 font-extrabold text-lg leading-none">
          ${price} <span class="text-xs font-semibold text-slate-400">EGP</span>
        </p>
        ${hasDisc && origPrice ? `
        <p class="text-slate-400 text-xs line-through mt-0.5">${origPrice} EGP</p>` : ''}
      </div>
      ${hasDisc ? `
      <span class="text-green-600 bg-green-50 border border-green-100 text-[10px] font-bold px-2 py-0.5 rounded-lg whitespace-nowrap">
        Save ${(parseFloat(origPrice) - parseFloat(price)).toFixed(2)}
      </span>` : ''}
    </div>

    <!-- CTAs -->
    <div class="mt-auto flex flex-col gap-2">
      <!-- Add to Cart + Wishlist row -->
      <div class="flex gap-2">
        <button id="cart-btn-${p.id}"
                onclick="${inStock ? `toggleCart(${p.id})` : ''}"
                ${!inStock ? 'disabled' : ''}
                class="flex-1 flex items-center justify-center gap-1.5
                       font-bold text-[11px] py-2 rounded-xl
                       transition-all duration-200
                       ${inStock
                         ? 'bg-blue-600 hover:bg-blue-700 active:scale-[.98] text-white shadow-sm hover:shadow-blue-200 hover:shadow-md'
                         : 'bg-slate-100 text-slate-400 cursor-not-allowed'}">
          ${icon(CART_PATH, '3.5')}
          ${inStock ? 'Add to Cart' : 'Out of Stock'}
        </button>
        <button id="wish-btn-${p.id}"
                onclick="toggleWish(${p.id})"
                class="w-9 h-9 flex-shrink-0 flex items-center justify-center rounded-xl
                       border border-slate-200 hover:border-rose-200
                       text-slate-400 hover:text-rose-500 hover:bg-rose-50
                       transition-all duration-200">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="${HEART_PATH}"/></svg>
        </button>
      </div>

      <!-- Buy Now -->
      <a href="/products/${p.id}"
         class="w-full flex items-center justify-center gap-1.5
                font-bold text-[11px] py-2.5 rounded-xl
                border-2 border-slate-800 text-slate-800
                hover:bg-slate-800 hover:text-white
                transition-all duration-200">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        Buy Now
      </a>
    </div>
  </div>
</div>`;

        else return `
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm flex gap-4 p-4
            hover:shadow-md transition-all duration-200 items-center">

  <!-- image -->
  <a href="/products/${p.id}"
     class="flex-shrink-0 w-24 h-24 rounded-xl overflow-hidden bg-slate-50
            flex items-center justify-center border border-slate-100">
    <img src="${img}" alt="${p.name}"
         class="w-full h-full object-contain p-2"
         onerror="this.src='${fallback}'">
  </a>

  <!-- text -->
  <div class="flex-1 min-w-0">
    <p class="text-[10px] font-bold uppercase tracking-widest text-blue-500 mb-0.5">${catName}</p>
    <a href="/products/${p.id}">
      <h3 class="text-slate-800 font-semibold text-sm leading-snug hover:text-blue-600 line-clamp-2">${p.name}</h3>
    </a>
    <div class="flex items-center gap-0.5 mt-1.5 mb-2">${stars}</div>
    <div class="flex items-center gap-2 flex-wrap">
      <span class="text-blue-600 font-extrabold text-base">${price} <span class="text-xs font-semibold text-slate-400">EGP</span></span>
      ${hasDisc && origPrice ? `<span class="text-slate-400 text-xs line-through">${origPrice}</span>` : ''}
      ${hasDisc ? `<span class="bg-red-50 text-red-500 text-[10px] font-bold px-1.5 py-0.5 rounded-md">−${p.discount}%</span>` : ''}
    </div>
  </div>

  <!-- actions -->
  <div class="flex-shrink-0 flex flex-col gap-2">
    <button id="wish-btn-${p.id}"
            onclick="toggleWish(${p.id})"
            class="w-9 h-9 rounded-xl border border-slate-200 flex items-center justify-center
                   text-slate-400 hover:text-rose-500 hover:border-rose-200 hover:bg-rose-50
                   transition-all">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="${HEART_PATH}"/></svg>
    </button>
    <button id="cart-btn-${p.id}"
            onclick="${inStock ? `toggleCart(${p.id})` : ''}" ${!inStock ? 'disabled' : ''}
            class="w-9 h-9 rounded-xl flex items-center justify-center transition-all
                   ${inStock ? 'bg-blue-600 hover:bg-blue-700 text-white shadow-sm' : 'bg-slate-100 text-slate-300 cursor-not-allowed'}">
      ${icon(CART_PATH)}
    </button>
  </div>
</div>`;
    }).join('');
}

function renderPagination(lastPage) {
    const pg = document.getElementById('pagination');
    if (lastPage <= 1) { pg.innerHTML = ''; return; }
    let html = '';
    for (let i = 1; i <= lastPage; i++) {
        html += `<button onclick="goToPage(${i})" class="w-9 h-9 rounded-xl text-sm font-semibold transition-all ${i === currentPage ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:border-blue-300'}">${i}</button>`;
    }
    pg.innerHTML = html;
}

function goToPage(p) { currentPage = p; loadProducts(); window.scrollTo(0,0); }
function applyFilters() { currentPage = 1; loadProducts(); }

function applyPriceRange() {
    const min = parseFloat(document.getElementById('price-min').value) || 0;
    const max = parseFloat(document.getElementById('price-max').value) || 0;
    const errEl = document.getElementById('price-range-error');
    const minEl = document.getElementById('price-min');
    const maxEl = document.getElementById('price-max');
    if (min > 0 && max > 0 && min >= max) {
        errEl.classList.remove('hidden');
        minEl.classList.add('border-red-400');
        maxEl.classList.add('border-red-400');
        return;
    }
    errEl.classList.add('hidden');
    minEl.classList.remove('border-red-400');
    maxEl.classList.remove('border-red-400');
    applyFilters();
}
function resetFilters() {
    document.querySelector('[name=cat][value=""]').checked = true;
    document.getElementById('price-min').value = '';
    document.getElementById('price-max').value = '';
    document.getElementById('in-stock').checked = false;
    document.getElementById('has-discount').checked = false;
    document.getElementById('sort-by').value = 'latest';
    applyFilters();
}
function setView(v) {
    currentView = v;
    document.getElementById('btn-grid').className = `p-2 rounded-lg transition-all ${v==='grid'?'bg-blue-600 text-white':'bg-white border border-slate-200 text-slate-400 hover:border-slate-300'}`;
    document.getElementById('btn-list').className = `p-2 rounded-lg transition-all ${v==='list'?'bg-blue-600 text-white':'bg-white border border-slate-200 text-slate-400 hover:border-slate-300'}`;
    loadProducts();
}

async function loadCategoryFilters() {
    try {
        const res = await App.get('/categories');
        if (!res.success) return;
        const container = document.getElementById('cat-filters');
        res.data.forEach(cat => {
            const lbl = document.createElement('label');
            lbl.className = 'flex items-center gap-2 group cursor-pointer py-1.5 px-2 rounded-lg hover:bg-slate-50 transition-colors';
            lbl.innerHTML = `<input type="radio" name="cat" value="${cat.id}" class="accent-blue-600 w-3.5 h-3.5" onchange="applyFilters()"><span class="text-sm text-slate-600 font-medium">${cat.name}</span>`;
            container.appendChild(lbl);
        });
        const catId = urlParams.get('category_id');
        if (catId) {
            const radio = document.querySelector(`[name=cat][value="${catId}"]`);
            if (radio) radio.checked = true;
        }
    } catch(e) {}
}

document.addEventListener('DOMContentLoaded', async () => {
    const q = urlParams.get('search');
    if (q && document.getElementById('search-input')) document.getElementById('search-input').value = q;
    await Promise.all([loadCartState(), loadWishState()]);
    loadCategoryFilters();
    loadProducts();
});
</script>
@endpush

@endsection
