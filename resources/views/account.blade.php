@extends('layouts.app')
@section('title', 'My Account — PharmaCare')
@section('content')
<div id="account-guest" class="hidden text-center py-20">
    <div class="text-6xl mb-4">👤</div>
    <h3 class="text-slate-700 font-bold text-xl mb-2">Sign in to view your account</h3>
    <button onclick="openAuthModal('login')" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl">Sign In</button>
</div>
<div id="account-content" class="hidden max-w-2xl">
    <h1 class="text-3xl font-black text-slate-900 mb-6">My Account</h1>
    <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
        <div><p class="text-slate-400 text-xs uppercase tracking-wider">Name</p><p id="acc-name" class="text-slate-800 font-semibold text-lg"></p></div>
        <div><p class="text-slate-400 text-xs uppercase tracking-wider">Email</p><p id="acc-email" class="text-slate-800 font-semibold"></p></div>
        <div><p class="text-slate-400 text-xs uppercase tracking-wider">Phone</p><p id="acc-phone" class="text-slate-800 font-semibold"></p></div>
        <div><p class="text-slate-400 text-xs uppercase tracking-wider">Role</p><p id="acc-role" class="text-slate-800 font-semibold"></p></div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!App.user) { document.getElementById('account-guest').classList.remove('hidden'); return; }
    document.getElementById('account-content').classList.remove('hidden');
    document.getElementById('acc-name').textContent = App.user.name;
    document.getElementById('acc-email').textContent = App.user.email;
    document.getElementById('acc-phone').textContent = App.user.phone || 'Not set';
    document.getElementById('acc-role').textContent = App.user.role;
});
</script>
@endpush
@endsection
