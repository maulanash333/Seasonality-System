@extends('layouts.executive')
@section('title', 'Master Bahan | COGS')
@section('page-title', 'Master Bahan')

@section('content')
<a href="{{ route('cogs.index') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
    BACK TO COGS
</a>

@if(session('success'))
<div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg mb-6 text-sm" style="background:#e8f8ef;border-color:#b8ebcc;color:#1a8a4a">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="bg-error/10 border border-error/20 text-error px-4 py-3 rounded-lg mb-6 text-sm" style="background:#fde8e8;border-color:#f5c6cb;color:#c0392b">{{ session('error') }}</div>
@endif

<div class="flex justify-between items-center mb-6">
    <div>
        <h3 class="font-headline-sm text-headline-sm text-primary">Database Bahan</h3>
        <p class="text-body-sm text-on-surface-variant">Total {{ $ingredients->total() }} bahan</p>
    </div>
    <div class="flex gap-3 flex-wrap">
        <a href="{{ route('cogs.template') }}" class="btn-secondary text-sm" style="padding:8px 16px;font-size:12px">📥 Template</a>
        <a href="{{ route('cogs.import') }}" class="btn-secondary text-sm" style="padding:8px 16px;font-size:12px">📤 Import</a>
        <button onclick="document.getElementById('modalIngredient').style.display='flex'" class="btn-secondary">+ Tambah Bahan</button>
        @if($ingredients->total() > 0)
        <button onclick="confirmClearAll()" class="btn-secondary text-sm" style="padding:8px 16px;font-size:12px;border-color:#e74c3c;color:#e74c3c">🗑️ Hapus Semua</button>
        @endif
    </div>
</div>

<div class="bg-surface border executive-border overflow-hidden">
    @if($ingredients->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-outline-variant bg-surface-container-low">
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase">Nama</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase">Satuan</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Harga Dasar</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Loss%</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Yield%</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Harga/Gram</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @foreach($ingredients as $ing)
                <tr class="hover:bg-surface-container-low transition-colors">
                    <td class="p-4 text-sm font-medium text-primary">{{ $ing->name }}</td>
                    <td class="p-4 text-sm text-on-surface-variant">{{ $ing->unit }}</td>
                    <td class="p-4 text-sm text-right">Rp{{ number_format($ing->base_price, 0, ',', '.') }}</td>
                    <td class="p-4 text-sm text-right">{{ $ing->loss_percent }}%</td>
                    <td class="p-4 text-sm text-right">{{ $ing->yield_percent }}%</td>
                    <td class="p-4 text-sm text-right font-semibold">Rp{{ number_format($ing->price_per_gram, 2, ',', '.') }}</td>
                    <td class="p-4 text-right">
                        <button onclick='openEditIng(@json($ing))' class="text-primary font-label-caps text-xs hover:underline" style="background:none;border:none;cursor:pointer">Edit</button>
                        <form method="POST" action="{{ route('cogs.ingredients.destroy', $ing) }}" style="display:inline" onsubmit="return confirm('Hapus {{ $ing->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-error font-label-caps text-xs hover:underline ml-2" style="background:none;border:none;cursor:pointer;color:#c0392b">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="p-8 text-center">
        <p class="text-on-surface-variant mb-2">Belum ada data bahan.</p>
        <p class="text-sm text-on-surface-variant mb-4">Import dari Excel atau tambah manual.</p>
        <button onclick="document.getElementById('modalIngredient').style.display='flex'" class="btn-secondary">+ Tambah Bahan</button>
    </div>
    @endif
</div>

@if($ingredients->hasPages())
<div class="mt-4">{{ $ingredients->links() }}</div>
@endif

{{-- MODAL ADD/EDIT --}}
<div id="modalIngredient" class="fixed inset-0 z-50 hidden" style="background:rgba(0,0,0,0.5)" onclick="if(event.target===this)closeModal()">
    <div class="bg-surface max-w-lg mx-auto mt-20 rounded-xl p-8 border executive-border" style="box-shadow:0 20px 60px rgba(0,0,0,0.2)">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-headline-sm text-headline-sm text-primary" id="modalTitle">Tambah Bahan</h3>
            <button onclick="closeModal()" class="text-on-surface-variant hover:text-primary" style="background:none;border:none;cursor:pointer;font-size:22px">&times;</button>
        </div>
        <form method="POST" action="{{ route('cogs.ingredients.store') }}" id="formIngredient">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="id" id="ingId" value="">
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="form-label">Nama Bahan</label>
                    <input type="text" name="name" id="ingName" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Satuan</label>
                    <select name="unit" id="ingUnit" class="form-select">
                        <option value="kg">Kg</option>
                        <option value="liter">Liter</option>
                        <option value="gram">Gram</option>
                        <option value="ml">Ml</option>
                        <option value="butir">Butir</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Harga Dasar</label>
                    <input type="number" name="base_price" id="ingPrice" class="form-input" step="50" min="0" required>
                </div>
                <div>
                    <label class="form-label">Cost Loss %</label>
                    <input type="number" name="loss_percent" id="ingLoss" class="form-input" step="0.1" min="0" max="99.99" value="0" required>
                </div>
                <div class="col-span-2">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="notes" id="ingNotes" class="form-input">
                </div>
            </div>
            <div class="mt-6 flex gap-3 justify-end">
                <button type="button" onclick="closeModal()" class="btn-secondary" style="background:transparent;border:1px solid #c4c6cd;color:#1a1c1c">Batal</button>
                <button type="submit" class="btn-secondary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<form id="formClearAll" method="POST" action="{{ route('cogs.clear-all') }}" style="display:none">
    @csrf
</form>

<script>
function confirmClearAll() {
    if (confirm('⚠️ PERINGATAN: Semua data bahan, menu/resep, dan item terkait akan dihapus permanen!\n\nLanjutkan?')) {
        if (confirm('KONFIRMASI LAGI: Yakin ingin hapus SEMUA data?')) {
            document.getElementById('formClearAll').submit();
        }
    }
}
function openEditIng(ing) {
    document.getElementById('modalTitle').textContent = 'Edit Bahan';
    document.getElementById('formIngredient').action = '{{ url("cogs/ingredients") }}/' + ing.id;
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('ingId').value = ing.id;
    document.getElementById('ingName').value = ing.name;
    document.getElementById('ingUnit').value = ing.unit;
    document.getElementById('ingPrice').value = ing.base_price;
    document.getElementById('ingLoss').value = ing.loss_percent;
    document.getElementById('ingNotes').value = ing.notes || '';
    document.getElementById('modalIngredient').style.display = 'flex';
}
function closeModal() {
    document.getElementById('modalIngredient').style.display = 'none';
    document.getElementById('modalTitle').textContent = 'Tambah Bahan';
    document.getElementById('formIngredient').action = '{{ route("cogs.ingredients.store") }}';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('ingId').value = '';
    document.getElementById('ingName').value = '';
    document.getElementById('ingPrice').value = '';
    document.getElementById('ingLoss').value = '0';
    document.getElementById('ingNotes').value = '';
}
</script>
@endsection
