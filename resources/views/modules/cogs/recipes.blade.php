@extends('layouts.executive')
@section('title', 'Menu / Recipe | COGS')
@section('page-title', 'Menu / Recipe')

@section('content')
<a href="{{ route('cogs.index') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
    BACK TO COGS
</a>

@if(session('success'))
<div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg mb-6 text-sm" style="background:#e8f8ef;border-color:#b8ebcc;color:#1a8a4a">{{ session('success') }}</div>
@endif

<div class="flex justify-between items-center mb-6">
    <div>
        <h3 class="font-headline-sm text-headline-sm text-primary">Menu / Recipe</h3>
        <p class="text-body-sm text-on-surface-variant">Total {{ $recipes->total() }} menu</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('cogs.recipes.import') }}" class="btn-secondary" style="background:transparent;color:#172839;border:1px solid #172839;">
            Import Excel
        </a>
        <a href="{{ route('cogs.recipes.create') }}" class="btn-secondary">+ Tambah Menu</a>
    </div>
</div>

<div class="bg-surface border executive-border overflow-hidden">
    @if($recipes->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-outline-variant bg-surface-container-low">
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase">Menu</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase">Kategori</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Bahan</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Total Cost</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Harga Jual</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Margin</th>
                    <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @foreach($recipes as $r)
                <tr class="hover:bg-surface-container-low transition-colors">
                    <td class="p-4 text-sm font-medium text-primary">{{ $r->name }}</td>
                    <td class="p-4 text-sm text-on-surface-variant">{{ $r->category ?? '-' }}</td>
                    <td class="p-4 text-sm text-right">{{ $r->items_count }}</td>
                    <td class="p-4 text-sm text-right">Rp{{ number_format($r->total_cost, 0, ',', '.') }}</td>
                    <td class="p-4 text-sm text-right">Rp{{ number_format($r->selling_price, 0, ',', '.') }}</td>
                    <td class="p-4 text-right">
                        <span class="font-label-caps text-xs px-2 py-1" style="background:{{ $r->margin_percent >= 50 ? '#e8f8ef' : ($r->margin_percent >= 30 ? '#fef5e6' : '#fde8e8') }};color:{{ $r->margin_percent >= 50 ? '#1a8a4a' : ($r->margin_percent >= 30 ? '#b7800f' : '#c0392b') }}">
                            {{ number_format($r->margin_percent, 1) }}%
                        </span>
                    </td>
                    <td class="p-4 text-right">
                        <a href="{{ route('cogs.recipes.show', $r) }}" class="text-primary font-label-caps text-xs hover:underline">Detail</a>
                        <a href="{{ route('cogs.recipes.edit', $r) }}" class="text-primary font-label-caps text-xs hover:underline ml-2">Edit</a>
                        <form method="POST" action="{{ route('cogs.recipes.destroy', $r) }}" style="display:inline" onsubmit="return confirm('Hapus {{ $r->name }}?')">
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
        <p class="text-on-surface-variant mb-4">Belum ada menu. Tambah menu setelah mengisi master bahan.</p>
        <a href="{{ route('cogs.recipes.create') }}" class="btn-secondary inline-block">+ Tambah Menu</a>
    </div>
    @endif
</div>
@if($recipes->hasPages())<div class="mt-4">{{ $recipes->links() }}</div>@endif
@endsection
