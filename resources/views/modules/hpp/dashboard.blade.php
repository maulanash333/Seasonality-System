@extends('layouts.executive')
@section('title', 'HPP | Seasonality System')
@section('page-title', 'HPP Dashboard')

@section('content')
<a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-6 font-label-caps text-label-caps tracking-wider">
    <span class="material-symbols-outlined text-sm">arrow_back</span> BACK TO HUB
</a>

@if(session('success'))
<div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg mb-6 text-sm" style="background:#e8f8ef;border-color:#b8ebcc;color:#1a8a4a">{{ session('success') }}</div>
@endif

{{-- Period Selector --}}
<form method="GET" class="flex items-center gap-4 mb-8 bg-surface border executive-border p-4">
    <div class="flex items-center gap-2">
        <label class="form-label mb-0">Bulan</label>
        <select name="month" class="form-select w-auto">
            @foreach(range(1,12) as $m)
            <option value="{{ $m }}" {{ ($month ?? now()->month) == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-center gap-2">
        <label class="form-label mb-0">Tahun</label>
        <select name="year" class="form-select w-auto">
            @foreach(range(now()->year - 2, now()->year + 1) as $y)
            <option value="{{ $y }}" {{ ($year ?? now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn-secondary" style="padding:8px 20px">Tampilkan</button>
</form>

{{-- Stats --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar bg-primary"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Bahan Baku</p>
        <p class="font-display-lg text-2xl text-primary font-bold">Rp{{ number_format($report->total_raw_material ?? $cogsTotal, 0, ',', '.') }}</p>
        <p class="text-xs text-on-surface-variant mt-1">Dari COGS</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar" style="background:#2ecc71"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Tenaga Kerja</p>
        <p class="font-display-lg text-2xl font-bold" style="color:#2ecc71">Rp{{ number_format($report->total_labor ?? 0, 0, ',', '.') }}</p>
        <p class="text-xs text-on-surface-variant mt-1">{{ $employees }} karyawan</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar" style="background:#f39c12"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Overhead</p>
        <p class="font-display-lg text-2xl font-bold" style="color:#f39c12">Rp{{ number_format($report->total_overhead ?? 0, 0, ',', '.') }}</p>
        <p class="text-xs text-on-surface-variant mt-1">{{ $categories }} kategori</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar" style="background:#9b59b6"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Total HPP</p>
        <p class="font-display-lg text-2xl font-bold" style="color:#9b59b6">Rp{{ number_format($report->total_hpp ?? 0, 0, ',', '.') }}</p>
        <p class="text-xs text-on-surface-variant mt-1">HPP/Menu: Rp{{ number_format($report->hpp_per_menu ?? 0, 0, ',', '.') }}</p>
    </div>
</div>

{{-- Quick Actions --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <a href="{{ route('hpp.employees') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <span class="material-symbols-outlined text-3xl text-primary-container mb-4">badge</span>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Tenaga Kerja</h3>
        <p class="text-body-sm text-on-surface-variant">Input gaji & import Excel</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:ml-2 transition-all">KELOLA →</span>
    </a>
    <a href="{{ route('hpp.overhead') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <span class="material-symbols-outlined text-3xl text-primary-container mb-4">receipt_long</span>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Overhead</h3>
        <p class="text-body-sm text-on-surface-variant">Sewa, listrik, maintenance, dll</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:ml-2 transition-all">KELOLA →</span>
    </a>
    <a href="{{ route('hpp.categories') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <span class="material-symbols-outlined text-3xl text-primary-container mb-4">category</span>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Kategori Biaya</h3>
        <p class="text-body-sm text-on-surface-variant">Sewa, listrik, marketing, dll</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:ml-2 transition-all">KELOLA →</span>
    </a>
    <a href="{{ route("hpp.sales.import") }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Import Penjualan</h3>
        <p class="text-body-sm text-on-surface-variant">Upload data penjualan menu + auto hitung HPP</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:ml-2 transition-all">IMPORT &rarr;</span>
    </a>
    <form method="POST" action="{{ route('hpp.generate-report') }}" class="bg-surface border executive-border p-6 hover-card transition-all duration-300 group">
        @csrf
        <input type="hidden" name="year" value="{{ $year }}">
        <input type="hidden" name="month" value="{{ $month }}">
        <span class="material-symbols-outlined text-3xl text-primary-container mb-4">summarize</span>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Generate Laporan</h3>
        <p class="text-body-sm text-on-surface-variant mb-3">Hitung HPP periode {{ $month }}/{{ $year }}</p>
        <div class="mb-3">
            <input type="number" name="total_menus_sold" class="form-input" placeholder="Total menu terjual" min="0" required>
        </div>
        <button type="submit" class="btn-secondary w-full text-center" style="padding:8px">Generate →</button>
    </form>
</div>

{{-- Report Details --}}
@if($report)
<div class="bg-surface border executive-border p-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-headline-sm text-headline-sm text-primary">Laporan HPP {{ $month }}/{{ $year }}</h3>
        <div class="flex gap-2">
            <a href="{{ route("hpp.export") }}" class="btn-secondary" style="padding:8px 16px;font-size:12px">Export</a>
            <form method="POST" action="{{ route("hpp.delete-report") }}" onsubmit="return confirm('Hapus laporan {{ $month }}/{{ $year }}?')" style="display:inline">
                @csrf
                <input type="hidden" name="year" value="{{ $year }}">
                <input type="hidden" name="month" value="{{ $month }}">
                <button type="submit" class="btn-secondary" style="padding:8px 16px;font-size:12px;background:#c0392b">Hapus</button>
            </form>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase">Komponen</th>
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase text-right">Jumlah</th>
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase text-right">% terhadap Total</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-outline-variant"><td class="p-3 text-sm">Bahan Baku</td><td class="p-3 text-sm text-right">Rp{{ number_format($report->total_raw_material, 0, ',', '.') }}</td><td class="p-3 text-sm text-right">{{ $report->total_hpp > 0 ? round(($report->total_raw_material / $report->total_hpp) * 100, 1) : 0 }}%</td></tr>
                <tr class="border-b border-outline-variant"><td class="p-3 text-sm">Tenaga Kerja</td><td class="p-3 text-sm text-right">Rp{{ number_format($report->total_labor, 0, ',', '.') }}</td><td class="p-3 text-sm text-right">{{ $report->total_hpp > 0 ? round(($report->total_labor / $report->total_hpp) * 100, 1) : 0 }}%</td></tr>
                <tr class="border-b border-outline-variant"><td class="p-3 text-sm">Overhead</td><td class="p-3 text-sm text-right">Rp{{ number_format($report->total_overhead, 0, ',', '.') }}</td><td class="p-3 text-sm text-right">{{ $report->total_hpp > 0 ? round(($report->total_overhead / $report->total_hpp) * 100, 1) : 0 }}%</td></tr>
                <tr class="font-bold text-primary"><td class="p-3 text-sm">Total HPP</td><td class="p-3 text-sm text-right">Rp{{ number_format($report->total_hpp, 0, ',', '.') }}</td><td class="p-3 text-sm text-right">100%</td></tr>
                <tr class="border-t-2 border-outline-variant"><td class="p-3 text-sm" style="color:#9b59b6">HPP per Menu</td><td class="p-3 text-sm text-right" style="color:#9b59b6">Rp{{ number_format($report->hpp_per_menu, 0, ',', '.') }}</td><td class="p-3 text-sm text-right">—</td></tr>
                <tr><td class="p-3 text-sm text-on-surface-variant">Jumlah Menu Terjual</td><td class="p-3 text-sm text-right">{{ $report->total_menus_sold }}</td><td></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
