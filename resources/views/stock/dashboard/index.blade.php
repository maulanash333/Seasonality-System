@extends('layouts.executive')

@section('title', 'Stock Opname | Seasonality System')
@section('page-title', 'Stock Opname')

@section('content')
{{-- Back --}}
<a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-6 font-label-caps text-label-caps tracking-wider">
    <span class="material-symbols-outlined text-sm">arrow_back</span> BACK TO HUB
</a>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar bg-primary"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Total Items</p>
        <p class="font-display-lg text-4xl text-primary font-bold">{{ $totalItems }}</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar bg-primary"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Hari Ini</p>
        <p class="font-display-lg text-4xl text-primary font-bold">{{ $todayTransactions }}</p>
        <p class="text-xs text-on-surface-variant mt-1">Total: {{ number_format($todayTotalQty, 0, ',', '.') }} unit</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar bg-primary"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Low Stock</p>
        <p class="font-display-lg text-4xl text-primary font-bold">{{ $lowStockCount }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('stock.out-stock.index') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <span class="material-symbols-outlined text-3xl text-primary-container mb-4">output</span>
        <h3 class="font-headline-md text-headline-md text-primary mb-2">Out Stock</h3>
        <p class="text-body-sm text-on-surface-variant mb-4">Catat pemakaian stok barang harian</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:gap-4 transition-all">BUKA →</span>
    </a>
    <a href="{{ route('stock.general-stock.index') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <span class="material-symbols-outlined text-3xl text-primary-container mb-4">inventory</span>
        <h3 class="font-headline-md text-headline-md text-primary mb-2">General Stock</h3>
        <p class="text-body-sm text-on-surface-variant mb-4">Lihat dan cari data stok barang</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:gap-4 transition-all">BUKA →</span>
    </a>
    <a href="{{ route('stock.analytics.index') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <span class="material-symbols-outlined text-3xl text-primary-container mb-4">analytics</span>
        <h3 class="font-headline-md text-headline-md text-primary mb-2">Analytics</h3>
        <p class="text-body-sm text-on-surface-variant mb-4">Statistik dan tren pemakaian stok</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:gap-4 transition-all">BUKA →</span>
    </a>
    <a href="{{ route('stock.data.import') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <span class="material-symbols-outlined text-3xl text-primary-container mb-4">upload_file</span>
        <h3 class="font-headline-md text-headline-md text-primary mb-2">Import / Export</h3>
        <p class="text-body-sm text-on-surface-variant mb-4">Upload data stok dari Excel atau export</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:gap-4 transition-all">BUKA →</span>
    </a>
</div>
@endsection
