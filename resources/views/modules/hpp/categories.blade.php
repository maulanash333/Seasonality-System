@extends('layouts.executive')
@section('title', 'Kategori Biaya | HPP')
@section('page-title', 'Kategori Biaya')

@section('content')
<a href="{{ route('hpp.index') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
    <span class="material-symbols-outlined text-sm">arrow_back</span> BACK TO HPP
</a>

@if(session('success'))<div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg mb-6 text-sm" style="background:#e8f8ef;border-color:#b8ebcc;color:#1a8a4a">{{ session('success') }}</div>@endif

<div class="flex justify-between items-center mb-6">
    <h3 class="font-headline-sm text-headline-sm text-primary">Kategori Biaya Overhead</h3>
    <button onclick="document.getElementById('modalCategory').style.display='flex'" class="btn-secondary">+ Tambah Kategori</button>
</div>

<div class="bg-surface border executive-border overflow-hidden">
    @if($categories->count() > 0)
    <table class="w-full text-left">
        <thead><tr class="border-b border-outline-variant bg-surface-container-low"><th class="p-4 font-label-caps text-xs text-secondary uppercase">Nama</th><th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Aksi</th></tr></thead>
        <tbody class="divide-y divide-outline-variant">
            @foreach($categories as $c)
            <tr class="hover:bg-surface-container-low transition-colors">
                <td class="p-4 text-sm text-primary">{{ $c->name }}</td>
                <td class="p-4 text-right">
                    <form method="POST" action="{{ route('hpp.categories.destroy', $c) }}" onsubmit="return confirm('Hapus {{ $c->name }}?')">@csrf @method('DELETE')<button type="submit" class="text-error font-label-caps text-xs hover:underline" style="background:none;border:none;cursor:pointer;color:#c0392b">Hapus</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="p-8 text-center"><p class="text-on-surface-variant">Belum ada kategori. Tambah kategori seperti: Sewa, Listrik, Air, Gas, Maintenance, Marketing, dll.</p></div>
    @endif
</div>

<div id="modalCategory" class="fixed inset-0 z-50 hidden" style="background:rgba(0,0,0,0.5)" onclick="if(event.target===this)this.style.display='none'">
    <div class="bg-surface max-w-md mx-auto mt-20 rounded-xl p-8 border executive-border">
        <div class="flex justify-between items-center mb-6"><h3 class="font-headline-sm text-headline-sm text-primary">Tambah Kategori</h3><button onclick="document.getElementById('modalCategory').style.display='none'" style="background:none;border:none;cursor:pointer;font-size:22px">&times;</button></div>
        <form method="POST" action="{{ route('hpp.categories.store') }}">@csrf
            <div class="mb-4"><label class="form-label">Nama Kategori</label><input type="text" name="name" class="form-input" required placeholder="Contoh: Sewa Gedung, Listrik, Marketing"></div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalCategory').style.display='none'" class="btn-secondary" style="background:transparent;border:1px solid #c4c6cd;color:#1a1c1c">Batal</button>
                <button type="submit" class="btn-secondary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
