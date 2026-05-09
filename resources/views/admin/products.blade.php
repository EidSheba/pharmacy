@extends('layouts.admin')

@php
use App\Models\Product;
$products = Product::with('category', 'images')->orderBy('created_at','desc')->get();
@endphp

@section('title', 'إدارة المنتجات')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-black text-white">📦 إدارة المنتجات</h1>
        <p class="text-slate-400 text-sm mt-1">{{ $products->count() }} منتج في المخزون</p>
    </div>
    <a href="/admin/products/create"
       class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-5 py-2.5 rounded-xl flex items-center gap-2 transition-all text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        منتج جديد
    </a>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['📦','إجمالي المنتجات',$products->count(),'badge-blue'],
        ['✅','في المخزون',$products->where('stock','>',0)->count(),'badge-green'],
        ['⚠️','مخزون منخفض',$products->where('stock','<',20)->where('stock','>',0)->count(),'badge-amber'],
        ['❌','نفد المخزون',$products->where('stock','=',0)->count(),'badge-red'],
    ] as [$icon,$label,$val,$badge])
    <div class="glass rounded-2xl p-4 flex items-center gap-3">
        <span class="text-2xl">{{ $icon }}</span>
        <div>
            <p class="text-slate-400 text-xs">{{ $label }}</p>
            <p class="text-white font-black text-xl">{{ $val }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Table --}}
<div class="glass rounded-2xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 flex items-center gap-3">
        <input type="text" id="search-input" placeholder="ابحث عن منتج..."
               oninput="filterTable()"
               class="flex-1 text-sm py-2 px-3 rounded-xl">
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="products-table">
            <thead>
                <tr class="border-b border-white/10 text-slate-400 text-xs uppercase tracking-wider">
                    <th class="text-right py-3 px-4">المنتج</th>
                    <th class="text-right py-3 px-4">الفئة</th>
                    <th class="text-right py-3 px-4">السعر</th>
                    <th class="text-right py-3 px-4">المخزون</th>
                    <th class="text-right py-3 px-4">الحالة</th>
                    <th class="text-right py-3 px-4">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($products as $product)
                <tr class="hover:bg-white/5 transition-colors product-row" data-name="{{ strtolower($product->name) }}">
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $product->primary_image ? '/storage/'.$product->primary_image : 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=80&h=80&fit=crop' }}"
                                 alt="{{ $product->name }}"
                                 class="w-11 h-11 rounded-xl object-cover bg-slate-800"
                                 onerror="this.src='https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=80&h=80&fit=crop'">
                            <div>
                                <p class="font-bold text-white text-sm">{{ $product->name }}</p>
                                <p class="text-xs text-slate-500">{{ $product->brand }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-4">
                        <span class="text-xs text-slate-400">{{ $product->category?->name ?? '—' }}</span>
                    </td>
                    <td class="py-3 px-4">
                        <p class="font-bold text-white">{{ number_format($product->price, 2) }} ج.م</p>
                        @if($product->discount > 0)
                        <p class="text-xs text-slate-500 line-through">{{ number_format($product->original_price, 2) }}</p>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <span class="font-semibold text-slate-300">{{ $product->stock }}</span>
                    </td>
                    <td class="py-3 px-4">
                        @if($product->stock == 0)
                            <span class="badge-red text-[10px] font-bold px-2 py-0.5 rounded-lg">نفد</span>
                        @elseif($product->stock < 20)
                            <span class="badge-amber text-[10px] font-bold px-2 py-0.5 rounded-lg">منخفض</span>
                        @else
                            <span class="badge-green text-[10px] font-bold px-2 py-0.5 rounded-lg">متاح</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                            <a href="/admin/products/{{ $product->id }}/edit"
                               class="px-3 py-1.5 rounded-lg bg-blue-600/20 hover:bg-blue-600/40 text-blue-400 text-xs font-bold transition-all">
                                ✏️ تعديل
                            </a>
                            <button onclick="confirmDelete({{ $product->id }}, '{{ addslashes($product->name) }}')"
                                    class="px-3 py-1.5 rounded-lg bg-red-600/20 hover:bg-red-600/40 text-red-400 text-xs font-bold transition-all">
                                🗑️ حذف
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4"
     onclick="if(event.target===this) closeDeleteModal()">
    <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm"></div>
    <div class="relative bg-slate-900 border border-white/10 rounded-3xl shadow-2xl w-full max-w-sm p-8 text-center">
        <div class="w-16 h-16 bg-red-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
            </svg>
        </div>
        <h3 class="text-white font-black text-xl mb-2">حذف المنتج؟</h3>
        <p class="text-slate-400 text-sm mb-1">سيتم حذف</p>
        <p id="delete-product-name" class="text-white font-bold mb-5 text-base"></p>
        <p class="text-slate-500 text-xs mb-6">لا يمكن التراجع عن هذا الإجراء</p>
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()"
                    class="flex-1 py-2.5 rounded-xl border border-white/15 text-slate-300 hover:bg-white/5 font-bold text-sm transition-all">
                إلغاء
            </button>
            <button id="confirm-delete-btn"
                    class="flex-1 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white font-bold text-sm transition-all">
                نعم، احذف
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let deleteTargetId = null;

function confirmDelete(id, name) {
    deleteTargetId = id;
    document.getElementById('delete-product-name').textContent = '"' + name + '"';
    const modal = document.getElementById('delete-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeDeleteModal() {
    document.getElementById('delete-modal').classList.add('hidden');
    document.getElementById('delete-modal').classList.remove('flex');
    deleteTargetId = null;
}

document.getElementById('confirm-delete-btn').addEventListener('click', async () => {
    if (!deleteTargetId) return;
    try {
        const res = await fetch(`/admin/products/${deleteTargetId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            }
        });
        const result = await res.json();
        closeDeleteModal();
        if (result.success) {
            toast('تم حذف المنتج بنجاح', 'success');
            setTimeout(() => window.location.reload(), 800);
        } else {
            toast(result.message || 'فشل الحذف', 'error');
        }
    } catch(e) {
        toast('حدث خطأ', 'error');
    }
});

function filterTable() {
    const q = document.getElementById('search-input').value.toLowerCase();
    document.querySelectorAll('.product-row').forEach(row => {
        row.style.display = row.dataset.name.includes(q) ? '' : 'none';
    });
}
</script>
@endpush
