@extends('layouts.app')
@section('title', 'Shopping Cart — PharmaCare')

@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-slate-900 font-black text-3xl">Shopping Cart</h1>
        <p id="cart-header-count" class="text-slate-400 text-sm mt-1">Loading...</p>
    </div>
    <a href="/products" class="text-sm text-slate-500 hover:text-blue-600 flex items-center gap-1.5 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Continue Shopping
    </a>
</div>

{{-- Not logged in state --}}
<div id="cart-guest" class="hidden text-center py-20">
    <div class="text-6xl mb-4">🔒</div>
    <h3 class="text-slate-700 font-bold text-xl mb-2">Sign in to view your cart</h3>
    <p class="text-slate-400 text-sm mb-6">You need to be logged in to use the cart</p>
    <button onclick="openAuthModal('login')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl transition-all">Sign In</button>
</div>

{{-- Empty cart --}}
<div id="cart-empty" class="hidden text-center py-20">
    <div class="text-6xl mb-4">🛒</div>
    <h3 class="text-slate-700 font-bold text-xl mb-2">Your cart is empty</h3>
    <p class="text-slate-400 text-sm mb-6">Add some products to get started</p>
    <a href="/products" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl transition-all inline-block">Browse Products</a>
</div>

{{-- Cart content --}}
<div id="cart-content" class="hidden">

    {{-- Free shipping progress --}}
    <div id="shipping-banner" class="bg-blue-50 border border-blue-100 rounded-2xl px-5 py-4 mb-6 flex items-center gap-4">
        <span class="text-2xl">🚚</span>
        <div class="flex-1">
            <p class="text-slate-700 text-sm font-semibold mb-1.5">Loading shipping info...</p>
            <div class="bg-blue-100 rounded-full h-2">
                <div id="shipping-progress" class="bg-blue-600 h-2 rounded-full transition-all" style="width:0%"></div>
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 items-start">

        {{-- CART ITEMS --}}
        <div class="flex-1">
            <div id="cart-items" class="space-y-3"></div>
        </div>

        {{-- ORDER SUMMARY --}}
        <div class="w-full lg:w-80 flex-shrink-0 lg:sticky lg:top-[80px]">
            <div class="bg-white rounded-2xl border border-slate-100 p-6">
                <h2 class="text-slate-800 font-black text-lg mb-5">Order Summary</h2>

                <div class="space-y-3 text-sm mb-5">
                    <div class="flex justify-between text-slate-500">
                        <span>Subtotal</span>
                        <span id="summary-subtotal" class="font-semibold text-slate-700">0.00 EGP</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Shipping</span>
                        <span id="summary-shipping" class="font-semibold text-slate-700">0.00 EGP</span>
                    </div>
                    <div class="flex justify-between text-slate-500" id="discount-row" style="display:none">
                        <span>Discount</span>
                        <span id="summary-discount" class="font-semibold text-emerald-600">- 0.00 EGP</span>
                    </div>
                </div>

                {{-- Coupon --}}
                <div class="mb-5">
                    <div class="flex gap-2">
                        <input type="text" id="coupon-input" placeholder="Coupon code" class="flex-1 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                        <button onclick="applyCoupon()" class="bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold px-4 rounded-xl transition-colors">Apply</button>
                    </div>
                    <p id="coupon-msg" class="text-xs mt-1.5"></p>
                </div>

                <div class="border-t border-slate-100 pt-4 mb-5">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-700 font-bold text-base">Total</span>
                        <span id="summary-total" class="text-blue-600 font-black text-2xl">0.00 EGP</span>
                    </div>
                </div>

                <button onclick="proceedToCheckout()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-3.5 rounded-xl transition-all text-sm">
                    Proceed to Checkout →
                </button>
                <button onclick="openClearCartModal()" class="w-full mt-2 border border-red-200 text-red-500 hover:bg-red-50 font-semibold py-2.5 rounded-xl transition-all text-sm">
                    Clear Cart
                </button>

                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-center gap-4 text-slate-400 text-xs">
                    <span>🔒 Secure Checkout</span>
                    <span>✓ 100% Genuine</span>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Clear Cart Confirmation Modal --}}
<div id="clear-cart-modal"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden"
     onclick="if(event.target===this) closeClearCartModal()">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" id="clear-cart-backdrop"></div>

    {{-- Dialog --}}
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-sm p-8 transform transition-all">

        {{-- Icon --}}
        <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-5">
            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
            </svg>
        </div>

        {{-- Text --}}
        <h3 class="text-slate-900 font-black text-xl text-center mb-2">Clear Cart?</h3>
        <p class="text-slate-500 text-sm text-center leading-relaxed mb-7">
            All <span id="modal-item-count" class="font-semibold text-slate-700"></span> items will be removed from your cart. This action cannot be undone.
        </p>

        {{-- Buttons --}}
        <div class="flex gap-3">
            <button onclick="closeClearCartModal()"
                    class="flex-1 py-3 rounded-2xl border-2 border-slate-200 text-slate-700 font-bold text-sm
                           hover:bg-slate-50 transition-all">
                Cancel
            </button>
            <button onclick="confirmClearCart()"
                    class="flex-1 py-3 rounded-2xl bg-red-500 hover:bg-red-600 active:bg-red-700
                           text-white font-bold text-sm transition-all shadow-sm hover:shadow-red-200 hover:shadow-md">
                Yes, Clear All
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
let cartData = [];
let freeShippingAmount = 200;
let appliedDiscount = 0;

function showCartGuest() {
    document.getElementById('cart-guest').classList.remove('hidden');
    document.getElementById('cart-header-count').textContent = 'Sign in to view your cart';
}

async function loadCart() {
    if (!App.token) { showCartGuest(); return; }
    try {
        const [cartRes, settingsRes] = await Promise.all([
            App.get('/cart'),
            App.get('/settings/offers/get')
        ]);
        // Token expired or invalid
        if (cartRes._unauthenticated) { showCartGuest(); return; }
        if (!cartRes.success) {
            document.getElementById('cart-empty').classList.remove('hidden');
            document.getElementById('cart-header-count').textContent = 'Could not load cart';
            return;
        }
        if (settingsRes.success && settingsRes.data.free_shipping_amount) {
            freeShippingAmount = parseFloat(settingsRes.data.free_shipping_amount);
        }
        cartData = cartRes.data || [];
        if (cartData.length === 0) {
            document.getElementById('cart-empty').classList.remove('hidden');
            document.getElementById('cart-header-count').textContent = '0 items in your cart';
        } else {
            document.getElementById('cart-content').classList.remove('hidden');
            document.getElementById('cart-header-count').textContent = `${cartData.length} item${cartData.length !== 1 ? 's' : ''} in your cart`;
            renderCart();
        }
    } catch(e) {
        console.error(e);
        document.getElementById('cart-empty').classList.remove('hidden');
    }
}

function renderCart() {
    const container = document.getElementById('cart-items');
    container.innerHTML = cartData.map(item => {
        const p = item.product;
        const img = p?.primary_image ? `/storage/${p.primary_image}` : 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=200&h=200&fit=crop';
        return `
<div class="bg-white rounded-2xl border border-slate-100 p-5 flex gap-5 items-center" id="cart-item-${item.id}">
  <img src="${img}" alt="${p?.name}" class="w-20 h-20 object-cover rounded-xl flex-shrink-0" onerror="this.src='https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=200&h=200&fit=crop'">
  <div class="flex-1 min-w-0">
    <p class="text-blue-500 text-[10px] font-bold uppercase tracking-wider">${p?.brand || ''}</p>
    <h3 class="text-slate-800 font-bold text-sm">${p?.name || ''}</h3>
    <p class="text-blue-600 font-black text-lg">${parseFloat(p?.price || 0).toFixed(2)} EGP</p>
  </div>
  <div class="flex items-center gap-3 flex-shrink-0">
    <div class="flex items-center gap-2 bg-slate-50 rounded-xl p-1">
      <button onclick="updateQty(${item.id}, +document.getElementById('qty-${item.id}').textContent - 1)" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-600 font-bold text-base hover:bg-slate-100 transition-colors flex items-center justify-center">−</button>
      <span class="w-8 text-center text-sm font-bold text-slate-700" id="qty-${item.id}">${item.quantity}</span>
      <button onclick="updateQty(${item.id}, +document.getElementById('qty-${item.id}').textContent + 1)" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-600 font-bold text-base hover:bg-slate-100 transition-colors flex items-center justify-center">+</button>
    </div>
    <span class="text-slate-700 font-black text-base w-24 text-right" id="item-total-${item.id}">${(parseFloat(p?.price || 0) * item.quantity).toFixed(2)} EGP</span>
    <button onclick="removeItem(${item.id})" class="w-8 h-8 rounded-xl text-red-400 hover:bg-red-50 flex items-center justify-center transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
    </button>
  </div>
</div>`;
    }).join('');
    updateSummary();
}

function updateSummary() {
    let subtotal = cartData.reduce((sum, item) => sum + parseFloat(item.product?.price || 0) * item.quantity, 0);
    let shipping = subtotal >= freeShippingAmount ? 0 : 30;
    let total = subtotal - appliedDiscount + shipping;

    document.getElementById('summary-subtotal').textContent = subtotal.toFixed(2) + ' EGP';
    document.getElementById('summary-shipping').textContent = shipping === 0 ? 'FREE 🎉' : shipping.toFixed(2) + ' EGP';
    document.getElementById('summary-total').textContent = total.toFixed(2) + ' EGP';

    const needed = freeShippingAmount - subtotal;
    const bannerEl = document.getElementById('shipping-banner');
    if (subtotal >= freeShippingAmount) {
        bannerEl.className = 'bg-emerald-50 border border-emerald-100 rounded-2xl px-5 py-3.5 mb-6 flex items-center gap-3';
        bannerEl.innerHTML = '<span class="text-emerald-600 text-lg">✅</span><p class="text-emerald-700 text-sm font-semibold">You unlocked <strong>FREE shipping!</strong></p>';
    } else {
        bannerEl.className = 'bg-blue-50 border border-blue-100 rounded-2xl px-5 py-4 mb-6 flex items-center gap-4';
        bannerEl.innerHTML = `<span class="text-2xl">🚚</span><div class="flex-1"><p class="text-slate-700 text-sm font-semibold mb-1.5">Add <span class="text-blue-600 font-black">${needed.toFixed(2)} EGP</span> more for FREE shipping!</p><div class="bg-blue-100 rounded-full h-2"><div class="bg-blue-600 h-2 rounded-full transition-all" style="width:${Math.min(100,(subtotal/freeShippingAmount)*100)}%"></div></div></div>`;
    }
}

async function updateQty(itemId, newQty) {
    if (newQty < 1) { removeItem(itemId); return; }
    try {
        const res = await App.put('/cart/' + itemId, { quantity: newQty });
        if (res.success) {
            const item = cartData.find(i => i.id === itemId);
            if (item) {
                item.quantity = newQty;
                document.getElementById('qty-' + itemId).textContent = newQty;
                document.getElementById('item-total-' + itemId).textContent = (parseFloat(item.product?.price || 0) * newQty).toFixed(2) + ' EGP';
                updateSummary();
                updateCounts();
            }
        }
    } catch(e) {}
}

async function removeItem(itemId) {
    try {
        const res = await App.delete('/cart/' + itemId);
        if (res.success) {
            cartData = cartData.filter(i => i.id !== itemId);
            document.getElementById('cart-item-' + itemId)?.remove();
            document.getElementById('cart-header-count').textContent = `${cartData.length} items in your cart`;
            if (cartData.length === 0) {
                document.getElementById('cart-content').classList.add('hidden');
                document.getElementById('cart-empty').classList.remove('hidden');
            }
            updateSummary();
            updateCounts();
            showToast('Item removed from cart', 'info');
        }
    } catch(e) {}
}

function openClearCartModal() {
    const count = cartData.length;
    document.getElementById('modal-item-count').textContent = `${count} item${count !== 1 ? 's' : ''}`;
    const modal = document.getElementById('clear-cart-modal');
    modal.classList.remove('hidden');
    requestAnimationFrame(() => modal.querySelector('.relative').classList.add('scale-100'));
}

function closeClearCartModal() {
    document.getElementById('clear-cart-modal').classList.add('hidden');
}

async function confirmClearCart() {
    closeClearCartModal();
    try {
        await App.delete('/cart/clear/all');
        cartData = [];
        document.getElementById('cart-content').classList.add('hidden');
        document.getElementById('cart-empty').classList.remove('hidden');
        document.getElementById('cart-header-count').textContent = '0 items in your cart';
        updateCounts();
        showToast('Cart cleared', 'info');
    } catch(e) {}
}

async function applyCoupon() {
    const code = document.getElementById('coupon-input').value.trim().toUpperCase();
    const msg  = document.getElementById('coupon-msg');
    if (!code) return;

    msg.className   = 'text-xs mt-1.5 text-slate-400';
    msg.textContent = 'جارٍ التحقق...';

    try {
        const subtotal = cartData.reduce((s, i) => s + parseFloat(i.product?.price || 0) * i.quantity, 0);
        const res = await App.post('/coupons/validate', { code, subtotal });

        if (res.success) {
            appliedDiscount = parseFloat(res.discount) || 0;

            const coupon    = res.data;
            const typeLabel = coupon.type === 'percent'
                ? `${coupon.value}% خصم`
                : `${coupon.value} ج.م خصم`;

            msg.className   = 'text-xs mt-1.5 text-emerald-600 font-semibold';
            msg.textContent = `✓ تم تطبيق الكوبون! وفّرت ${appliedDiscount.toFixed(2)} ج.م (${typeLabel})`;

            document.getElementById('discount-row').style.display = 'flex';
            document.getElementById('summary-discount').textContent = `- ${appliedDiscount.toFixed(2)} EGP`;
            updateSummary();
        } else {
            appliedDiscount = 0;
            document.getElementById('discount-row').style.display = 'none';
            msg.className   = 'text-xs mt-1.5 text-red-500 font-semibold';
            msg.textContent = res.message || 'كوبون غير صحيح';
            updateSummary();
        }
    } catch(e) {
        msg.className   = 'text-xs mt-1.5 text-red-500';
        msg.textContent = 'حدث خطأ، حاول مرة أخرى';
    }
}

function proceedToCheckout() {
    if (!App.token) { openAuthModal('login'); return; }
    showToast('Checkout coming soon!', 'info');
}

document.addEventListener('DOMContentLoaded', loadCart);
</script>
@endpush

@endsection
