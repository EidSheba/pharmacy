<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم — PharmaCare Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        body { font-family: 'Tajawal', sans-serif; }
        .glass { background:rgba(255,255,255,0.06); backdrop-filter:blur(12px); border:1px solid rgba(255,255,255,0.12); }
        .tab-content { display:none; }
        .tab-content.active { display:block; }
        .nav-btn { color:#94a3b8; transition:all .2s; }
        .nav-btn.active, .nav-btn:hover { background:rgba(59,130,246,0.2); color:#60a5fa; }
        .stat-card { transition:all .3s; }
        .stat-card:hover { transform:translateY(-2px); }
        .modal-bg { background:rgba(0,0,0,0.7); backdrop-filter:blur(8px); }
        input[type=text],input[type=number],input[type=email],input[type=url],input[type=tel],input[type=date],input[type=datetime-local],textarea,select {
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.15);
            color:#e2e8f0;
            border-radius:10px;
            padding:8px 12px;
            width:100%;
            outline:none;
            transition:border .2s;
            font-family:'Tajawal',sans-serif;
        }
        input:focus,textarea:focus,select:focus { border-color:#3b82f6; }
        select option { background:#1e293b; color:#e2e8f0; }
        .badge-green { background:rgba(16,185,129,0.15); color:#10b981; }
        .badge-yellow { background:rgba(245,158,11,0.15); color:#f59e0b; }
        .badge-blue { background:rgba(59,130,246,0.15); color:#60a5fa; }
        .badge-red { background:rgba(239,68,68,0.15); color:#ef4444; }
        .badge-purple { background:rgba(139,92,246,0.15); color:#a78bfa; }
        .scroll-custom::-webkit-scrollbar { width:4px; }
        .scroll-custom::-webkit-scrollbar-track { background:transparent; }
        .scroll-custom::-webkit-scrollbar-thumb { background:#334155; border-radius:4px; }
        @keyframes pulse-dot { 0%,100%{opacity:1} 50%{opacity:.4} }
        .live-dot { animation:pulse-dot 2s infinite; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 text-slate-200 min-h-screen">

{{-- Toast --}}
<div id="toast" class="fixed top-5 left-5 z-[999] hidden">
    <div id="toast-inner" class="flex items-center gap-3 px-5 py-3 rounded-2xl shadow-2xl text-sm font-bold text-white">
        <span id="toast-icon"></span><span id="toast-msg"></span>
    </div>
</div>

{{-- Modal Overlay --}}
<div id="modal-overlay" class="fixed inset-0 z-50 modal-bg hidden items-center justify-center overflow-y-auto py-8">
    <div id="modal-box" class="relative bg-slate-900 border border-white/10 rounded-3xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto scroll-custom"></div>
</div>

{{-- NAVBAR --}}
<nav class="glass sticky top-0 z-40 border-b border-white/10">
    <div class="max-w-screen-xl mx-auto px-5 py-3.5 flex items-center justify-between">
        <div class="flex items-center gap-8">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center font-black text-white text-xl">✚</div>
                <div>
                    <div class="text-white font-black text-base leading-none">PharmaCare</div>
                    <div class="text-blue-400 text-[10px] font-semibold uppercase tracking-wider">Admin Panel</div>
                </div>
            </div>
            <div class="hidden md:flex gap-1">
                <button onclick="switchTab('overview')" data-tab="overview" class="nav-btn active px-4 py-2 rounded-xl text-sm font-bold">📊 نظرة عامة</button>
                <a href="/admin/products" class="nav-btn px-4 py-2 rounded-xl text-sm font-bold inline-block">📦 المنتجات</a>
                <button onclick="switchTab('orders')" data-tab="orders" class="nav-btn px-4 py-2 rounded-xl text-sm font-bold">🛒 الطلبات</button>
                <button onclick="switchTab('analytics')" data-tab="analytics" class="nav-btn px-4 py-2 rounded-xl text-sm font-bold">📈 التحليلات</button>
                <button onclick="switchTab('inventory')" data-tab="inventory" class="nav-btn px-4 py-2 rounded-xl text-sm font-bold">🗃️ المخزون</button>
                <button onclick="switchTab('settings')" data-tab="settings" class="nav-btn px-4 py-2 rounded-xl text-sm font-bold">⚙️ الإعدادات</button>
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

<div class="max-w-screen-xl mx-auto px-5 py-7">

    {{-- ════════════════ OVERVIEW TAB ════════════════ --}}
    <div id="tab-overview" class="tab-content active">
        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="glass rounded-2xl p-5 stat-card">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-11 h-11 bg-blue-500/20 rounded-xl flex items-center justify-center text-2xl">📦</div>
                    <span id="orders-badge" class="text-xs font-bold px-2 py-1 rounded-lg badge-green">—</span>
                </div>
                <p class="text-slate-400 text-xs mb-1">إجمالي الطلبات</p>
                <h3 class="text-3xl font-black text-white" id="stat-orders">—</h3>
                <p class="text-slate-500 text-xs mt-1">اليوم: <span id="stat-today-orders" class="text-slate-300">—</span></p>
            </div>
            <div class="glass rounded-2xl p-5 stat-card">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-11 h-11 bg-emerald-500/20 rounded-xl flex items-center justify-center text-2xl">💰</div>
                    <span class="text-xs font-bold px-2 py-1 rounded-lg badge-green">ج.م</span>
                </div>
                <p class="text-slate-400 text-xs mb-1">إجمالي الإيرادات</p>
                <h3 class="text-3xl font-black text-white" id="stat-revenue">—</h3>
                <p class="text-slate-500 text-xs mt-1">اليوم: <span id="stat-today-revenue" class="text-slate-300">—</span></p>
            </div>
            <div class="glass rounded-2xl p-5 stat-card">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-11 h-11 bg-purple-500/20 rounded-xl flex items-center justify-center text-2xl">📊</div>
                    <span class="text-xs font-bold px-2 py-1 rounded-lg badge-blue">منتج</span>
                </div>
                <p class="text-slate-400 text-xs mb-1">المنتجات النشطة</p>
                <h3 class="text-3xl font-black text-white" id="stat-products">—</h3>
                <p class="text-slate-500 text-xs mt-1">نفد: <span id="stat-out-stock" class="text-red-400">—</span></p>
            </div>
            <div class="glass rounded-2xl p-5 stat-card">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-11 h-11 bg-pink-500/20 rounded-xl flex items-center justify-center text-2xl">👥</div>
                    <span class="text-xs font-bold px-2 py-1 rounded-lg badge-purple">عميل</span>
                </div>
                <p class="text-slate-400 text-xs mb-1">إجمالي العملاء</p>
                <h3 class="text-3xl font-black text-white" id="stat-customers">—</h3>
                <p class="text-slate-500 text-xs mt-1">مخزون منخفض: <span id="stat-low-stock" class="text-amber-400">—</span></p>
            </div>
        </div>

        {{-- Charts Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
            <div class="glass rounded-2xl p-5 lg:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-white font-bold">📈 المبيعات (آخر 30 يوم)</h3>
                    <select id="sales-period" onchange="loadSalesChart()" class="text-xs py-1 px-2 w-auto">
                        <option value="7">7 أيام</option>
                        <option value="30" selected>30 يوم</option>
                        <option value="90">90 يوم</option>
                    </select>
                </div>
                <div style="height:220px"><canvas id="salesChart"></canvas></div>
            </div>
            <div class="glass rounded-2xl p-5">
                <h3 class="text-white font-bold mb-4">📋 حالة الطلبات</h3>
                <div style="height:200px"><canvas id="statusChart"></canvas></div>
                <div id="status-legend" class="mt-3 space-y-1.5"></div>
            </div>
        </div>

        {{-- Top Products & Customers --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
            <div class="glass rounded-2xl p-5">
                <h3 class="text-white font-bold mb-4">⭐ أفضل المنتجات مبيعاً</h3>
                <div id="top-products" class="space-y-3 scroll-custom overflow-y-auto max-h-72"></div>
            </div>
            <div class="glass rounded-2xl p-5">
                <h3 class="text-white font-bold mb-4">🏆 أفضل العملاء</h3>
                <div id="top-customers" class="space-y-3 scroll-custom overflow-y-auto max-h-72"></div>
            </div>
        </div>

        {{-- Top Rated Products --}}
        <div class="glass rounded-2xl p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-white font-bold">🌟 المنتجات الأعلى تقييماً</h3>
                <span class="text-slate-500 text-xs">حسب تقييمات العملاء</span>
            </div>
            <div id="top-rated-products" class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-slate-400 text-xs uppercase">
                            <th class="text-right pb-3 px-3">#</th>
                            <th class="text-right pb-3 px-3">المنتج</th>
                            <th class="text-right pb-3 px-3">التقييم</th>
                            <th class="text-right pb-3 px-3">عدد التقييمات</th>
                        </tr>
                    </thead>
                    <tbody id="top-rated-tbody" class="divide-y divide-white/5"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ════════════════ PRODUCTS TAB ════════════════ --}}
    <div id="tab-products" class="tab-content">
        <div class="glass rounded-2xl p-5">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xl font-black text-white">إدارة المنتجات</h2>
                <div class="flex items-center gap-3">
                    <input type="text" id="product-search" placeholder="ابحث عن منتج..." class="py-2 px-3 text-sm w-56" oninput="searchProducts()">
                    <button onclick="openProductModal()" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2 rounded-xl font-bold text-sm transition-all">➕ منتج جديد</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-slate-400 text-xs uppercase tracking-wider">
                            <th class="text-right pb-3 px-3">المنتج</th>
                            <th class="text-right pb-3 px-3">الفئة</th>
                            <th class="text-right pb-3 px-3">السعر</th>
                            <th class="text-right pb-3 px-3">المخزون</th>
                            <th class="text-right pb-3 px-3">الحالة</th>
                            <th class="text-right pb-3 px-3">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="products-table" class="divide-y divide-white/5"></tbody>
                </table>
            </div>
            <div id="products-pagination" class="flex gap-2 mt-4 justify-center"></div>
        </div>
    </div>

    {{-- ════════════════ ORDERS TAB ════════════════ --}}
    <div id="tab-orders" class="tab-content">
        <div class="glass rounded-2xl p-5">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xl font-black text-white">إدارة الطلبات</h2>
                <div class="flex items-center gap-3">
                    <select id="order-status-filter" onchange="loadOrders()" class="text-sm py-2 px-3 w-40">
                        <option value="all">كل الطلبات</option>
                        <option value="pending">قيد الانتظار</option>
                        <option value="confirmed">مؤكد</option>
                        <option value="processing">قيد المعالجة</option>
                        <option value="shipped">تم الشحن</option>
                        <option value="delivered">تم التسليم</option>
                        <option value="cancelled">ملغي</option>
                    </select>
                    <input type="text" id="order-search" placeholder="بحث بالرقم أو العميل..." class="text-sm py-2 px-3 w-52" oninput="loadOrders()">
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-slate-400 text-xs uppercase">
                            <th class="text-right pb-3 px-3">رقم الطلب</th>
                            <th class="text-right pb-3 px-3">العميل</th>
                            <th class="text-right pb-3 px-3">الإجمالي</th>
                            <th class="text-right pb-3 px-3">الحالة</th>
                            <th class="text-right pb-3 px-3">التاريخ</th>
                            <th class="text-right pb-3 px-3">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="orders-table" class="divide-y divide-white/5"></tbody>
                </table>
            </div>
            <div id="orders-pagination" class="flex gap-2 mt-4 justify-center"></div>
        </div>
    </div>

    {{-- ════════════════ ANALYTICS TAB ════════════════ --}}
    <div id="tab-analytics" class="tab-content">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="glass rounded-2xl p-5">
                <p class="text-slate-400 text-xs mb-2">إيرادات هذا الشهر</p>
                <h3 class="text-2xl font-black text-white" id="month-revenue">—</h3>
                <p class="text-emerald-400 text-xs mt-1">طلبات: <span id="month-orders">—</span></p>
            </div>
            <div class="glass rounded-2xl p-5">
                <p class="text-slate-400 text-xs mb-2">متوسط قيمة الطلب</p>
                <h3 class="text-2xl font-black text-white" id="avg-order">—</h3>
                <p class="text-blue-400 text-xs mt-1">هذا الشهر</p>
            </div>
            <div class="glass rounded-2xl p-5">
                <p class="text-slate-400 text-xs mb-2">إجمالي الخصومات</p>
                <h3 class="text-2xl font-black text-white" id="total-discount">—</h3>
                <p class="text-amber-400 text-xs mt-1">هذا الشهر</p>
            </div>
            <div class="glass rounded-2xl p-5">
                <p class="text-slate-400 text-xs mb-2">صافي الإيرادات</p>
                <h3 class="text-2xl font-black text-white" id="net-revenue">—</h3>
                <p class="text-purple-400 text-xs mt-1">بعد الخصومات</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            <div class="glass rounded-2xl p-5">
                <h3 class="text-white font-bold mb-4">📦 مبيعات حسب الفئة</h3>
                <div style="height:250px"><canvas id="categoryChart"></canvas></div>
            </div>
            <div class="glass rounded-2xl p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-white font-bold">📊 تقرير شامل</h3>
                    <select id="report-period" onchange="loadReport()" class="text-xs py-1 px-2 w-auto">
                        <option value="day">اليوم</option>
                        <option value="week">الأسبوع</option>
                        <option value="month" selected>الشهر</option>
                        <option value="year">السنة</option>
                    </select>
                </div>
                <div id="report-content" class="space-y-3"></div>
            </div>
        </div>
    </div>

    {{-- ════════════════ INVENTORY TAB ════════════════ --}}
    <div id="tab-inventory" class="tab-content">
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="glass rounded-2xl p-5">
                <p class="text-slate-400 text-xs mb-2">إجمالي قيمة المخزون</p>
                <h3 class="text-2xl font-black text-white" id="inv-total-value">—</h3>
                <p class="text-blue-400 text-xs mt-1">ج.م</p>
            </div>
            <div class="glass rounded-2xl p-5">
                <p class="text-slate-400 text-xs mb-2">إجمالي الوحدات</p>
                <h3 class="text-2xl font-black text-white" id="inv-total-items">—</h3>
                <p class="text-emerald-400 text-xs mt-1">قطعة</p>
            </div>
            <div class="glass rounded-2xl p-5">
                <p class="text-slate-400 text-xs mb-2">منتجات بمخزون منخفض</p>
                <h3 class="text-2xl font-black text-amber-400" id="inv-low-count">—</h3>
                <p class="text-amber-400 text-xs mt-1">أقل من 10 وحدات</p>
            </div>
        </div>
        <div class="glass rounded-2xl p-5">
            <h3 class="text-white font-bold mb-4">🗃️ جرد المخزون التفصيلي</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-slate-400 text-xs uppercase">
                            <th class="text-right pb-3 px-3">المنتج</th>
                            <th class="text-right pb-3 px-3">السعر</th>
                            <th class="text-right pb-3 px-3">المخزون</th>
                            <th class="text-right pb-3 px-3">القيمة الإجمالية</th>
                            <th class="text-right pb-3 px-3">الحالة</th>
                        </tr>
                    </thead>
                    <tbody id="inventory-table" class="divide-y divide-white/5"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ════════════════ SETTINGS TAB ════════════════ --}}
    <div id="tab-settings" class="tab-content">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Contact Settings --}}
            <div class="glass rounded-2xl p-6">
                <h3 class="text-white font-black text-lg mb-5">📞 بيانات التواصل</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">رقم الهاتف الأول</label>
                        <input type="tel" id="s-phone1" placeholder="+20-100-000-0000">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">رقم الهاتف الثاني</label>
                        <input type="tel" id="s-phone2" placeholder="+20-111-000-0000">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">البريد الإلكتروني</label>
                        <input type="email" id="s-email" placeholder="info@pharmacare.com">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">العنوان</label>
                        <textarea id="s-address" rows="2" placeholder="123 شارع الصحة، القاهرة"></textarea>
                    </div>
                    <button onclick="saveContactSettings()" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 rounded-xl transition-all text-sm">💾 حفظ بيانات التواصل</button>
                </div>
            </div>

            {{-- Social Media --}}
            <div class="glass rounded-2xl p-6">
                <h3 class="text-white font-black text-lg mb-5">🔗 وسائل التواصل الاجتماعي</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">🔵 Facebook</label>
                        <input type="url" id="s-facebook" placeholder="https://facebook.com/pharmacare">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">🟣 Instagram</label>
                        <input type="url" id="s-instagram" placeholder="https://instagram.com/pharmacare">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">🐦 Twitter/X</label>
                        <input type="url" id="s-twitter" placeholder="https://twitter.com/pharmacare">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">🟢 WhatsApp</label>
                        <input type="tel" id="s-whatsapp" placeholder="+201001234567">
                    </div>
                    <button onclick="saveSocialSettings()" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2.5 rounded-xl transition-all text-sm">💾 حفظ روابط التواصل</button>
                </div>
            </div>

            {{-- Offer Settings --}}
            <div class="glass rounded-2xl p-6 lg:col-span-2">
                <h3 class="text-white font-black text-lg mb-5">🔥 إعدادات العروض والتايمر</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">عنوان العرض</label>
                        <input type="text" id="s-offer-title" placeholder="عرض الصيف الكبير!">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">وصف العرض</label>
                        <input type="text" id="s-offer-subtitle" placeholder="خصومات حصرية...">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">نسبة الخصم (%)</label>
                        <input type="number" id="s-offer-discount" placeholder="50" min="0" max="100">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">تاريخ انتهاء العرض</label>
                        <input type="datetime-local" id="s-offer-end-date">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">حد الشحن المجاني (ج.م)</label>
                        <input type="number" id="s-free-shipping" placeholder="200" min="0">
                    </div>
                    <div>
                        <label class="text-slate-400 text-xs font-bold mb-1 block">تفعيل العرض</label>
                        <select id="s-offer-active">
                            <option value="1">✅ مفعّل</option>
                            <option value="0">❌ معطّل</option>
                        </select>
                    </div>
                </div>
                <button onclick="saveOfferSettings()" class="mt-4 bg-amber-600 hover:bg-amber-500 text-white font-bold py-2.5 px-8 rounded-xl transition-all text-sm">🔥 حفظ إعدادات العروض</button>

                {{-- Live Preview --}}
                <div class="mt-5 border-t border-white/10 pt-5">
                    <p class="text-slate-400 text-xs font-bold mb-3">معاينة مباشرة للبانر:</p>
                    <div class="rounded-xl overflow-hidden" style="background:linear-gradient(135deg,#1e3a8a,#1d4ed8,#4f46e5)">
                        <div class="flex items-center justify-between px-6 py-4 gap-4">
                            <div class="flex items-center gap-3">
                                <span class="text-3xl">🔥</span>
                                <div>
                                    <p class="text-yellow-300 text-[10px] font-bold uppercase tracking-wider">Limited Time Offer</p>
                                    <h3 id="preview-title" class="text-white font-black text-lg leading-tight">عرض الصيف الكبير!</h3>
                                    <p id="preview-subtitle" class="text-blue-200 text-xs">خصومات حصرية على المنتجات الصحية</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="bg-black/25 rounded-xl px-3 py-2 text-center">
                                    <div id="prev-h" class="text-white font-black text-xl">00</div>
                                    <div class="text-blue-300 text-[9px]">Hrs</div>
                                </div>
                                <span class="text-white/40">:</span>
                                <div class="bg-black/25 rounded-xl px-3 py-2 text-center">
                                    <div id="prev-m" class="text-white font-black text-xl">00</div>
                                    <div class="text-blue-300 text-[9px]">Min</div>
                                </div>
                                <span class="text-white/40">:</span>
                                <div class="bg-black/25 rounded-xl px-3 py-2 text-center">
                                    <div id="prev-s" class="text-white font-black text-xl">00</div>
                                    <div class="text-blue-300 text-[9px]">Sec</div>
                                </div>
                            </div>
                            <span id="preview-discount" class="bg-yellow-400 text-slate-900 font-black text-sm px-4 py-2 rounded-xl">50% OFF</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>{{-- end max-w --}}

{{-- Product Modal --}}
<script>
const ADMIN = {
    token: localStorage.getItem('pharma_token'),
    async req(method, path, data=null, isForm=false) {
        const opts = { method, headers: { 'Accept':'application/json' } };
        if (this.token) opts.headers['Authorization'] = 'Bearer ' + this.token;
        if (data && !isForm) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(data); }
        else if (data && isForm) { opts.body = data; }
        const res = await fetch('/api' + path, opts);
        return res.json();
    },
    get(p) { return this.req('GET', p); },
    post(p,d,f) { return this.req('POST', p, d, f); },
    put(p,d) { return this.req('PUT', p, d); },
    delete(p) { return this.req('DELETE', p); },
};

// ── Toast ──────────────────────────────────────────
function toast(msg, type='success') {
    const t = document.getElementById('toast');
    const inner = document.getElementById('toast-inner');
    const colors = {success:'bg-emerald-600',error:'bg-red-600',warning:'bg-amber-600',info:'bg-blue-600'};
    const icons = {success:'✓',error:'✗',warning:'⚠',info:'ℹ'};
    inner.className = `flex items-center gap-3 px-5 py-3 rounded-2xl shadow-2xl text-sm font-bold text-white ${colors[type]}`;
    document.getElementById('toast-icon').textContent = icons[type];
    document.getElementById('toast-msg').textContent = msg;
    t.classList.remove('hidden'); t.classList.add('flex');
    clearTimeout(window._adminToast);
    window._adminToast = setTimeout(() => { t.classList.add('hidden'); t.classList.remove('flex'); }, 3000);
}

// ── Tabs ───────────────────────────────────────────
function switchTab(tab) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('[data-tab]').forEach(el => el.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    document.querySelector(`[data-tab="${tab}"]`)?.classList.add('active');
    const loaders = {
        overview: loadOverview,
        products: () => { loadProducts(); loadCategories(); },
        orders: loadOrders,
        analytics: loadAnalytics,
        inventory: loadInventory,
        settings: loadSettingsForm,
    };
    if (loaders[tab]) loaders[tab]();
}

// ── Overview ───────────────────────────────────────
let salesChartInst, statusChartInst;

async function loadOverview() {
    const [sumRes, salesRes, topProdRes, statusRes, custRes, topRatedRes] = await Promise.all([
        ADMIN.get('/dashboard/summary'),
        ADMIN.get('/dashboard/sales?period=' + (document.getElementById('sales-period')?.value || 30)),
        ADMIN.get('/dashboard/top-products?limit=5'),
        ADMIN.get('/dashboard/order-status'),
        ADMIN.get('/dashboard/top-customers?limit=5'),
        fetch('/api/reviews/top-rated?limit=8').then(r => r.json()),
    ]);

    if (sumRes.success) {
        const d = sumRes.data;
        document.getElementById('stat-orders').textContent = d.total_orders.toLocaleString();
        document.getElementById('stat-revenue').textContent = parseFloat(d.total_revenue).toFixed(0) + ' ج.م';
        document.getElementById('stat-products').textContent = d.total_products.toLocaleString();
        document.getElementById('stat-customers').textContent = d.total_customers.toLocaleString();
        document.getElementById('stat-today-orders').textContent = d.today_orders;
        document.getElementById('stat-today-revenue').textContent = parseFloat(d.today_revenue).toFixed(0) + ' ج.م';
        document.getElementById('stat-out-stock').textContent = d.out_of_stock;
        document.getElementById('stat-low-stock').textContent = d.low_stock_products;
        document.getElementById('orders-badge').textContent = '+' + d.month_orders + ' هذا الشهر';
    }

    if (salesRes.success)    renderSalesChart(salesRes.data);
    if (statusRes.success)   renderStatusChart(statusRes.data);
    if (topProdRes.success)  renderTopProducts(topProdRes.data);
    if (custRes.success)     renderTopCustomers(custRes.data);
    if (topRatedRes.success) renderTopRated(topRatedRes.data);
}

function renderTopRated(data) {
    const tbody = document.getElementById('top-rated-tbody');
    if (!data.length) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center py-6 text-slate-500 text-xs">لا توجد تقييمات بعد</td></tr>';
        return;
    }
    const STAR = (n) => Array.from({length:5}, (_,i) =>
        `<svg class="w-3.5 h-3.5 ${i < n ? 'text-amber-400' : 'text-slate-700'}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`
    ).join('');
    tbody.innerHTML = data.map((r, idx) => `
        <tr class="hover:bg-white/5 transition-colors">
            <td class="py-3 px-3 text-slate-500 text-xs font-bold">${idx + 1}</td>
            <td class="py-3 px-3">
                <a href="/products/${r.product_id}" target="_blank" class="text-slate-200 hover:text-blue-400 font-semibold text-sm transition-colors">
                    ${r.product?.name ?? '—'}
                </a>
            </td>
            <td class="py-3 px-3">
                <div class="flex items-center gap-1.5">
                    <div class="flex gap-0.5">${STAR(Math.round(r.avg_rating))}</div>
                    <span class="text-white font-black text-sm">${parseFloat(r.avg_rating).toFixed(1)}</span>
                </div>
            </td>
            <td class="py-3 px-3">
                <span class="badge-blue text-xs font-bold px-2 py-0.5 rounded-lg">${r.review_count} تقييم</span>
            </td>
        </tr>
    `).join('');
}

async function loadSalesChart() {
    const period = document.getElementById('sales-period')?.value || 30;
    const res = await ADMIN.get('/dashboard/sales?period=' + period);
    if (res.success) renderSalesChart(res.data);
}

function renderSalesChart(data) {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;
    if (salesChartInst) salesChartInst.destroy();
    salesChartInst = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.map(d => d.date),
            datasets: [{
                label: 'الإيرادات',
                data: data.map(d => d.revenue),
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#3b82f6',
                pointRadius: 3,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: '#94a3b8', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { ticks: { color: '#94a3b8', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.05)' } },
            }
        }
    });
}

function renderStatusChart(data) {
    const ctx = document.getElementById('statusChart');
    if (!ctx) return;
    if (statusChartInst) statusChartInst.destroy();
    const labels = { pending:'قيد الانتظار', confirmed:'مؤكد', processing:'معالجة', shipped:'شحن', delivered:'تسليم', cancelled:'ملغي' };
    const colors = ['#f59e0b','#3b82f6','#8b5cf6','#06b6d4','#10b981','#ef4444'];
    statusChartInst = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: data.map(d => labels[d.status] || d.status),
            datasets: [{ data: data.map(d => d.count), backgroundColor: colors, borderWidth: 0, hoverOffset: 5 }]
        },
        options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ display:false } }, cutout:'65%' }
    });
    const legend = document.getElementById('status-legend');
    if (legend) {
        legend.innerHTML = data.map((d,i) => `<div class="flex items-center justify-between text-xs"><div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full" style="background:${colors[i]}"></span><span class="text-slate-400">${labels[d.status]||d.status}</span></div><span class="text-white font-bold">${d.count}</span></div>`).join('');
    }
}

function renderTopProducts(data) {
    document.getElementById('top-products').innerHTML = data.length ? data.map((item,i) => `
<div class="flex items-center gap-3">
  <span class="w-6 h-6 rounded-lg ${i<3?'bg-amber-500/20 text-amber-400':'bg-slate-700 text-slate-400'} flex items-center justify-center text-xs font-black">${i+1}</span>
  <div class="flex-1 min-w-0">
    <p class="text-white text-sm font-semibold truncate">${item.product?.name || 'غير معروف'}</p>
    <p class="text-slate-400 text-xs">${item.total_sold} وحدة مباعة</p>
  </div>
  <div class="text-right flex-shrink-0">
    <p class="text-emerald-400 font-bold text-sm">${parseFloat(item.revenue||0).toFixed(0)} ج.م</p>
  </div>
</div>`).join('') : '<p class="text-slate-500 text-sm text-center py-4">لا توجد بيانات مبيعات بعد</p>';
}

function renderTopCustomers(data) {
    document.getElementById('top-customers').innerHTML = data.length ? data.map((c,i) => `
<div class="flex items-center gap-3">
  <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-black text-sm">${(c.name||'?').charAt(0)}</div>
  <div class="flex-1 min-w-0">
    <p class="text-white text-sm font-semibold truncate">${c.name}</p>
    <p class="text-slate-400 text-xs">${c.orders_count} طلب</p>
  </div>
  <p class="text-blue-400 font-bold text-sm">${parseFloat(c.total_spent||0).toFixed(0)} ج.م</p>
</div>`).join('') : '<p class="text-slate-500 text-sm text-center py-4">لا توجد بيانات عملاء بعد</p>';
}

// ── Products ────────────────────────────────────────
let allCategories = [];
let productPage = 1;

async function loadCategories() {
    const res = await ADMIN.get('/categories');
    if (res.success) allCategories = res.data;
}

async function loadProducts() {
    const search = document.getElementById('product-search')?.value || '';
    const res = await ADMIN.get('/products?search=' + encodeURIComponent(search) + '&page=' + productPage + '&per_page=15&active_only=false');
    if (!res.success) return;
    const products = res.data?.data || res.data || [];
    document.getElementById('products-table').innerHTML = products.length ?
        products.map(p => `
<tr class="hover:bg-white/5 transition-colors">
  <td class="px-3 py-3">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 bg-slate-700 rounded-lg overflow-hidden flex-shrink-0">
        ${p.primary_image ? `<img src="/storage/${p.primary_image}" class="w-full h-full object-cover" onerror="this.parentNode.innerHTML='📦'">` : '<div class="w-full h-full flex items-center justify-center">📦</div>'}
      </div>
      <div>
        <p class="text-white font-semibold text-sm">${p.name}</p>
        <p class="text-slate-400 text-xs">${p.brand || '—'} · SKU: ${p.sku || '—'}</p>
      </div>
    </div>
  </td>
  <td class="px-3 py-3 text-slate-300 text-sm">${p.category?.name || '—'}</td>
  <td class="px-3 py-3">
    <p class="text-white font-bold">${parseFloat(p.price).toFixed(2)} ج.م</p>
    ${p.discount ? `<p class="text-red-400 text-xs">خصم ${p.discount}%</p>` : ''}
  </td>
  <td class="px-3 py-3">
    <span class="${p.stock > 10 ? 'badge-green' : p.stock > 0 ? 'badge-yellow' : 'badge-red'} px-2 py-1 rounded-lg text-xs font-bold">${p.stock} قطعة</span>
  </td>
  <td class="px-3 py-3">
    <span class="${p.active ? 'badge-green' : 'badge-red'} px-2 py-1 rounded-lg text-xs font-bold">${p.active ? '✓ نشط' : '✗ معطل'}</span>
  </td>
  <td class="px-3 py-3">
    <div class="flex items-center gap-2">
      <button onclick="openProductModal(${JSON.stringify(p).replace(/"/g,'&quot;')})" class="text-blue-400 hover:text-blue-300 text-xs font-bold px-2 py-1 rounded-lg hover:bg-blue-500/10 transition-all">تعديل</button>
      <button onclick="deleteProduct(${p.id})" class="text-red-400 hover:text-red-300 text-xs font-bold px-2 py-1 rounded-lg hover:bg-red-500/10 transition-all">حذف</button>
    </div>
  </td>
</tr>`) .join('') : '<tr><td colspan="6" class="text-center text-slate-500 py-8">لا توجد منتجات</td></tr>';
}

let searchProductTimer;
function searchProducts() {
    clearTimeout(searchProductTimer);
    searchProductTimer = setTimeout(loadProducts, 400);
}

function openProductModal(product = null) {
    const cats = allCategories.map(c => `<option value="${c.id}" ${product?.category_id == c.id ? 'selected':''}>${c.name}</option>`).join('');
    const isEdit = !!product;
    document.getElementById('modal-box').innerHTML = `
<div class="p-6">
  <div class="flex items-center justify-between mb-5">
    <h2 class="text-white font-black text-xl">${isEdit ? '✏️ تعديل المنتج' : '➕ منتج جديد'}</h2>
    <button onclick="closeModal()" class="text-slate-400 hover:text-white text-2xl leading-none">&times;</button>
  </div>
  <form id="product-form" class="space-y-4">
    <div class="grid grid-cols-2 gap-3">
      <div class="col-span-2"><label class="text-slate-400 text-xs font-bold mb-1 block">اسم المنتج *</label><input type="text" name="name" value="${product?.name||''}" required placeholder="اسم المنتج"></div>
      <div><label class="text-slate-400 text-xs font-bold mb-1 block">البراند</label><input type="text" name="brand" value="${product?.brand||''}" placeholder="اسم البراند"></div>
      <div><label class="text-slate-400 text-xs font-bold mb-1 block">الفئة *</label><select name="category_id" required><option value="">اختر الفئة</option>${cats}</select></div>
      <div><label class="text-slate-400 text-xs font-bold mb-1 block">السعر (ج.م) *</label><input type="number" name="price" value="${product?.price||''}" step="0.01" required placeholder="0.00"></div>
      <div><label class="text-slate-400 text-xs font-bold mb-1 block">السعر الأصلي (ج.م)</label><input type="number" name="original_price" value="${product?.original_price||''}" step="0.01" placeholder="0.00"></div>
      <div><label class="text-slate-400 text-xs font-bold mb-1 block">نسبة الخصم (%)</label><input type="number" name="discount" value="${product?.discount||0}" min="0" max="100" placeholder="0"></div>
      <div><label class="text-slate-400 text-xs font-bold mb-1 block">المخزون *</label><input type="number" name="stock" value="${product?.stock||''}" min="0" required placeholder="0"></div>
      <div><label class="text-slate-400 text-xs font-bold mb-1 block">SKU</label><input type="text" name="sku" value="${product?.sku||''}" placeholder="SKU123"></div>
      <div class="flex items-center gap-4 col-span-2">
        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="featured" ${product?.featured?'checked':''} class="w-4 h-4 accent-blue-500"><span class="text-slate-300 text-sm">منتج مميز ⭐</span></label>
        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="active" ${!product || product?.active?'checked':''} class="w-4 h-4 accent-emerald-500"><span class="text-slate-300 text-sm">نشط ✓</span></label>
      </div>
      <div class="col-span-2"><label class="text-slate-400 text-xs font-bold mb-1 block">الوصف</label><textarea name="description" rows="3" placeholder="وصف المنتج...">${product?.description||''}</textarea></div>
    </div>
    ${isEdit ? `
    <div class="border-t border-white/10 pt-4">
      <label class="text-slate-400 text-xs font-bold mb-2 block">📸 إضافة صورة جديدة</label>
      <input type="file" id="product-image-file" accept="image/*" class="text-slate-300 text-sm">
      <button type="button" onclick="uploadProductImage(${product.id})" class="mt-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold px-4 py-2 rounded-lg transition-all">رفع الصورة</button>
    </div>` : ''}
    <div class="flex gap-3 pt-2">
      <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-500 text-white font-black py-3 rounded-xl transition-all">${isEdit ? '💾 حفظ التعديلات' : '✅ إنشاء المنتج'}</button>
      <button type="button" onclick="closeModal()" class="px-6 border border-white/20 text-slate-400 hover:text-white font-bold py-3 rounded-xl transition-all">إلغاء</button>
    </div>
  </form>
</div>`;
    document.getElementById('product-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const data = {};
        fd.forEach((v,k) => data[k] = v);
        data.featured = fd.get('featured') ? 1 : 0;
        data.active = fd.get('active') ? 1 : 0;
        try {
            const res = isEdit ? await ADMIN.put('/products/' + product.id, data) : await ADMIN.post('/products', data);
            if (res.success) {
                toast(isEdit ? 'تم تحديث المنتج بنجاح' : 'تم إنشاء المنتج بنجاح', 'success');
                closeModal();
                loadProducts();
            } else {
                toast(res.message || 'فشل الحفظ', 'error');
            }
        } catch(err) { toast('خطأ في الاتصال', 'error'); }
    });
    openModal();
}

async function uploadProductImage(productId) {
    const file = document.getElementById('product-image-file')?.files[0];
    if (!file) { toast('اختر صورة أولاً', 'warning'); return; }
    const fd = new FormData();
    fd.append('image', file);
    fd.append('is_primary', '1');
    try {
        const res = await ADMIN.post('/products/' + productId + '/images', fd, true);
        if (res.success) { toast('تم رفع الصورة بنجاح', 'success'); loadProducts(); }
        else { toast(res.message || 'فشل رفع الصورة', 'error'); }
    } catch(e) { toast('خطأ في الرفع', 'error'); }
}

function deleteProduct(id) {
    showConfirm('هل أنت متأكد من حذف هذا المنتج؟ لا يمكن التراجع عن هذا الإجراء.', async () => {
        const res = await ADMIN.delete('/products/' + id);
        if (res.success) { toast('تم حذف المنتج', 'success'); loadProducts(); }
        else { toast(res.message || 'فشل الحذف', 'error'); }
    });
}

// ── Orders ─────────────────────────────────────────
async function loadOrders() {
    const status = document.getElementById('order-status-filter')?.value || 'all';
    const search = document.getElementById('order-search')?.value || '';
    document.getElementById('orders-table').innerHTML =
        '<tr><td colspan="6" class="text-center py-8 text-slate-500 text-xs">جاري التحميل...</td></tr>';

    const res = await ADMIN.get(`/admin/orders?status=${status}&search=${encodeURIComponent(search)}`);
    if (!res.success) return;

    const orders = res.data?.data || res.data || [];
    const SC = { pending:'badge-yellow', confirmed:'badge-blue', processing:'badge-purple', shipped:'badge-blue', delivered:'badge-green', cancelled:'badge-red' };
    const SN = { pending:'قيد الانتظار', confirmed:'مؤكد', processing:'معالجة', shipped:'شحن', delivered:'تسليم', cancelled:'ملغي' };

    if (!orders.length) {
        document.getElementById('orders-table').innerHTML =
            '<tr><td colspan="6" class="text-center py-12 text-slate-500">لا توجد طلبات بعد</td></tr>';
        return;
    }

    document.getElementById('orders-table').innerHTML = orders.map(o => {
        const customerName  = o.user?.name  || o.customer_name  || 'زائر';
        const customerEmail = o.user?.email || o.customer_email || '';
        const itemCount     = o.items?.length ?? '—';
        const date = new Date(o.created_at).toLocaleDateString('ar-EG', {day:'numeric', month:'short', year:'numeric'});
        const statusOpts = ['pending','confirmed','processing','shipped','delivered','cancelled']
            .map(s => `<option value="${s}" ${o.status===s?'selected':''}>${SN[s]}</option>`).join('');
        return `
<tr class="hover:bg-white/5 transition-colors">
  <td class="px-3 py-3.5">
    <span class="text-blue-400 font-black text-sm">${o.order_number || '#' + o.id}</span>
    <p class="text-slate-500 text-[10px] mt-0.5">${itemCount} منتج</p>
  </td>
  <td class="px-3 py-3.5">
    <p class="text-white text-sm font-semibold">${customerName}</p>
    <p class="text-slate-400 text-xs">${customerEmail}</p>
  </td>
  <td class="px-3 py-3.5">
    <span class="text-emerald-400 font-black text-base">${parseFloat(o.total).toFixed(2)}</span>
    <span class="text-slate-500 text-xs"> ج.م</span>
  </td>
  <td class="px-3 py-3.5">
    <span class="${SC[o.status]||'badge-blue'} px-2.5 py-1 rounded-lg text-xs font-bold">${SN[o.status]||o.status}</span>
  </td>
  <td class="px-3 py-3.5 text-slate-400 text-xs">${date}</td>
  <td class="px-3 py-3.5">
    <select onchange="updateOrderStatus(${o.id}, this.value)" class="text-xs py-1.5 px-2 w-36 rounded-lg">
      ${statusOpts}
    </select>
  </td>
</tr>`;
    }).join('');
}

async function updateOrderStatus(id, status) {
    const res = await ADMIN.put('/orders/' + id + '/status', { status });
    if (res.success) toast('تم تحديث حالة الطلب', 'success');
    else toast('فشل التحديث', 'error');
}

// ── Analytics ──────────────────────────────────────
let catChartInst;
async function loadAnalytics() {
    const [reportRes, catRes, sumRes] = await Promise.all([
        ADMIN.get('/dashboard/report?period=' + (document.getElementById('report-period')?.value || 'month')),
        ADMIN.get('/dashboard/category-stats'),
        ADMIN.get('/dashboard/summary'),
    ]);
    if (reportRes.success) {
        const r = reportRes.data;
        document.getElementById('month-revenue').textContent = parseFloat(r.total_revenue).toFixed(0) + ' ج.م';
        document.getElementById('month-orders').textContent = r.total_orders;
        document.getElementById('avg-order').textContent = parseFloat(r.average_order_value).toFixed(0) + ' ج.م';
        document.getElementById('total-discount').textContent = parseFloat(r.total_discount).toFixed(0) + ' ج.م';
        document.getElementById('net-revenue').textContent = parseFloat(r.net_revenue).toFixed(0) + ' ج.م';
        renderReportContent(r);
    }
    if (catRes.success) {
        const ctx = document.getElementById('categoryChart');
        if (ctx) {
            if (catChartInst) catChartInst.destroy();
            const colors = ['#3b82f6','#10b981','#f59e0b','#ec4899','#8b5cf6','#06b6d4'];
            catChartInst = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: catRes.data.map(c => c.name),
                    datasets: [{ label:'وحدات مباعة', data: catRes.data.map(c => c.total_quantity_sold||0), backgroundColor: colors, borderRadius:6 }]
                },
                options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales: { x:{ticks:{color:'#94a3b8',font:{size:10}},grid:{display:false}}, y:{ticks:{color:'#94a3b8',font:{size:10}},grid:{color:'rgba(255,255,255,0.05)'}} } }
            });
        }
    }
}

function loadReport() { loadAnalytics(); }

function renderReportContent(r) {
    document.getElementById('report-content').innerHTML = `
<div class="space-y-3">
  <div class="flex justify-between items-center py-2 border-b border-white/10">
    <span class="text-slate-400 text-sm">إجمالي الطلبات</span><span class="text-white font-bold">${r.total_orders}</span>
  </div>
  <div class="flex justify-between items-center py-2 border-b border-white/10">
    <span class="text-slate-400 text-sm">الإيرادات الكلية</span><span class="text-emerald-400 font-bold">${parseFloat(r.total_revenue).toFixed(2)} ج.م</span>
  </div>
  <div class="flex justify-between items-center py-2 border-b border-white/10">
    <span class="text-slate-400 text-sm">إجمالي الخصومات</span><span class="text-amber-400 font-bold">- ${parseFloat(r.total_discount).toFixed(2)} ج.م</span>
  </div>
  <div class="flex justify-between items-center py-2 border-b border-white/10">
    <span class="text-slate-400 text-sm">متوسط قيمة الطلب</span><span class="text-blue-400 font-bold">${parseFloat(r.average_order_value).toFixed(2)} ج.م</span>
  </div>
  ${Object.entries(r.orders_by_status || {}).map(([s,c]) => {
    const names = {pending:'قيد الانتظار',confirmed:'مؤكد',processing:'معالجة',shipped:'شحن',delivered:'تسليم',cancelled:'ملغي'};
    return `<div class="flex justify-between items-center py-2 border-b border-white/10"><span class="text-slate-400 text-sm">${names[s]||s}</span><span class="text-white font-bold">${c} طلب</span></div>`;
  }).join('')}
</div>`;
}

// ── Inventory ──────────────────────────────────────
async function loadInventory() {
    const res = await ADMIN.get('/dashboard/inventory');
    if (!res.success) return;
    document.getElementById('inv-total-value').textContent = parseFloat(res.total_value||0).toFixed(0) + ' ج.م';
    document.getElementById('inv-total-items').textContent = (res.total_items||0).toLocaleString();
    const lowCount = (res.data||[]).filter(p => p.stock < 10).length;
    document.getElementById('inv-low-count').textContent = lowCount;
    document.getElementById('inventory-table').innerHTML = (res.data||[]).map(p => `
<tr class="hover:bg-white/5 transition-colors">
  <td class="px-3 py-3 text-white font-semibold text-sm">${p.name}</td>
  <td class="px-3 py-3 text-slate-300 text-sm">${parseFloat(p.price).toFixed(2)} ج.م</td>
  <td class="px-3 py-3">
    <span class="${p.stock > 20 ? 'badge-green' : p.stock > 5 ? 'badge-yellow' : 'badge-red'} px-2 py-1 rounded-lg text-xs font-bold">${p.stock} قطعة</span>
  </td>
  <td class="px-3 py-3 text-emerald-400 font-bold">${parseFloat(p.total_value||0).toFixed(2)} ج.م</td>
  <td class="px-3 py-3">
    ${p.stock === 0 ? '<span class="badge-red px-2 py-1 rounded-lg text-xs font-bold">نفد</span>' :
      p.stock < 10 ? '<span class="badge-yellow px-2 py-1 rounded-lg text-xs font-bold">منخفض</span>' :
      '<span class="badge-green px-2 py-1 rounded-lg text-xs font-bold">متوفر</span>'}
  </td>
</tr>`).join('');
}

// ── Settings ───────────────────────────────────────
async function loadSettingsForm() {
    const [contactRes, offersRes] = await Promise.all([ADMIN.get('/settings/contact/get'), ADMIN.get('/settings/offers/get')]);
    if (contactRes.success) {
        const s = contactRes.data;
        setVal('s-phone1', s.phone_1); setVal('s-phone2', s.phone_2);
        setVal('s-email', s.email); setVal('s-address', s.address);
        setVal('s-facebook', s.facebook); setVal('s-instagram', s.instagram);
        setVal('s-twitter', s.twitter); setVal('s-whatsapp', s.whatsapp);
    }
    if (offersRes.success) {
        const s = offersRes.data;
        setVal('s-offer-title', s.offer_title); setVal('s-offer-subtitle', s.offer_subtitle);
        setVal('s-offer-discount', s.offer_discount); setVal('s-free-shipping', s.free_shipping_amount);
        if (s.offer_end_date) {
            const dt = new Date(s.offer_end_date);
            const local = new Date(dt.getTime() - dt.getTimezoneOffset()*60000).toISOString().slice(0,16);
            setVal('s-offer-end-date', local);
        }
        if (s.offer_active !== undefined) {
            const sel = document.getElementById('s-offer-active');
            if (sel) sel.value = s.offer_active;
        }
        updatePreview();
    }
    startPreviewCountdown();
}

function setVal(id, val) { const el = document.getElementById(id); if (el && val !== undefined && val !== null) el.value = val; }

async function saveContactSettings() {
    const data = {
        phone_1: document.getElementById('s-phone1')?.value,
        phone_2: document.getElementById('s-phone2')?.value,
        email: document.getElementById('s-email')?.value,
        address: document.getElementById('s-address')?.value,
    };
    const res = await ADMIN.put('/settings/contact/update', data);
    toast(res.success ? 'تم حفظ بيانات التواصل' : 'فشل الحفظ', res.success ? 'success' : 'error');
}

async function saveSocialSettings() {
    const data = {
        facebook: document.getElementById('s-facebook')?.value,
        instagram: document.getElementById('s-instagram')?.value,
        twitter: document.getElementById('s-twitter')?.value,
        whatsapp: document.getElementById('s-whatsapp')?.value,
    };
    const res = await ADMIN.put('/settings/contact/update', data);
    toast(res.success ? 'تم حفظ روابط التواصل' : 'فشل الحفظ', res.success ? 'success' : 'error');
}

async function saveOfferSettings() {
    const endDate = document.getElementById('s-offer-end-date')?.value;
    const data = {
        offer_active: document.getElementById('s-offer-active')?.value,
        offer_title: document.getElementById('s-offer-title')?.value,
        offer_subtitle: document.getElementById('s-offer-subtitle')?.value,
        offer_discount: document.getElementById('s-offer-discount')?.value,
        offer_end_date: endDate ? new Date(endDate).toISOString() : '',
        free_shipping_amount: document.getElementById('s-free-shipping')?.value,
    };
    const res = await ADMIN.put('/settings/offers/update', data);
    toast(res.success ? 'تم حفظ إعدادات العروض' : 'فشل الحفظ', res.success ? 'success' : 'error');
    if (res.success) updatePreview();
}

function updatePreview() {
    const title = document.getElementById('s-offer-title')?.value;
    const sub = document.getElementById('s-offer-subtitle')?.value;
    const disc = document.getElementById('s-offer-discount')?.value;
    if (title) { const el = document.getElementById('preview-title'); if(el) el.textContent = title; }
    if (sub) { const el = document.getElementById('preview-subtitle'); if(el) el.textContent = sub; }
    if (disc) { const el = document.getElementById('preview-discount'); if(el) el.textContent = disc + '% OFF'; }
}

let previewTimer;
function startPreviewCountdown() {
    if (previewTimer) clearInterval(previewTimer);
    function tick() {
        const endVal = document.getElementById('s-offer-end-date')?.value;
        if (!endVal) return;
        const end = new Date(endVal);
        const diff = Math.max(0, end - Date.now());
        const h = Math.floor(diff/3600000);
        const m = Math.floor(diff%3600000/60000);
        const s = Math.floor(diff%60000/1000);
        const ph = document.getElementById('prev-h'); if(ph) ph.textContent = String(h).padStart(2,'0');
        const pm = document.getElementById('prev-m'); if(pm) pm.textContent = String(m).padStart(2,'0');
        const ps = document.getElementById('prev-s'); if(ps) ps.textContent = String(s).padStart(2,'0');
    }
    tick();
    previewTimer = setInterval(tick, 1000);
}

// Listen to offer title/subtitle changes for live preview
document.addEventListener('input', (e) => {
    if (['s-offer-title','s-offer-subtitle','s-offer-discount','s-offer-end-date'].includes(e.target?.id)) updatePreview();
});

// ── Modal helpers ──────────────────────────────────
function openModal() {
    document.getElementById('modal-overlay').classList.remove('hidden');
    document.getElementById('modal-overlay').classList.add('flex');
}
function closeModal() {
    document.getElementById('modal-overlay').classList.add('hidden');
    document.getElementById('modal-overlay').classList.remove('flex');
    document.getElementById('modal-box').innerHTML = '';
}

// ── Auth check & logout ───────────────────────────
function adminLogout() {
    fetch('/api/auth/logout', { method:'POST', headers:{ 'Authorization':'Bearer '+ADMIN.token,'Accept':'application/json' } });
    localStorage.removeItem('pharma_token');
    localStorage.removeItem('pharma_user');
    window.location.href = '/';
}

// ── Init ──────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    if (!ADMIN.token) { window.location.href = '/'; return; }
    loadOverview();
    loadCategories();
});
</script>

</body>
</html>
