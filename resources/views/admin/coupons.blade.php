@extends('layouts.admin')
@section('title', 'إدارة الكوبونات')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-black text-white">🎟️ إدارة الكوبونات</h1>
        <p class="text-slate-400 text-sm mt-1">أضف وتحكم في كوبونات الخصم</p>
    </div>
    <button onclick="openModal()"
            class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-5 py-2.5 rounded-xl flex items-center gap-2 transition-all text-sm">
        ➕ كوبون جديد
    </button>
</div>

{{-- Coupons Table --}}
<div class="glass rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-white/10 text-slate-400 text-xs uppercase tracking-wider">
                    <th class="text-right py-3 px-5">الكود</th>
                    <th class="text-right py-3 px-5">النوع</th>
                    <th class="text-right py-3 px-5">القيمة</th>
                    <th class="text-right py-3 px-5">الاستخدامات</th>
                    <th class="text-right py-3 px-5">تاريخ الانتهاء</th>
                    <th class="text-right py-3 px-5">الحالة</th>
                    <th class="text-right py-3 px-5">الإجراءات</th>
                </tr>
            </thead>
            <tbody id="coupons-tbody" class="divide-y divide-white/5">
                <tr><td colspan="7" class="text-center py-10 text-slate-500">جاري التحميل...</td></tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Add / Edit Modal --}}
<div id="coupon-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4"
     onclick="if(event.target===this) closeModal()">
    <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm"></div>
    <div class="relative bg-slate-900 border border-white/10 rounded-3xl shadow-2xl w-full max-w-md p-7">

        <button onclick="closeModal()" class="absolute top-5 left-5 text-slate-400 hover:text-white text-2xl leading-none">×</button>
        <h2 id="modal-title" class="text-white font-black text-xl mb-6">➕ كوبون جديد</h2>

        <div class="space-y-4">
            <input type="hidden" id="coupon-id">

            <div>
                <label class="block text-slate-400 text-xs font-bold mb-1">كود الخصم <span class="text-red-400">*</span></label>
                <input type="text" id="f-code" placeholder="SAVE20" style="text-transform:uppercase">
                <p class="text-slate-500 text-xs mt-1">الكود الذي سيكتبه العميل عند الدفع</p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1">نوع الخصم <span class="text-red-400">*</span></label>
                    <select id="f-type" onchange="toggleValueLabel()">
                        <option value="percent">نسبة مئوية (%)</option>
                        <option value="fixed">مبلغ ثابت (ج.م)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1" id="value-label">قيمة الخصم (%) <span class="text-red-400">*</span></label>
                    <input type="number" id="f-value" placeholder="20" min="0" step="0.01">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1">الحد الأقصى للاستخدام</label>
                    <input type="number" id="f-max-uses" placeholder="بلا حد" min="1">
                </div>
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-1">تاريخ الانتهاء</label>
                    <input type="date" id="f-expires">
                </div>
            </div>

            <label class="flex items-center gap-3 cursor-pointer">
                <div class="relative">
                    <input type="checkbox" id="f-active" class="sr-only peer" checked>
                    <div class="w-10 h-5 bg-slate-700 peer-checked:bg-blue-600 rounded-full transition-colors"></div>
                    <div class="absolute top-0.5 right-0.5 w-4 h-4 bg-white rounded-full peer-checked:translate-x-[-20px] transition-transform"></div>
                </div>
                <span class="text-slate-300 text-sm font-medium">كوبون نشط</span>
            </label>

            <button onclick="saveCoupon()"
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition-all mt-2">
                💾 حفظ الكوبون
            </button>
        </div>
    </div>
</div>

{{-- Delete Confirm Modal --}}
<div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4"
     onclick="if(event.target===this) closeDeleteModal()">
    <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm"></div>
    <div class="relative bg-slate-900 border border-white/10 rounded-3xl shadow-2xl w-full max-w-sm p-8 text-center">
        <div class="w-14 h-14 bg-red-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4 text-3xl">🗑️</div>
        <h3 class="text-white font-black text-xl mb-2">حذف الكوبون؟</h3>
        <p class="text-slate-400 text-sm mb-1">سيتم حذف كوبون</p>
        <p id="delete-coupon-code" class="text-blue-400 font-black text-lg mb-5"></p>
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()" class="flex-1 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:bg-white/5 font-bold text-sm">إلغاء</button>
            <button id="confirm-delete-btn" class="flex-1 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white font-bold text-sm">نعم، احذف</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let deleteTargetId = null;

// ── Load Coupons ──────────────────────────────────────
async function loadCoupons() {
    const res = await ADMIN.get('/coupons');
    const tbody = document.getElementById('coupons-tbody');
    if (!res.success || !res.data.length) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-10 text-slate-500">لا توجد كوبونات بعد</td></tr>';
        return;
    }
    tbody.innerHTML = res.data.map(c => {
        const typeLabel = c.type === 'percent' ? `${c.value}%` : `${c.value} ج.م`;
        const badge = c.active
            ? '<span class="badge-green text-[10px] font-bold px-2 py-0.5 rounded-lg">نشط</span>'
            : '<span class="badge-red text-[10px] font-bold px-2 py-0.5 rounded-lg">متوقف</span>';
        const expires = c.expires_at ? new Date(c.expires_at).toLocaleDateString('ar-EG') : '—';
        const uses = `${c.used_count} / ${c.max_uses ?? '∞'}`;
        return `
        <tr class="hover:bg-white/5 transition-colors">
            <td class="py-3 px-5">
                <span class="font-black text-blue-400 bg-blue-500/10 px-3 py-1 rounded-lg text-sm tracking-widest">${c.code}</span>
            </td>
            <td class="py-3 px-5 text-slate-400 text-xs">${c.type === 'percent' ? 'نسبة مئوية' : 'مبلغ ثابت'}</td>
            <td class="py-3 px-5 font-bold text-white">${typeLabel}</td>
            <td class="py-3 px-5 text-slate-400 text-xs">${uses}</td>
            <td class="py-3 px-5 text-slate-400 text-xs">${expires}</td>
            <td class="py-3 px-5">${badge}</td>
            <td class="py-3 px-5">
                <div class="flex gap-2">
                    <button onclick="editCoupon(${JSON.stringify(c).replace(/"/g,'&quot;')})"
                            class="px-3 py-1.5 rounded-lg bg-blue-600/20 hover:bg-blue-600/40 text-blue-400 text-xs font-bold transition-all">✏️ تعديل</button>
                    <button onclick="confirmDelete(${c.id}, '${c.code}')"
                            class="px-3 py-1.5 rounded-lg bg-red-600/20 hover:bg-red-600/40 text-red-400 text-xs font-bold transition-all">🗑️ حذف</button>
                </div>
            </td>
        </tr>`;
    }).join('');
}

// ── Modal ─────────────────────────────────────────────
function openModal(reset = true) {
    if (reset) {
        document.getElementById('coupon-id').value = '';
        document.getElementById('f-code').value = '';
        document.getElementById('f-type').value = 'percentage';
        document.getElementById('f-value').value = '';
        document.getElementById('f-max-uses').value = '';
        document.getElementById('f-expires').value = '';
        document.getElementById('f-active').checked = true;
        document.getElementById('modal-title').textContent = '➕ كوبون جديد';
        toggleValueLabel();
    }
    const m = document.getElementById('coupon-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}

function closeModal() {
    const m = document.getElementById('coupon-modal');
    m.classList.add('hidden'); m.classList.remove('flex');
}

function toggleValueLabel() {
    const type = document.getElementById('f-type').value;
    document.getElementById('value-label').textContent =
        type === 'percent' ? 'قيمة الخصم (%) *' : 'قيمة الخصم (ج.م) *';
}

function editCoupon(c) {
    document.getElementById('coupon-id').value = c.id;
    document.getElementById('f-code').value = c.code;
    document.getElementById('f-type').value = c.type;
    document.getElementById('f-value').value = c.value;
    document.getElementById('f-max-uses').value = c.max_uses ?? '';
    document.getElementById('f-expires').value = c.expires_at ? c.expires_at.substring(0,10) : '';
    document.getElementById('f-active').checked = c.active;
    document.getElementById('modal-title').textContent = '✏️ تعديل كوبون';
    toggleValueLabel();
    openModal(false);
}

async function saveCoupon() {
    const id    = document.getElementById('coupon-id').value;
    const code  = document.getElementById('f-code').value.trim().toUpperCase();
    const type  = document.getElementById('f-type').value;
    const value = parseFloat(document.getElementById('f-value').value);
    const maxUses = document.getElementById('f-max-uses').value || null;
    const expires = document.getElementById('f-expires').value || null;
    const active  = document.getElementById('f-active').checked;

    if (!code || !value) { toast('الكود والقيمة مطلوبان', 'error'); return; }

    const payload = { code, type, value, active };
    if (maxUses) payload.max_uses = parseInt(maxUses);
    if (expires) payload.expires_at = expires;

    const res = id
        ? await ADMIN.put(`/coupons/${id}`, payload)
        : await ADMIN.post('/coupons', payload);

    if (res.success) {
        toast(id ? 'تم تحديث الكوبون' : 'تم إنشاء الكوبون', 'success');
        closeModal();
        loadCoupons();
    } else {
        toast(res.message || 'حدث خطأ', 'error');
    }
}

// ── Delete ────────────────────────────────────────────
function confirmDelete(id, code) {
    deleteTargetId = id;
    document.getElementById('delete-coupon-code').textContent = code;
    const m = document.getElementById('delete-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}

function closeDeleteModal() {
    document.getElementById('delete-modal').classList.add('hidden');
    document.getElementById('delete-modal').classList.remove('flex');
    deleteTargetId = null;
}

document.getElementById('confirm-delete-btn').addEventListener('click', async () => {
    if (!deleteTargetId) return;
    const res = await ADMIN.delete(`/coupons/${deleteTargetId}`);
    closeDeleteModal();
    if (res.success) { toast('تم الحذف', 'success'); loadCoupons(); }
    else toast(res.message || 'فشل الحذف', 'error');
});

// ── Format code uppercase while typing ───────────────
document.getElementById('f-code').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});

window.addEventListener('DOMContentLoaded', loadCoupons);
</script>
@endpush
