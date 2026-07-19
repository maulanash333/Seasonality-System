@extends('layouts.executive')
@section('title', 'COGS | Seasonality System')
@section('page-title', 'COGS')

@section('content')
<a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-6 font-label-caps text-label-caps tracking-wider">
    BACK TO HUB
</a>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar bg-primary"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Total Bahan</p>
        <p class="font-display-lg text-3xl text-primary font-bold">{{ $stats['total_ingredients'] }}</p>
        <a href="{{ route('cogs.ingredients') }}" class="text-xs text-primary mt-2 inline-block hover:underline">Kelola →</a>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar bg-success" style="background:#2ecc71"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Total Menu</p>
        <p class="font-display-lg text-3xl font-bold" style="color:#2ecc71">{{ $stats['total_recipes'] }}</p>
        <a href="{{ route('cogs.recipes') }}" class="text-xs text-primary mt-2 inline-block hover:underline">Kelola →</a>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar" style="background:#3498db"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Rata-rata Margin</p>
        <p class="font-display-lg text-3xl font-bold" style="color:#3498db">{{ number_format($stats['avg_margin'], 1) }}%</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('cogs.ingredients') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Master Bahan</h3>
        <p class="text-body-sm text-on-surface-variant mb-4">Kelola database harga bahan + cost loss %</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:ml-2 transition-all">KELOLA →</span>
    </a>
    <a href="{{ route('cogs.recipes') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Recipe / Menu</h3>
        <p class="text-body-sm text-on-surface-variant mb-4">Buat menu, input bahan + gramasi, hitung margin</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:ml-2 transition-all">KELOLA →</span>
    </a>
    <a href="{{ route('cogs.import') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Import Bahan</h3>
        <p class="text-body-sm text-on-surface-variant mb-4">Upload database harga + loss % dari Excel</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:ml-2 transition-all">IMPORT →</span>
    </a>
    <a href="{{ route('cogs.export') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Export Data</h3>
        <p class="text-body-sm text-on-surface-variant mb-4">Download data bahan COGS ke CSV</p>
        <span class="font-label-caps text-primary text-sm tracking-wider group-hover:ml-2 transition-all">EXPORT →</span>
    </a>
</div>

@if($recipes->count() > 0)
<div class="mt-8 bg-surface border executive-border p-6">
    <h3 class="font-headline-sm text-headline-sm text-primary mb-4">Daftar Menu & Margin</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="py-3 font-label-caps text-xs text-secondary uppercase">Menu</th>
                    <th class="py-3 font-label-caps text-xs text-secondary uppercase">Kategori</th>
                    <th class="py-3 font-label-caps text-xs text-secondary uppercase text-right">Total Cost</th>
                    <th class="py-3 font-label-caps text-xs text-secondary uppercase text-right">Harga Jual</th>
                    <th class="py-3 font-label-caps text-xs text-secondary uppercase text-right">Margin</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recipes as $r)
                <tr class="border-b border-outline-variant hover:bg-surface-container-low transition-colors">
                    <td class="py-3 text-sm font-medium text-primary">{{ $r->name }}</td>
                    <td class="py-3 text-sm text-on-surface-variant">{{ $r->category ?? '-' }}</td>
                    <td class="py-3 text-sm text-right">Rp{{ number_format($r->total_cost, 0, ',', '.') }}</td>
                    <td class="py-3 text-sm text-right">Rp{{ number_format($r->selling_price, 0, ',', '.') }}</td>
                    <td class="py-3 text-right">
                        <span class="font-label-caps text-xs px-2 py-1 {{ $r->margin_percent >= 50 ? 'text-success' : ($r->margin_percent >= 30 ? 'text-warning' : 'text-error') }}"
                              style="background:{{ $r->margin_percent >= 50 ? '#e8f8ef' : ($r->margin_percent >= 30 ? '#fef5e6' : '#fde8e8') }};color:{{ $r->margin_percent >= 50 ? '#1a8a4a' : ($r->margin_percent >= 30 ? '#b7800f' : '#c0392b') }}">
                            {{ number_format($r->margin_percent, 1) }}%
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
