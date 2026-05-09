@extends('layouts.app')
@section('title', 'My Orders — PharmaCare')
@section('content')
<h1 class="text-3xl font-black text-slate-900 mb-6">My Orders</h1>
<div id="orders-guest" class="hidden text-center py-20">
    <div class="text-6xl mb-4">📦</div>
    <h3 class="text-slate-700 font-bold text-xl mb-2">Sign in to view your orders</h3>
    <button onclick="openAuthModal('login')" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl">Sign In</button>
</div>
<div id="orders-empty" class="hidden text-center py-20">
    <div class="text-6xl mb-4">📭</div>
    <h3 class="text-slate-700 font-bold text-xl mb-2">No orders yet</h3>
    <a href="/products" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl inline-block">Start Shopping</a>
</div>
<div id="orders-list" class="space-y-4"></div>
@push('scripts')
<script>
const statusColors = {pending:'bg-amber-100 text-amber-700', confirmed:'bg-blue-100 text-blue-700', processing:'bg-purple-100 text-purple-700', shipped:'bg-cyan-100 text-cyan-700', delivered:'bg-emerald-100 text-emerald-700', cancelled:'bg-red-100 text-red-700'};
const statusNames = {pending:'Pending', confirmed:'Confirmed', processing:'Processing', shipped:'Shipped', delivered:'Delivered', cancelled:'Cancelled'};
async function loadOrders() {
    if (!App.token) { document.getElementById('orders-guest').classList.remove('hidden'); return; }
    const res = await App.get('/orders');
    if (!res.success || !res.data.length) { document.getElementById('orders-empty').classList.remove('hidden'); return; }
    document.getElementById('orders-list').innerHTML = res.data.map(o => `
<div class="bg-white rounded-2xl border border-slate-100 p-5">
  <div class="flex items-center justify-between mb-4">
    <div><p class="text-blue-600 font-bold">${o.order_number || '#' + o.id}</p><p class="text-slate-400 text-xs">${new Date(o.created_at).toLocaleDateString('en-US', {year:'numeric',month:'short',day:'numeric'})}</p></div>
    <span class="${statusColors[o.status] || 'bg-slate-100 text-slate-600'} text-xs font-bold px-3 py-1.5 rounded-xl">${statusNames[o.status] || o.status}</span>
  </div>
  <p class="text-slate-700 font-bold text-lg">${parseFloat(o.total).toFixed(2)} EGP</p>
</div>`).join('');
}
document.addEventListener('DOMContentLoaded', loadOrders);
</script>
@endpush
@endsection
