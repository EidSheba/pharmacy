<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم') — PharmaCare Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Tajawal', sans-serif; }
        .glass { background:rgba(255,255,255,0.06); backdrop-filter:blur(12px); border:1px solid rgba(255,255,255,0.12); }
        .nav-link { color:#94a3b8; transition:all .2s; }
        .nav-link:hover { background:rgba(59,130,246,0.2); color:#60a5fa; }
        .nav-link.active { background:rgba(59,130,246,0.2); color:#60a5fa; }
        input[type=text],input[type=number],input[type=email],input[type=url],input[type=tel],
        input[type=date],input[type=datetime-local],textarea,select {
            background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.15);
            color:#e2e8f0; border-radius:10px; padding:8px 12px; width:100%;
            outline:none; transition:border .2s; font-family:'Tajawal',sans-serif;
        }
        input:focus,textarea:focus,select:focus { border-color:#3b82f6; }
        select option { background:#1e293b; color:#e2e8f0; }
        .badge-green  { background:rgba(16,185,129,0.15);  color:#10b981; }
        .badge-red    { background:rgba(239,68,68,0.15);   color:#ef4444; }
        .badge-amber  { background:rgba(245,158,11,0.15);  color:#f59e0b; }
        .badge-blue   { background:rgba(59,130,246,0.15);  color:#60a5fa; }
        @keyframes pulse-dot { 0%,100%{opacity:1} 50%{opacity:.4} }
        .live-dot { animation:pulse-dot 2s infinite; }
    </style>
    @stack('styles')
</head>
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 text-slate-200 min-h-screen">

{{-- ── Custom Alert ───────────────────────────────── --}}
<div id="app-alert" class="fixed inset-0 z-[500] hidden items-center justify-center p-4"
     onclick="if(event.target===this)_closeAlert()">
    <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm"></div>
    <div class="relative bg-slate-900 border border-white/10 rounded-3xl shadow-2xl w-full max-w-xs p-7 text-center">
        <div id="app-alert-icon" class="text-4xl mb-3"></div>
        <p id="app-alert-msg" class="text-slate-300 font-medium text-sm leading-relaxed mb-6"></p>
        <button onclick="_closeAlert()"
                class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 rounded-2xl transition-all text-sm">
            حسناً
        </button>
    </div>
</div>

{{-- ── Custom Confirm ──────────────────────────────── --}}
<div id="app-confirm" class="fixed inset-0 z-[500] hidden items-center justify-center p-4"
     onclick="if(event.target===this)_closeConfirm(false)">
    <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm"></div>
    <div class="relative bg-slate-900 border border-white/10 rounded-3xl shadow-2xl w-full max-w-xs p-7 text-center">
        <div id="app-confirm-icon" class="text-4xl mb-3">❓</div>
        <p id="app-confirm-msg" class="text-slate-300 font-medium text-sm leading-relaxed mb-6"></p>
        <div class="flex gap-3">
            <button onclick="_closeConfirm(false)"
                    class="flex-1 py-2.5 rounded-2xl border border-white/15 text-slate-300 hover:bg-white/5 font-bold text-sm transition-all">
                إلغاء
            </button>
            <button id="app-confirm-ok"
                    class="flex-1 py-2.5 rounded-2xl bg-red-600 hover:bg-red-500 text-white font-bold text-sm transition-all">
                تأكيد
            </button>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="toast" class="fixed top-5 left-5 z-[999] hidden">
    <div id="toast-inner" class="flex items-center gap-3 px-5 py-3 rounded-2xl shadow-2xl text-sm font-bold text-white"></div>
</div>

{{-- NAVBAR --}}
<nav class="glass sticky top-0 z-40 border-b border-white/10">
    <div class="max-w-screen-xl mx-auto px-5 py-3.5 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <a href="/admin" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center font-black text-white text-xl">✚</div>
                <div>
                    <div class="text-white font-black text-base leading-none">PharmaCare</div>
                    <div class="text-blue-400 text-[10px] font-semibold uppercase tracking-wider">Admin Panel</div>
                </div>
            </a>
            <div class="hidden md:flex gap-1">
                <a href="/admin"           class="nav-link px-4 py-2 rounded-xl text-sm font-bold {{ request()->is('admin') ? 'active' : '' }}">📊 نظرة عامة</a>
                <a href="/admin/products"  class="nav-link px-4 py-2 rounded-xl text-sm font-bold {{ request()->is('admin/products*') ? 'active' : '' }}">📦 المنتجات</a>
                <a href="/admin/coupons"   class="nav-link px-4 py-2 rounded-xl text-sm font-bold {{ request()->is('admin/coupons*') ? 'active' : '' }}">🎟️ الكوبونات</a>
                <a href="/admin/slider"   class="nav-link px-4 py-2 rounded-xl text-sm font-bold {{ request()->is('admin/slider*') ? 'active' : '' }}">🖼️ السلايدر</a>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 text-sm">
                <div class="w-2 h-2 bg-emerald-400 rounded-full live-dot"></div>
                <span class="text-emerald-400 font-semibold text-xs">مباشر</span>
            </div>
            <a href="/" target="_blank" class="text-slate-400 hover:text-white text-sm transition-colors px-3 py-1.5 rounded-lg hover:bg-white/5">🌐 الموقع</a>
            <button onclick="adminLogout()" class="bg-red-600/80 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm font-bold transition-all">تسجيل الخروج</button>
        </div>
    </div>
</nav>

{{-- CONTENT --}}
<div class="max-w-screen-xl mx-auto px-5 py-7">
    @yield('content')
</div>

<script>
const ADMIN = {
    token: localStorage.getItem('pharma_token'),
    async req(method, path, data=null, isForm=false) {
        const opts = { method, headers: { 'Accept':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } };
        if (this.token) opts.headers['Authorization'] = 'Bearer ' + this.token;
        if (data && !isForm) { opts.headers['Content-Type']='application/json'; opts.body=JSON.stringify(data); }
        else if (data && isForm) { opts.body = data; }
        const res = await fetch('/api' + path, opts);
        return res.json();
    },
    get(p)     { return this.req('GET', p); },
    post(p,d,f){ return this.req('POST', p, d, f); },
    put(p,d)   { return this.req('PUT', p, d); },
    delete(p)  { return this.req('DELETE', p); },
};

function toast(msg, type='success') {
    const colors = {success:'bg-emerald-600',error:'bg-red-600',warning:'bg-amber-600',info:'bg-blue-600'};
    const icons  = {success:'✓',error:'✗',warning:'⚠',info:'ℹ'};
    const t = document.getElementById('toast');
    t.querySelector('div').className = `flex items-center gap-3 px-5 py-3 rounded-2xl shadow-2xl text-sm font-bold text-white ${colors[type]}`;
    t.querySelector('div').innerHTML = `<span>${icons[type]}</span><span>${msg}</span>`;
    t.classList.remove('hidden'); t.classList.add('flex');
    clearTimeout(window._t);
    window._t = setTimeout(() => { t.classList.add('hidden'); t.classList.remove('flex'); }, 3000);
}

// ── Custom Alert / Confirm ─────────────────────────────
let _confirmCallback = null;

function showAlert(msg, type = 'info') {
    const icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
    document.getElementById('app-alert-icon').textContent = icons[type] ?? icons.info;
    document.getElementById('app-alert-msg').textContent  = msg;
    const m = document.getElementById('app-alert');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function _closeAlert() {
    const m = document.getElementById('app-alert');
    m.classList.add('hidden'); m.classList.remove('flex');
}

function showConfirm(msg, onConfirm, { icon = '🗑️', confirmText = 'تأكيد', confirmClass = 'bg-red-600 hover:bg-red-500' } = {}) {
    document.getElementById('app-confirm-icon').textContent = icon;
    document.getElementById('app-confirm-msg').textContent  = msg;
    const btn = document.getElementById('app-confirm-ok');
    btn.textContent = confirmText;
    btn.className   = `flex-1 py-2.5 rounded-2xl ${confirmClass} text-white font-bold text-sm transition-all`;
    _confirmCallback = onConfirm;
    const m = document.getElementById('app-confirm');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function _closeConfirm(confirmed) {
    const m = document.getElementById('app-confirm');
    m.classList.add('hidden'); m.classList.remove('flex');
    if (confirmed && _confirmCallback) _confirmCallback();
    _confirmCallback = null;
}
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('app-confirm-ok')?.addEventListener('click', () => _closeConfirm(true));
});

function adminLogout() {
    localStorage.removeItem('pharma_token');
    localStorage.removeItem('pharma_user');
    window.location.href = '/admin';
}

// Check admin auth
window.addEventListener('DOMContentLoaded', () => {
    const token = localStorage.getItem('pharma_token');
    if (!token) { window.location.href = '/admin'; }
});
</script>

@stack('scripts')
</body>
</html>
