@extends('layouts.admin')

@section('title', isset($id) ? 'تعديل منتج' : 'إضافة منتج')

@section('content')
<div class="max-w-5xl mx-auto">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-black text-white">{{ isset($id) ? '✏️ تعديل منتج' : '➕ إضافة منتج جديد' }}</h1>
            <p class="text-slate-400 text-sm mt-1">{{ isset($id) ? 'تحديث بيانات المنتج' : 'أضف منتج جديد للمخزون' }}</p>
        </div>
        <a href="/admin/products" class="text-slate-400 hover:text-white font-semibold text-sm transition-colors flex items-center gap-1.5">
            ← العودة للمنتجات
        </a>
    </div>

    {{-- Form --}}
    <div class="glass rounded-2xl p-6">
        <form id="productForm" enctype="multipart/form-data">
            @csrf
            @if(isset($id))
                <input type="hidden" name="_method" value="PUT">
            @endif
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Left Column --}}
                <div class="space-y-6">
                    {{-- Basic Information --}}
                    <div>
                        <h3 class="text-lg font-bold text-white mb-4">Basic Information</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Product Name *</label>
                                <input type="text" name="name" id="name" required
                                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Brand</label>
                                <input type="text" name="brand" id="brand"
                                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Category *</label>
                                <select name="category_id" id="category_id" required
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select a category</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">SKU <span class="text-slate-500 font-normal text-xs">(يُنشأ تلقائياً)</span></label>
                                <input type="text" id="sku" readonly
                                       placeholder="سيتم إنشاؤه تلقائياً"
                                       class="w-full border border-white/10 rounded-lg px-3 py-2 bg-white/5 text-slate-500 cursor-default">
                            </div>
                        </div>
                    </div>

                    {{-- Pricing --}}
                    <div>
                        <h3 class="text-lg font-bold text-white mb-4">Pricing</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">
                                    Original Price (EGP) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="original_price" id="original_price" step="0.01" min="0" required
                                       placeholder="e.g. 100.00"
                                       oninput="recalcPrice()"
                                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Discount (%)</label>
                                <input type="number" name="discount" id="discount" min="0" max="100"
                                       placeholder="0"
                                       oninput="recalcPrice()"
                                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">
                                    Final Price (EGP)
                                    <span class="text-slate-400 font-normal text-xs">— auto-calculated</span>
                                </label>
                                <div class="relative">
                                    <input type="number" name="price" id="price" step="0.01" min="0" readonly
                                           placeholder="—"
                                           class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-slate-50 text-slate-700 font-semibold focus:outline-none cursor-default">
                                    <span id="price-badge" class="hidden absolute right-3 top-1/2 -translate-y-1/2 bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full"></span>
                                </div>
                                <p class="text-slate-400 text-xs mt-1">Final Price = Original Price × (1 − Discount%)</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column --}}
                <div class="space-y-6">
                    {{-- Inventory --}}
                    <div>
                        <h3 class="text-lg font-bold text-white mb-4">Inventory</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Stock Quantity *</label>
                                <input type="number" name="stock" id="stock" min="0" required
                                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="featured" id="featured" value="1" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm text-slate-700">Featured Product</span>
                                </label>
                                
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="active" id="active" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm text-slate-700">Active</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Product Details --}}
                    <div>
                        <h3 class="text-lg font-bold text-white mb-4">Product Details</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Description</label>
                                <textarea name="description" id="description" rows="4"
                                          class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Ingredients</label>
                                <textarea name="ingredients" id="ingredients" rows="3"
                                          class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">How to Use</label>
                                <textarea name="how_to_use" id="how_to_use" rows="3"
                                          class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Images --}}
            <div class="mt-8 pt-6 border-t border-slate-200">
                <h3 class="text-lg font-bold text-white mb-5">Product Images</h3>

                {{-- Primary Image --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Primary Image <span class="text-red-500">*</span></label>
                    <div class="flex items-start gap-5">
                        <div id="primaryPreviewWrap"
                             class="w-36 h-36 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 flex items-center justify-center overflow-hidden flex-shrink-0 cursor-pointer hover:border-blue-400 transition-colors"
                             onclick="document.getElementById('primary_image').click()">
                            <img id="primaryPreview" src="" alt="" class="hidden w-full h-full object-cover rounded-xl">
                            <div id="primaryPlaceholder" class="text-center text-slate-400">
                                <svg class="w-8 h-8 mx-auto mb-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3 9.75h.008v.008H3V9.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM21 7.5H3m18 0a.75.75 0 01.75.75v9a.75.75 0 01-.75.75H3a.75.75 0 01-.75-.75v-9A.75.75 0 013 7.5z"/></svg>
                                <p class="text-xs">Click to upload</p>
                            </div>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="primary_image" id="primary_image" accept="image/*" class="hidden" onchange="onPrimarySelected(this)">
                            <p class="text-xs text-slate-500 mb-2">This is the main image shown on product cards and at the top of the product page.</p>
                            <p class="text-xs text-slate-400">Accepted: JPG, PNG, GIF, WebP — Max 5MB</p>
                        </div>
                    </div>
                </div>

                {{-- Additional Images --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Additional Images <span class="text-slate-400 font-normal">(up to 4)</span></label>
                    <div id="additionalGrid" class="grid grid-cols-4 gap-3 mb-3">
                        {{-- Slots rendered by JS --}}
                    </div>
                    <input type="file" name="additional_images[]" id="additional_images" accept="image/*" multiple class="hidden" onchange="onAdditionalSelected(this)">
                    <input type="hidden" name="delete_image_ids" id="delete_image_ids" value="">
                    <p class="text-xs text-slate-400">These appear as thumbnails below the main image on the product page.</p>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-200">
                <a href="/admin/products" class="px-5 py-2.5 border border-white/15 text-slate-300 hover:bg-white/5 rounded-xl font-bold transition-all">
                    إلغاء
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-bold transition-all">
                    {{ isset($id) ? '💾 حفظ التعديلات' : '➕ إضافة المنتج' }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// ── Pricing ───────────────────────────────────────────
function recalcPrice() {
    const orig     = parseFloat(document.getElementById('original_price').value) || 0;
    const disc     = parseFloat(document.getElementById('discount').value) || 0;
    const priceEl  = document.getElementById('price');
    const badge    = document.getElementById('price-badge');

    if (orig <= 0) {
        priceEl.value = '';
        badge.classList.add('hidden');
        return;
    }

    const final = orig * (1 - disc / 100);
    priceEl.value = final.toFixed(2);

    if (disc > 0) {
        badge.textContent = `Save ${parseFloat((orig - final).toFixed(2))} EGP`;
        badge.classList.remove('hidden');
    } else {
        badge.classList.add('hidden');
    }
}

// ── State ────────────────────────────────────────────
let existingImages   = [];   // images already in DB {id, path, is_primary}
let newAdditional    = [];   // File objects queued for upload
let deleteIds        = [];   // image IDs to delete on save

// ── Boot ─────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    loadCategories();
    renderAdditionalGrid();

    const parts = window.location.pathname.split('/');
    const editIdx = parts.indexOf('edit');
    const productId = editIdx > 0 ? parts[editIdx - 1] : null;
    if (productId) {
        loadProduct(productId);
    }
});

async function loadCategories() {
    try {
        const response = await fetch('/api/categories');
        const result = await response.json();
        if (result.success) {
            const select = document.getElementById('category_id');
            // Clear all except the default placeholder
            while (select.options.length > 1) select.remove(1);
            result.data.forEach(cat => {
                const opt = document.createElement('option');
                opt.value = cat.id;
                opt.textContent = cat.name;
                select.appendChild(opt);
            });
        }
    } catch (e) {
        console.error('Error loading categories:', e);
    }
}

async function loadProduct(id) {
    try {
        const response = await fetch(`/api/products/${id}`);
        const result = await response.json();

        if (result.success) {
            const product = result.data;
            document.getElementById('name').value = product.name || '';
            document.getElementById('brand').value = product.brand || '';
            document.getElementById('category_id').value = product.category_id || '';
            document.getElementById('sku').value = product.sku || '';
            document.getElementById('original_price').value = product.original_price || product.price || '';
            document.getElementById('discount').value = product.discount || 0;
            document.getElementById('stock').value = product.stock || '';
            document.getElementById('description').value = product.description || '';
            document.getElementById('ingredients').value = product.ingredients || '';
            document.getElementById('how_to_use').value = product.how_to_use || '';
            document.getElementById('featured').checked = product.featured || false;
            document.getElementById('active').checked = product.active !== false;
            recalcPrice();

            // Load existing images
            if (product.images && product.images.length) {
                existingImages = product.images;
                const primary = product.images.find(i => i.is_primary);
                if (primary) {
                    showPrimaryPreview('/storage/' + primary.path);
                }
                renderAdditionalGrid();
            }
        }
    } catch (error) {
        console.error('Error loading product:', error);
    }
}

// ── Primary Image ─────────────────────────────────────
function onPrimarySelected(input) {
    if (!input.files.length) return;
    const url = URL.createObjectURL(input.files[0]);
    showPrimaryPreview(url);
}

function showPrimaryPreview(src) {
    const img = document.getElementById('primaryPreview');
    const placeholder = document.getElementById('primaryPlaceholder');
    img.src = src;
    img.classList.remove('hidden');
    placeholder.classList.add('hidden');
}

// ── Additional Images ─────────────────────────────────
function renderAdditionalGrid() {
    const grid = document.getElementById('additionalGrid');
    grid.innerHTML = '';

    const existingAdditional = existingImages.filter(i => !i.is_primary);
    const totalSlots = 4;

    // Render existing DB images
    existingAdditional.forEach(img => {
        const slot = createExistingSlot(img);
        grid.appendChild(slot);
    });

    // Render new (queued) images
    newAdditional.forEach((file, idx) => {
        const slot = createNewSlot(file, idx);
        grid.appendChild(slot);
    });

    // Render empty add-slots up to 4 total
    const filled = existingAdditional.length + newAdditional.length;
    for (let i = filled; i < totalSlots; i++) {
        const slot = createEmptySlot();
        grid.appendChild(slot);
    }
}

function createExistingSlot(img) {
    const div = document.createElement('div');
    div.className = 'relative w-full aspect-square rounded-xl overflow-hidden border-2 border-slate-200 bg-slate-50';
    div.innerHTML = `
        <img src="/storage/${img.path}" class="w-full h-full object-cover">
        <button type="button" onclick="deleteExistingImage(${img.id}, this)"
                class="absolute top-1 right-1 w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow transition-colors">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;
    return div;
}

function createNewSlot(file, idx) {
    const div = document.createElement('div');
    div.className = 'relative w-full aspect-square rounded-xl overflow-hidden border-2 border-blue-300 bg-slate-50';
    const url = URL.createObjectURL(file);
    div.innerHTML = `
        <img src="${url}" class="w-full h-full object-cover">
        <button type="button" onclick="deleteNewImage(${idx}, this)"
                class="absolute top-1 right-1 w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow transition-colors">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <span class="absolute bottom-1 left-1 bg-blue-500 text-white text-[9px] px-1.5 py-0.5 rounded font-medium">New</span>`;
    return div;
}

function createEmptySlot() {
    const div = document.createElement('div');
    div.className = 'w-full aspect-square rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 flex items-center justify-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition-colors';
    div.onclick = () => document.getElementById('additional_images').click();
    div.innerHTML = `<div class="text-center text-slate-300">
        <svg class="w-7 h-7 mx-auto mb-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        <p class="text-xs">Add</p>
    </div>`;
    return div;
}

function onAdditionalSelected(input) {
    const existingCount = existingImages.filter(i => !i.is_primary).length;
    const available = 4 - existingCount - newAdditional.length;
    const files = Array.from(input.files).slice(0, available);
    newAdditional.push(...files);
    input.value = ''; // reset so same file can be re-selected
    renderAdditionalGrid();
}

function deleteExistingImage(id, btn) {
    deleteIds.push(id);
    existingImages = existingImages.filter(i => i.id !== id);
    document.getElementById('delete_image_ids').value = deleteIds.join(',');
    renderAdditionalGrid();
}

function deleteNewImage(idx, btn) {
    newAdditional.splice(idx, 1);
    renderAdditionalGrid();
}

// Handle form submission
document.getElementById('productForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    // Append queued additional images
    newAdditional.forEach(file => formData.append('additional_images[]', file));
    const parts = window.location.pathname.split('/');
    const editIdx = parts.indexOf('edit');
    const productId = editIdx > 0 ? parts[editIdx - 1] : null;
    const isEdit = !!productId;

    const url = isEdit ? `/admin/products/${productId}` : '/admin/products/store';
    // Always POST — Laravel method spoofing (_method=PUT) handles the rest
    // PHP doesn't populate $_FILES on native PUT requests
    const method = 'POST';

    try {
        const response = await fetch(url, {
            method: method,
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            toast(result.message || (isEdit ? 'تم تحديث المنتج بنجاح' : 'تم إضافة المنتج بنجاح'), 'success');
            setTimeout(() => window.location.href = '/admin/products', 800);
        } else {
            showAlert(result.message || 'حدث خطأ، حاول مرة أخرى', 'error');
        }
    } catch (error) {
        showAlert('حدث خطأ في الاتصال', 'error');
    }
});
</script>
@endpush
@endsection
