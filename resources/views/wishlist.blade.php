@extends('layouts.app')
@section('title', 'Wishlist — PharmaCare')

@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-slate-900 font-black text-3xl">My Wishlist</h1>
        <p id="wish-count" class="text-slate-400 text-sm mt-1">Loading...</p>
    </div>
    <a href="/products" class="text-sm text-slate-500 hover:text-blue-600 flex items-center gap-1.5 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Continue Shopping
    </a>
</div>

<div id="wish-guest" class="hidden text-center py-20">
    <div class="text-6xl mb-4">🔒</div>
    <h3 class="text-slate-700 font-bold text-xl mb-2">Sign in to view your wishlist</h3>
    <button onclick="openAuthModal('login')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl transition-all mt-4">Sign In</button>
</div>

<div id="wish-empty" class="hidden text-center py-20">
    <div class="text-6xl mb-4">💝</div>
    <h3 class="text-slate-700 font-bold text-xl mb-2">Your wishlist is empty</h3>
    <p class="text-slate-400 text-sm mb-6">Save products you love for later</p>
    <a href="/products" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl transition-all inline-block">Browse Products</a>
</div>

<div id="wish-content" class="hidden">
    <div class="flex justify-between items-center mb-5">
        <p class="text-slate-500 text-sm" id="wish-count-label"></p>
        <button onclick="clearWishlist()" class="text-red-500 hover:text-red-700 text-sm font-semibold flex items-center gap-1.5 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            Clear All
        </button>
    </div>
    <div id="wish-items" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4"></div>
</div>

@push('scripts')
<script>
async function loadWishlist() {
    if (!App.token) {
        document.getElementById('wish-guest').classList.remove('hidden');
        document.getElementById('wish-count').textContent = 'Sign in to view your wishlist';
        return;
    }
    try {
        const res = await App.get('/wishlist');
        // Token expired or invalid
        if (res._unauthenticated) {
            document.getElementById('wish-guest').classList.remove('hidden');
            document.getElementById('wish-count').textContent = 'Session expired — please sign in';
            return;
        }
        if (!res.success) {
            document.getElementById('wish-empty').classList.remove('hidden');
            document.getElementById('wish-count').textContent = 'Could not load wishlist';
            return;
        }
        const items = res.data || [];
        document.getElementById('wish-count').textContent = `${items.length} saved item${items.length !== 1 ? 's' : ''}`;
        if (items.length === 0) {
            document.getElementById('wish-empty').classList.remove('hidden');
        } else {
            document.getElementById('wish-content').classList.remove('hidden');
            document.getElementById('wish-count-label').textContent = `${items.length} item${items.length !== 1 ? 's' : ''} in your wishlist`;
            renderWishlist(items);
        }
    } catch(e) {
        console.error(e);
        document.getElementById('wish-empty').classList.remove('hidden');
        document.getElementById('wish-count').textContent = 'Could not load wishlist';
    }
}

function renderWishlist(items) {
    document.getElementById('wish-items').innerHTML = items.map(item => {
        const p = item.product;
        const img = p?.primary_image ? `/storage/${p.primary_image}` : 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop';
        const hasDisc = p?.discount > 0;
        const inStock = p?.stock > 0;
        return `
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all group" id="wish-item-${item.id}">
  <div class="relative overflow-hidden">
    <a href="/products/${p?.id}">
      <img src="${img}" alt="${p?.name}" class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.src='https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop'">
    </a>
    ${hasDisc ? `<span class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-black px-2 py-1 rounded-lg">${p.discount}% OFF</span>` : ''}
    <button onclick="removeWishItem(${item.id})" class="absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center text-rose-400 hover:text-rose-600 transition-all shadow-sm">
      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
    </button>
  </div>
  <div class="p-4">
    <p class="text-blue-500 text-[10px] font-bold uppercase tracking-wider mb-1">${p?.brand || ''}</p>
    <a href="/products/${p?.id}"><h3 class="text-slate-800 font-bold text-sm mb-2 hover:text-blue-600 line-clamp-2">${p?.name || ''}</h3></a>
    <div class="flex items-center justify-between mb-3">
      <span class="text-blue-600 font-black text-lg">${parseFloat(p?.price || 0).toFixed(2)} EGP</span>
      ${hasDisc && p.original_price ? `<span class="text-slate-400 text-xs line-through">${parseFloat(p.original_price).toFixed(2)}</span>` : ''}
    </div>
    <button onclick="${inStock ? `addToCartFromWish(${p?.id}, ${item.id})` : 'void(0)'}" class="w-full text-xs font-bold py-2 rounded-xl transition-all ${inStock ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'bg-slate-100 text-slate-400 cursor-not-allowed'}">
      ${inStock ? '🛒 Move to Cart' : 'Out of Stock'}
    </button>
  </div>
</div>`;
    }).join('');
}

async function removeWishItem(id) {
    try {
        const res = await App.delete('/wishlist/' + id);
        if (res.success) {
            document.getElementById('wish-item-' + id)?.remove();
            updateCounts();
            showToast('Removed from wishlist', 'info');
            const remaining = document.getElementById('wish-items').children.length;
            if (remaining === 0) {
                document.getElementById('wish-content').classList.add('hidden');
                document.getElementById('wish-empty').classList.remove('hidden');
            }
        }
    } catch(e) {}
}

async function addToCartFromWish(productId, wishId) {
    await addToCart(productId);
    await removeWishItem(wishId);
}

function clearWishlist() {
    showConfirm('Remove all items from your wishlist?', async () => {
    try {
        await App.delete('/wishlist/clear/all');
        document.getElementById('wish-content').classList.add('hidden');
        document.getElementById('wish-empty').classList.remove('hidden');
        updateCounts();
        showToast('Wishlist cleared', 'info');
    } catch(e) {}
    }); // end showConfirm
}

document.addEventListener('DOMContentLoaded', loadWishlist);
</script>
@endpush

@endsection
