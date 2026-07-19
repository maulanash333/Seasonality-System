@extends('layouts.executive')
@section('title', 'Import Menu | COGS')
@section('page-title', 'Import Menu via Excel')

@section('content')
<a href="{{ route('cogs.recipes') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
    BACK TO MENU
</a>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="bg-surface border executive-border p-8">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Import Menu / Resep</h3>
        <p class="text-body-sm text-on-surface-variant mb-6">
            Upload file Excel/CSV dengan format bebas (1 kolom).<br>
            Sistem otomatis baca menu & bahan + hitung COGS.
        </p>
        <form method="POST" action="{{ route('cogs.import-file-direct') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="form-label">File Excel/CSV</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="form-input">
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="form-label">Kategori Menu</label>
                    <select name="category" class="form-select">
                        <option value="appetizer">Appetizer</option>
                        <option value="main" selected>Main Course</option>
                        <option value="dessert">Dessert</option>
                        <option value="beverage">Beverage</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Target Food Cost (%)</label>
                    <input type="number" name="target_fc" class="form-input" value="30" min="1" max="100">
                </div>
            </div>
            <button type="submit" class="btn-secondary w-full">Import Menu Sekarang</button>
        </form>

        @if(session('error'))
        <div class="mt-4 p-4 bg-error-container text-on-error-container rounded">
            {{ session('error') }}
        </div>
        @endif
    </div>

    <div class="bg-surface border executive-border p-8">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-4">Format File</h3>

        <div class="space-y-4">
            <div>
                <h4 class="font-label-caps text-label-caps text-secondary mb-2">Format 1 Baris/Kolom (CSV/Excel kolom A)</h4>
                <div class="bg-surface-container p-4 rounded text-xs font-mono">
                    <span class="text-primary font-bold">Nasi Goreng</span><br>
                    <span class="text-secondary">-Nasi 200gr</span><br>
                    <span class="text-secondary">-Telur 50gr</span><br>
                    <span class="text-secondary">-Minyak Goreng 20ml</span><br>
                    <span class="text-secondary">-Kecap Manis 10ml</span><br>
                    <br>
                    <span class="text-primary font-bold">Rendang Daging</span><br>
                    <span class="text-secondary">-Daging Sapi 150gr</span><br>
                    <span class="text-secondary">-Santan 100ml</span><br>
                    <span class="text-secondary">-Bawang Merah 20gr</span>
                </div>
            </div>

            <div>
                <h4 class="font-label-caps text-label-caps text-secondary mb-2">Format Alternatif (3 Kolom)</h4>
                <div class="bg-surface-container p-4 rounded text-xs font-mono">
                    <span class="text-on-surface-variant">Menu | Bahan | Gramasi</span><br>
                    <span>Nasi Goreng | Beras | 200</span><br>
                    <span>Rendang | Daging Sapi | 150</span>
                </div>
            </div>

            <div>
                <h4 class="font-label-caps text-label-caps text-secondary mb-2">Aturan</h4>
                <ul class="text-body-sm text-on-surface-variant space-y-1 list-disc pl-4">
                    <li><strong>Nama menu</strong> = baris tanpa tanda strip</li>
                    <li><strong>Bahan</strong> = baris diawali <code class="text-primary">-</code> diikuti nama + jumlah + satuan</li>
                    <li><strong>Satuan</strong> otomatis: gr, ml, kg (x1000), liter (x1000)</li>
                    <li>Baris kosong = pemisah antar menu</li>
                    <li>Menu yang sudah ada akan <strong>diupdate</strong></li>
                </ul>
            </div>

            <div class="p-4 bg-surface-container rounded">
                <h4 class="font-label-caps text-label-caps text-secondary mb-2">Database Bahan Aktif</h4>
                <div class="h-32 overflow-y-auto text-xs">
                    @forelse($ingredients as $ing)
                        <span class="inline-block bg-surface-variant px-2 py-0.5 rounded mr-1 mb-1">{{ $ing }}</span>
                    @empty
                        <p class="text-on-surface-variant">Belum ada bahan. Import bahan dulu ya.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
