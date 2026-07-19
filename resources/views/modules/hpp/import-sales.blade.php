@extends('layouts.executive')
@section('title', 'Import Penjualan | HPP')
@section('page-title', 'Import Data Penjualan')

@section('content')
<a href="{{ route('hpp.index') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
    BACK TO HPP
</a>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="bg-surface border executive-border p-8">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Import Penjualan</h3>
        <p class="text-body-sm text-on-surface-variant mb-6">
            Upload file Excel/CSV dengan data penjualan menu.<br>
            Sistem akan auto-cocokkan dengan database COGS & hitung HPP.
        </p>
        <form method="POST" action="{{ route('hpp.sales.import.process') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="form-label">File Excel/CSV</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="form-input">
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="form-label">Periode Bulan</label>
                    <select name="month" class="form-select">
                        @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ now()->month == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Tahun</label>
                    <select name="year" class="form-select">
                        @foreach(range(now()->year - 2, now()->year + 1) as $y)
                        <option value="{{ $y }}" {{ now()->year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-secondary w-full">Import & Hitung HPP</button>
        </form>
    </div>

    <div class="bg-surface border executive-border p-8">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-4">Format File</h3>
        <div class="space-y-4">
            <div>
                <h4 class="font-label-caps text-label-caps text-secondary mb-2">Format 2 Kolom</h4>
                <div class="bg-surface-container p-4 rounded text-xs font-mono">
                    <span class="text-on-surface-variant">Menu | Qty Terjual</span><br>
                    <span>ZARU SOBA | 200</span><br>
                    <span>MISO RAMEN | 150</span>
                </div>
            </div>
            <div>
                <h4 class="font-label-caps text-label-caps text-secondary mb-2">Format 1 Kolom</h4>
                <div class="bg-surface-container p-4 rounded text-xs font-mono">
                    <span>-ZARU SOBA 200</span><br>
                    <span>-MISO RAMEN 150</span>
                </div>
            </div>
            <div class="p-4 bg-surface-container rounded">
                <h4 class="font-label-caps text-label-caps text-secondary mb-2">Menu di Database COGS</h4>
                <div class="h-32 overflow-y-auto text-xs">
                    @forelse($recipes as $r)
                        <span class="inline-block bg-surface-variant px-2 py-0.5 rounded mr-1 mb-1">{{ $r }}</span>
                    @empty
                        <p class="text-on-surface-variant">Belum ada menu.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
