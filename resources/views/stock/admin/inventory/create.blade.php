@extends("layouts.executive")
    @section("title", "Inventory | Stock Opname")
@section("page-title", "Inventory")
@section("content")

    <div class="page-header">
        <div>
            <h1>Tambah Item Baru</h1>
            <p class="subtitle">Lengkapi data item inventory</p>
        </div>
    </div>

    <div class="card" style="max-width:500px;">
        <form method="POST" action="{{ route('stock.admin.inventory.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" required />
                @error('name') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Tipe Stock</label>
                <select name="type" class="form-select" required>
                    @foreach(['Wet Stock', 'Dry Stock', 'Karung/Ball', 'Others'] as $t)
                    <option value="{{ $t }}" {{ old('type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
                @error('type') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Sub Kategori <span style="font-weight:400; text-transform:none; color:#aaa;">(opsional)</span></label>
                <input type="text" name="sub_category" class="form-input" value="{{ old('sub_category') }}" placeholder="Contoh: Vegetable, Protein, Minyak&Sauce" />
                @error('sub_category') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah Stok</label>
                <input type="number" name="qty" class="form-input" value="{{ old('qty', '0') }}" min="0" step="0.1" required />
                @error('qty') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Satuan</label>
                <select name="unit" class="form-select" required>
                    @foreach(['kg','gram','liter','ekor','pcs','ball','karung','kaleng'] as $u)
                    <option value="{{ $u }}" {{ old('unit','kg') == $u ? 'selected' : '' }}>{{ $u }}</option>
                    @endforeach
                </select>
                @error('unit') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Minimal Stok</label>
                <input type="number" name="low_at" class="form-input" value="{{ old('low_at', '1') }}" min="0" step="1" required />
                @error('low_at') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div style="display:flex; gap:8px; margin-top:8px;">
                <a href="{{ route('stock.admin.inventory.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary" style="width:auto; flex:1;">Simpan</button>
            </div>
        </form>
    </div>
@endsection
