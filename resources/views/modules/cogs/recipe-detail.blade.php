@extends('layouts.executive')
@section('title', $recipe->name . ' | COGS')
@section('page-title', $recipe->name)

@section('content')
<a href="{{ route('cogs.recipes') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
    BACK TO MENU
</a>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar bg-primary"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Total Cost</p>
        <p class="font-display-lg text-2xl text-primary font-bold">Rp{{ number_format($recipe->total_cost, 0, ',', '.') }}</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar" style="background:#2ecc71"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Harga Jual / Margin</p>
        <p class="font-display-lg text-2xl font-bold" style="color:#2ecc71">Rp{{ number_format($recipe->selling_price, 0, ',', '.') }}</p>
        <p class="text-xs mt-1" style="color:{{ $recipe->margin_percent >= 50 ? '#1a8a4a' : ($recipe->margin_percent >= 30 ? '#b7800f' : '#c0392b') }}">Margin: {{ number_format($recipe->margin_percent, 1) }}%</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar" style="background:#3498db"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Food Cost %</p>
        <p class="font-display-lg text-2xl font-bold" style="color:#3498db">{{ number_format($recipe->food_cost_percent, 1) }}%</p>
        <p class="text-xs text-on-surface-variant mt-1">Target: {{ number_format($recipe->target_fc, 1) }}%</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar" style="background:#9b59b6"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Proposed Price</p>
        <p class="font-display-lg text-2xl font-bold" style="color:#9b59b6">Rp{{ number_format($recipe->proposed_price, 0, ',', '.') }}</p>
        <p class="text-xs text-on-surface-variant mt-1">Berdasar target FC {{ number_format($recipe->target_fc, 1) }}%</p>
    </div>
</div>

<div class="bg-surface border executive-border p-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-headline-sm text-headline-sm text-primary">Bahan-bahan</h3>
        <a href="{{ route('cogs.recipes.edit', $recipe) }}" class="btn-secondary" style="padding:8px 16px;font-size:12px">Edit Menu</a>
    </div>
    @if($recipe->items->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase">Bahan</th>
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase">Satuan</th>
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase text-right">Harga/Gram</th>
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase text-right">Gramasi</th>
                    <th class="p-3 font-label-caps text-xs text-secondary uppercase text-right">Cost</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @foreach($recipe->items as $item)
                <tr class="hover:bg-surface-container-low transition-colors">
                    <td class="p-3 text-sm font-medium text-primary">{{ $item->ingredient->name }}</td>
                    <td class="p-3 text-sm text-on-surface-variant">{{ $item->ingredient->unit }}</td>
                    <td class="p-3 text-sm text-right">Rp{{ number_format($item->ingredient->price_per_gram, 2, ',', '.') }}</td>
                    <td class="p-3 text-sm text-right">{{ $item->qty_grams }}</td>
                    <td class="p-3 text-sm text-right font-semibold">Rp{{ number_format($item->cost, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-outline-variant font-bold">
                    <td colspan="3" class="p-3 text-sm text-primary">Total Cost</td>
                    <td class="p-3 text-sm"></td>
                    <td class="p-3 text-sm text-right text-primary">Rp{{ number_format($recipe->total_cost, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
    @else
    <p class="text-on-surface-variant text-sm">Belum ada bahan dalam menu ini.</p>
    @endif
</div>
@endsection
