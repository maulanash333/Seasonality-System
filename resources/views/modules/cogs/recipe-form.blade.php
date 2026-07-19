@extends('layouts.executive')
@section('title', isset($recipe) ? 'Edit Menu | COGS' : 'Tambah Menu | COGS')
@section('page-title', isset($recipe) ? 'Edit Menu' : 'Tambah Menu')

@section('content')
<a href="{{ route('cogs.recipes') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
    BACK TO MENU
</a>

@if(session('success'))
<div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg mb-6 text-sm" style="background:#e8f8ef;border-color:#b8ebcc;color:#1a8a4a">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="bg-error/10 border border-error/20 text-error px-4 py-3 rounded-lg mb-6 text-sm" style="background:#fde8e8;border-color:#f5c6cb;color:#c0392b">
    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

{{-- Bagian Import Excel --}}
<div class="bg-surface border executive-border p-6 mb-8">
    <div class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[200px]">
            <label class="form-label">Import dari Excel/CSV</label>
            <p class="text-xs text-on-surface-variant mb-2">Upload file. Data akan tampil di tabel bawah.</p>
            <div class="flex gap-2 items-end">
                <input type="file" id="csvFileInput" accept=".csv,.xlsx,.xls" class="form-input" style="padding:6px 12px">
                <button type="button" onclick="uploadAndParse()" class="btn-secondary">Upload ke Tabel</button>
            </div>
            <span class="text-xs text-on-surface-variant ml-1" id="parseStatus"></span>
            <div class="mt-1 text-xs" id="parseDetail"></div>
        </div>
        <div class="text-xs text-on-surface-variant">
            <strong>Format:</strong><br>
            Nasi Goreng<br>
            -Nasi 200gr<br>
            -Telur 50gr
        </div>
    </div>
</div>

<datalist id="ingredientList">
    @foreach($ingredients as $ing)
    <option value="{{ $ing->name }}" data-id="{{ $ing->id }}" data-price="{{ $ing->price_per_gram }}">
    @endforeach
</datalist>

<form method="POST" action="{{ isset($recipe) ? route('cogs.recipes.update', $recipe) : route('cogs.recipes.store') }}" id="recipeForm">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-surface border executive-border p-6">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-4">Info Menu</h3>
            <div class="mb-4">
                <label class="form-label">Nama Menu</label>
                <input type="text" name="name" id="menuNameInput" class="form-input" value="{{ old('name', $recipe->name ?? '') }}" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Kategori</label>
                <select name="category" class="form-select">
                    <option value="">Pilih kategori</option>
                    @foreach(['Appetizer', 'Main Course', 'Dessert', 'Beverage', 'Lainnya'] as $cat)
                    <option value="{{ $cat }}" {{ (old('category', $recipe->category ?? '') == $cat) ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label">Target Food Cost %</label>
                <input type="number" name="target_fc" class="form-input" value="{{ old('target_fc', $recipe->target_fc ?? 30) }}" min="1" max="100" step="0.5" required oninput="calcTotals()">
            </div>
            <div>
                <label class="form-label">Catatan</label>
                <textarea name="notes" class="form-input" rows="2">{{ old('notes', $recipe->notes ?? '') }}</textarea>
            </div>
        </div>

        <div class="bg-surface border executive-border p-6">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-4">Ringkasan Biaya</h3>
            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b border-outline-variant">
                    <span class="text-sm text-on-surface-variant">Total Cost</span>
                    <span class="text-lg font-bold text-primary" id="totalCostDisplay">Rp0</span>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant">
                    <span class="text-sm text-on-surface-variant">Target Food Cost</span>
                    <span class="text-sm font-semibold" id="targetFcDisplay">{{ old('target_fc', $recipe->target_fc ?? 30) }}%</span>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant">
                    <span class="text-sm text-on-surface-variant">Actual Food Cost %</span>
                    <span class="text-sm font-semibold" id="fcDisplay">0%</span>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant">
                    <span class="text-sm text-on-surface-variant">Harga Jual <span class="text-xs text-on-surface-variant">(auto)</span></span>
                    <span class="text-lg font-bold" style="color:#9b59b6" id="proposedPriceDisplay">Rp0</span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-sm text-on-surface-variant">Margin</span>
                    <span class="text-lg font-bold" id="marginDisplay" style="color:#2ecc71">0%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-surface border executive-border p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-headline-sm text-headline-sm text-primary">Bahan-bahan</h3>
            <button type="button" onclick="addItem()" class="btn-secondary" style="padding:8px 16px;font-size:12px">+ Tambah Bahan</button>
        </div>

        <table class="w-full text-left" id="itemsTable">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase">Bahan</th>
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase">Harga/Gram</th>
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase text-right">Gramasi</th>
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase text-right">Cost</th>
                    <th class="p-3 w-16"></th>
                </tr>
            </thead>
            <tbody id="itemsBody">
                @if(isset($recipe) && $recipe->items->count() > 0)
                    @foreach($recipe->items as $i => $item)
                    <tr class="item-row border-b border-outline-variant">
                        <td class="p-2">
                            <div style="display:flex;gap:4px">
                                <input type="text" class="form-input ingredient-search" list="ingredientList" placeholder="Ketik nama bahan..." value="{{ $item->ingredient->name ?? '' }}" style="flex:1" oninput="onIngredientSearch(this)" autocomplete="off">
                                <input type="hidden" name="items[{{ $i }}][ingredient_id]" class="ingredient-id" value="{{ $item->ingredient_id }}">
                                <input type="hidden" class="ingredient-price" value="{{ $item->ingredient->price_per_gram ?? 0 }}">
                            </div>
                        </td>
                        <td class="p-2 text-sm text-on-surface-variant price-gram">Rp<span class="price-val">{{ number_format($item->ingredient->price_per_gram ?? 0, 2) }}</span></td>
                        <td class="p-2">
                            <input type="number" name="items[{{ $i }}][qty_grams]" class="form-input qty-input" value="{{ $item->qty_grams }}" step="any" min="0.01" required oninput="updateItemCost(this)">
                        </td>
                        <td class="p-2 text-sm text-right font-semibold item-cost-display">Rp{{ number_format($item->cost, 0, ',', '.') }}</td>
                        <td class="p-2 text-right"><button type="button" onclick="removeItem(this)" class="text-error hover:underline" style="background:none;border:none;cursor:pointer;font-size:18px">&times;</button></td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <p class="text-xs text-on-surface-variant mt-3" id="noItemsMsg">Belum ada bahan.</p>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('cogs.recipes') }}" class="btn-secondary" style="background:transparent;border:1px solid #c4c6cd;color:#1a1c1c">Batal</a>
        <button type="button" id="saveAllBtn" onclick="saveAllMenus()" class="btn-secondary" style="display:none;background:#1a8a4a">Simpan Semua Menu</button>
        <button type="submit" class="btn-secondary">{{ isset($recipe) ? 'Update Menu' : 'Simpan Menu' }}</button>
    </div>
</form>

<form method="POST" action="{{ route("cogs.recipes.save-all") }}" id="saveAllForm" style="display:none">
    @csrf
    <input type="hidden" name="data" id="saveAllData">
</form>

<script>
let itemIndex = {{ isset($recipe) ? $recipe->items->count() : 0 }};
const ingredients = @json($ingredients->map(fn($i) => ['id' => $i->id, 'name' => $i->name, 'price_per_gram' => (float)($i->price_per_gram ?? 0)]));
let parsedAllData = null;
const ingMap = {};
ingredients.forEach(i => { ingMap[i.name.toLowerCase()] = i; });

function onIngredientSearch(input) {
    const row = input.closest('tr');
    const val = input.value.trim().toLowerCase();
    const hiddenId = row.querySelector('.ingredient-id');
    const hiddenPrice = row.querySelector('.ingredient-price');
    const priceSpan = row.querySelector('.price-val');
    if (ingMap[val]) { hiddenId.value = ingMap[val].id; hiddenPrice.value = ingMap[val].price_per_gram; priceSpan.textContent = ingMap[val].price_per_gram.toFixed(2); }
    else { hiddenId.value = ''; hiddenPrice.value = '0'; priceSpan.textContent = '0.00'; }
    updateItemCost(input);
}

function addItem(ingredientId, qty) {
    const tbody = document.getElementById('itemsBody');
    const idx = itemIndex++;
    const options = ingredients.map(i => `<option value="${i.id}" data-price="${i.price_per_gram}">${i.name}</option>`).join('');
    const row = document.createElement('tr');
    row.className = 'item-row border-b border-outline-variant';
    row.innerHTML = `
        <td class="p-2">
            <div style="display:flex;gap:4px">
                <input type="text" class="form-input ingredient-search" list="ingredientList" placeholder="Ketik nama bahan..." style="flex:1" oninput="onIngredientSearch(this)" autocomplete="off">
                <input type="hidden" name="items[${idx}][ingredient_id]" class="ingredient-id" value="">
                <input type="hidden" class="ingredient-price" value="0">
            </div>
        </td>
        <td class="p-2 text-sm text-on-surface-variant price-gram">Rp<span class="price-val">0.00</span></td>
        <td class="p-2"><input type="number" name="items[${idx}][qty_grams]" class="form-input qty-input" step="any" min="0.01" required oninput="updateItemCost(this)"></td>
        <td class="p-2 text-sm text-right font-semibold item-cost-display">Rp0</td>
        <td class="p-2 text-right"><button type="button" onclick="removeItem(this)" class="text-error hover:underline" style="background:none;border:none;cursor:pointer;font-size:18px">&times;</button></td>
    `;
    tbody.appendChild(row);
    if (ingredientId && qty) {
        const ing = ingredients.find(i => i.id === ingredientId);
        if (ing) {
            row.querySelector('.ingredient-search').value = ing.name;
            row.querySelector('.ingredient-id').value = ing.id;
            row.querySelector('.ingredient-price').value = ing.price_per_gram;
        }
        row.querySelector('.qty-input').value = qty;
        updateItemCost(row.querySelector('.qty-input'));
    }
    document.getElementById('noItemsMsg').style.display = 'none';
}

function removeItem(btn) { btn.closest('tr').remove(); calcTotals(); }

function updateItemCost(el) {
    const row = el.closest('tr');
    const price = parseFloat(row.querySelector('.ingredient-price').value) || 0;
    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
    row.querySelector('.price-val').textContent = price.toFixed(2);
    row.querySelector('.item-cost-display').textContent = 'Rp' + (qty * price).toLocaleString('id-ID');
    calcTotals();
}

function calcTotals() {
    let total = 0;
    document.querySelectorAll('.item-cost-display').forEach(el => {
        total += parseFloat(el.textContent.replace(/[Rp.]/g, '').replace(/,/, '.')) || 0;
    });
    document.getElementById('totalCostDisplay').textContent = 'Rp' + total.toLocaleString('id-ID');
    const target = parseFloat(document.querySelector('input[name="target_fc"]').value) || 30;
    const proposed = target > 0 ? total / (target / 100) : 0;
    document.getElementById('proposedPriceDisplay').textContent = 'Rp' + proposed.toLocaleString('id-ID');
    const fc = proposed > 0 ? (total / proposed) * 100 : 0;
    document.getElementById('fcDisplay').textContent = fc.toFixed(1) + '%';
    if (proposed > 0) {
        const margin = ((proposed - total) / proposed) * 100;
        const el = document.getElementById('marginDisplay');
        el.textContent = margin.toFixed(1) + '%';
        el.style.color = margin >= 50 ? '#1a8a4a' : (margin >= 30 ? '#b7800f' : '#c0392b');
    }
}

function uploadAndParse() {
    const fi = document.getElementById('csvFileInput');
    const st = document.getElementById('parseStatus');
    const dt = document.getElementById('parseDetail');
    if (!fi.files || !fi.files[0]) { st.textContent = 'Pilih file dulu!'; st.style.color = '#c0392b'; return; }
    st.textContent = 'Uploading...'; st.style.color = '#43474c'; dt.innerHTML = '';
    const fd = new FormData(); fd.append('file', fi.files[0]); fd.append('_token', '{{ csrf_token() }}');
    fetch('{{ route("cogs.recipes.parse-csv") }}', { method: 'POST', credentials: 'same-origin', body: fd })
    .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
    .then(j => {
        if (!j.success) { st.textContent = 'Error: ' + (j.error||''); st.style.color = '#c0392b'; return; }
        parsedAllData = j.data;
        document.getElementById('itemsBody').innerHTML = '';
        let menuCount = 0, added = 0, missing = [], firstMenu = null;
        for (const [menu, items] of Object.entries(j.data)) {
            menuCount++;
            if (!firstMenu) firstMenu = menu;
            for (const it of items) {
                if (it.found && it.ingredient_id) { addItem(parseInt(it.ingredient_id), parseFloat(it.qty_grams)); added++; }
                else { missing.push(it.ingredient_name); }
            }
        }
        if (firstMenu) document.getElementById('menuNameInput').value = firstMenu;
        const totalMenus = Object.keys(j.data).length;
        st.textContent = added + ' bahan dari ' + totalMenus + ' menu' + (missing.length ? ' ('+missing.length+' unknown)' : '');
        st.style.color = added > 0 ? '#1a8a4a' : '#b7800f';
        if (missing.length > 0) dt.innerHTML = 'Tidak dikenal: ' + missing.join(', ');
        document.getElementById('saveAllBtn').style.display = totalMenus > 1 ? 'inline-flex' : 'none';
        calcTotals();
    })
    .catch(e => { st.textContent = 'Error: ' + e.message; st.style.color = '#c0392b'; });
}

function saveAllMenus() {
    if (!parsedAllData) return;
    document.getElementById('saveAllData').value = JSON.stringify(parsedAllData);
    document.getElementById('saveAllForm').submit();
}
</script>
@endsection
