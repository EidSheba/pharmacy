@extends('layouts.admin')
@section('title', 'إدارة السلايدر')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-black text-white">🖼️ إدارة السلايدر</h1>
        <p class="text-slate-400 text-sm mt-1">أضف وتحكم في صور السلايدر الرئيسي — السلايدر الثاني يعرض المنتجات الـ Featured تلقائياً</p>
    </div>
    <button onclick="openModal()"
            class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-5 py-2.5 rounded-xl flex items-center gap-2 transition-all text-sm">
        ➕ إضافة بانر
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- ── Banner Slider Panel ── --}}
    <div>
        <h2 class="text-white font-bold text-lg mb-4">🎨 السلايدر الأول — صور البانر</h2>
        <div id="banners-grid" class="space-y-3">
            <p class="text-slate-500 text-sm text-center py-8">جاري التحميل...</p>
        </div>
    </div>

    {{-- ── Featured Products Panel ── --}}
    <div>
        <h2 class="text-white font-bold text-lg mb-4">⭐ السلايدر الثاني — المنتجات المميزة</h2>
        <div class="glass rounded-2xl p-5">
            <p class="text-slate-400 text-xs mb-4">المنتجات المميزة (featured) تظهر تلقائياً في السلايدر الثاني. فعّل خاصية "Featured Product" من صفحة تعديل المنتج.</p>
            <div id="featured-list" class="space-y-3">
                <p class="text-slate-500 text-sm text-center py-4">جاري التحميل...</p>
            </div>
            <a href="/admin/products" class="mt-4 block w-full text-center py-2 rounded-xl border border-white/15 text-slate-400 hover:text-white hover:bg-white/5 text-sm font-bold transition-all">
                إدارة المنتجات →
            </a>
        </div>
    </div>

</div>

{{-- Add/Edit Banner Modal --}}
<div id="banner-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4"
     onclick="if(event.target===this) closeModal()">
    <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm"></div>
    <div class="relative bg-slate-900 border border-white/10 rounded-3xl shadow-2xl w-full max-w-lg p-7 max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal()" class="absolute top-5 left-5 text-slate-400 hover:text-white text-2xl">×</button>
        <h2 id="modal-title" class="text-white font-black text-xl mb-6">➕ إضافة بانر جديد</h2>

        <input type="hidden" id="banner-id">

        <div class="space-y-4">
            {{-- Image upload --}}
            <div>
                <label class="block text-slate-400 text-xs font-bold mb-2">صورة البانر <span class="text-red-400">*</span></label>
                <div id="img-preview-wrap"
                     class="w-full h-40 rounded-xl border-2 border-dashed border-white/15 bg-white/5 flex items-center justify-center cursor-pointer hover:border-blue-500 transition-colors overflow-hidden"
                     onclick="document.getElementById('banner-image').click()">
                    <img id="img-preview" src="" class="hidden w-full h-full object-cover">
                    <div id="img-placeholder" class="text-center text-slate-500">
                        <div class="text-3xl mb-1">🖼️</div>
                        <p class="text-xs">اضغط لرفع صورة</p>
                        <p class="text-[10px] text-slate-600 mt-1">JPG, PNG, WebP — Max 5MB</p>
                    </div>
                </div>
                <input type="file" id="banner-image" accept="image/*" class="hidden" onchange="onImageSelected(this)">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1">العنوان</label>
                    <input type="text" id="f-title" placeholder="مثال: عروض الصيف">
                </div>
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1">العنوان الفرعي</label>
                    <input type="text" id="f-subtitle" placeholder="وصف قصير">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1">نص البادج</label>
                    <input type="text" id="f-badge" placeholder="مثال: 30% OFF">
                </div>
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1">لون البادج</label>
                    <select id="f-badge-color">
                        <option value="blue">أزرق</option>
                        <option value="teal">أخضر مائي</option>
                        <option value="amber">عنبري</option>
                        <option value="red">أحمر</option>
                        <option value="green">أخضر</option>
                        <option value="purple">بنفسجي</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1">نص الزرار</label>
                    <input type="text" id="f-btn-text" placeholder="Shop Now" value="Shop Now">
                </div>
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1">رابط الزرار</label>
                    <input type="text" id="f-btn-url" placeholder="/products" value="/products">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1">الترتيب</label>
                    <input type="number" id="f-sort" placeholder="0" min="0" value="0">
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" id="f-active" class="sr-only peer" checked>
                            <div class="w-10 h-5 bg-slate-700 peer-checked:bg-blue-600 rounded-full transition-colors"></div>
                            <div class="absolute top-0.5 right-0.5 w-4 h-4 bg-white rounded-full peer-checked:-translate-x-5 transition-transform"></div>
                        </div>
                        <span class="text-slate-300 text-sm">نشط</span>
                    </label>
                </div>
            </div>

            <button onclick="saveBanner()"
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition-all mt-2">
                💾 حفظ البانر
            </button>
        </div>
    </div>
</div>

{{-- Delete Confirm Modal --}}
<div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4"
     onclick="if(event.target===this) closeDeleteModal()">
    <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm"></div>
    <div class="relative bg-slate-900 border border-white/10 rounded-3xl shadow-2xl w-full max-w-sm p-8 text-center">
        <div class="text-4xl mb-3">🗑️</div>
        <h3 class="text-white font-black text-xl mb-4">حذف البانر؟</h3>
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()" class="flex-1 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:bg-white/5 font-bold text-sm">إلغاء</button>
            <button id="confirm-delete-btn" class="flex-1 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white font-bold text-sm">حذف</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let deleteTargetId = null;
let editingId = null;
let newImageFile = null;

// ── Load banners ──────────────────────────────
async function loadBanners() {
    const res = await ADMIN.get('/slider-banners/all');
    const grid = document.getElementById('banners-grid');
    if (!res.success || !res.data.length) {
        grid.innerHTML = '<div class="glass rounded-2xl p-6 text-center text-slate-500"><p class="text-2xl mb-2">🖼️</p><p class="text-sm">لم تُضف أي بانرات بعد</p></div>';
        return;
    }
    grid.innerHTML = res.data.map(b => `
    <div class="glass rounded-2xl overflow-hidden">
        <div class="relative h-36">
            <img src="/storage/${b.image_path}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent flex items-end p-3">
                ${b.title ? `<p class="text-white font-bold text-sm">${b.title}</p>` : ''}
            </div>
            <span class="absolute top-2 right-2 ${b.active ? 'badge-green' : 'badge-red'} text-[10px] font-bold px-2 py-0.5 rounded-lg">
                ${b.active ? 'نشط' : 'مخفي'}
            </span>
        </div>
        <div class="px-4 py-3 flex items-center justify-between">
            <div class="text-xs text-slate-400">
                ${b.badge_text ? `<span class="bg-blue-500/20 text-blue-400 px-2 py-0.5 rounded mr-1">${b.badge_text}</span>` : ''}
                ترتيب: ${b.sort_order}
            </div>
            <div class="flex gap-2">
                <button onclick="editBanner(${JSON.stringify(b).replace(/"/g,'&quot;')})"
                        class="px-3 py-1.5 rounded-lg bg-blue-600/20 hover:bg-blue-600/40 text-blue-400 text-xs font-bold transition-all">✏️ تعديل</button>
                <button onclick="confirmDelete(${b.id})"
                        class="px-3 py-1.5 rounded-lg bg-red-600/20 hover:bg-red-600/40 text-red-400 text-xs font-bold transition-all">🗑️ حذف</button>
            </div>
        </div>
    </div>`).join('');
}

// ── Load featured products ────────────────────
async function loadFeatured() {
    const res = await fetch('/api/products/featured');
    const data = await res.json();
    const list = document.getElementById('featured-list');
    if (!data.success || !data.data.length) {
        list.innerHTML = '<p class="text-slate-500 text-xs text-center py-4">لا توجد منتجات مميزة بعد</p>';
        return;
    }
    list.innerHTML = data.data.map(p => {
        const img = p.primary_image ? `/storage/${p.primary_image}` : 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=60&h=60&fit=crop';
        return `
        <div class="flex items-center gap-3 py-2 border-b border-white/5">
            <img src="${img}" class="w-10 h-10 rounded-lg object-cover bg-slate-800">
            <div class="flex-1 min-w-0">
                <p class="text-white text-sm font-semibold truncate">${p.name}</p>
                <p class="text-slate-500 text-xs">${parseFloat(p.price).toFixed(2)} EGP</p>
            </div>
            <span class="badge-green text-[10px] font-bold px-2 py-0.5 rounded-lg">Featured</span>
        </div>`;
    }).join('');
}

// ── Modal ─────────────────────────────────────
function openModal(reset = true) {
    if (reset) {
        editingId = null; newImageFile = null;
        document.getElementById('banner-id').value = '';
        document.getElementById('f-title').value = '';
        document.getElementById('f-subtitle').value = '';
        document.getElementById('f-badge').value = '';
        document.getElementById('f-badge-color').value = 'blue';
        document.getElementById('f-btn-text').value = 'Shop Now';
        document.getElementById('f-btn-url').value = '/products';
        document.getElementById('f-sort').value = '0';
        document.getElementById('f-active').checked = true;
        document.getElementById('img-preview').classList.add('hidden');
        document.getElementById('img-preview').src = '';
        document.getElementById('img-placeholder').classList.remove('hidden');
        document.getElementById('modal-title').textContent = '➕ إضافة بانر جديد';
    }
    const m = document.getElementById('banner-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}

function closeModal() {
    document.getElementById('banner-modal').classList.add('hidden');
    document.getElementById('banner-modal').classList.remove('flex');
}

function onImageSelected(input) {
    if (!input.files.length) return;
    newImageFile = input.files[0];
    const url = URL.createObjectURL(newImageFile);
    document.getElementById('img-preview').src = url;
    document.getElementById('img-preview').classList.remove('hidden');
    document.getElementById('img-placeholder').classList.add('hidden');
}

function editBanner(b) {
    editingId = b.id;
    document.getElementById('f-title').value      = b.title || '';
    document.getElementById('f-subtitle').value   = b.subtitle || '';
    document.getElementById('f-badge').value      = b.badge_text || '';
    document.getElementById('f-badge-color').value= b.badge_color || 'blue';
    document.getElementById('f-btn-text').value   = b.button_text || 'Shop Now';
    document.getElementById('f-btn-url').value    = b.button_url || '/products';
    document.getElementById('f-sort').value       = b.sort_order || 0;
    document.getElementById('f-active').checked   = b.active;
    document.getElementById('img-preview').src    = '/storage/' + b.image_path;
    document.getElementById('img-preview').classList.remove('hidden');
    document.getElementById('img-placeholder').classList.add('hidden');
    document.getElementById('modal-title').textContent = '✏️ تعديل بانر';
    newImageFile = null;
    openModal(false);
}

async function saveBanner() {
    const fd = new FormData();
    if (newImageFile) fd.append('image', newImageFile);
    else if (!editingId) { toast('اختر صورة للبانر', 'error'); return; }

    fd.append('title',       document.getElementById('f-title').value);
    fd.append('subtitle',    document.getElementById('f-subtitle').value);
    fd.append('badge_text',  document.getElementById('f-badge').value);
    fd.append('badge_color', document.getElementById('f-badge-color').value);
    fd.append('button_text', document.getElementById('f-btn-text').value);
    fd.append('button_url',  document.getElementById('f-btn-url').value);
    fd.append('sort_order',  document.getElementById('f-sort').value);
    fd.append('active',      document.getElementById('f-active').checked ? '1' : '0');

    const url = editingId ? `/slider-banners/${editingId}` : '/slider-banners';
    const res = await ADMIN.post(url, fd, true);

    if (res.success) {
        toast(res.message, 'success');
        closeModal();
        loadBanners();
    } else {
        toast(res.message || 'حدث خطأ', 'error');
    }
}

// ── Delete ────────────────────────────────────
function confirmDelete(id) {
    deleteTargetId = id;
    const m = document.getElementById('delete-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeDeleteModal() {
    document.getElementById('delete-modal').classList.add('hidden');
    document.getElementById('delete-modal').classList.remove('flex');
    deleteTargetId = null;
}
document.getElementById('confirm-delete-btn').addEventListener('click', async () => {
    const res = await ADMIN.delete(`/slider-banners/${deleteTargetId}`);
    closeDeleteModal();
    if (res.success) { toast('تم الحذف', 'success'); loadBanners(); }
    else toast(res.message || 'فشل الحذف', 'error');
});

window.addEventListener('DOMContentLoaded', () => {
    loadBanners();
    loadFeatured();
});
</script>
@endpush
