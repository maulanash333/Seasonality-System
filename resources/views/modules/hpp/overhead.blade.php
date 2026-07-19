@extends('layouts.executive')
@section('title', 'Overhead | HPP')
@section('page-title', 'Biaya Overhead')

@section('content')
<a href="{{ route('hpp.index') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
    <span class="material-symbols-outlined text-sm">arrow_back</span> BACK TO HPP
</a>

@if(session('success'))<div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg mb-6 text-sm" style="background:#e8f8ef;border-color:#b8ebcc;color:#1a8a4a">{{ session('success') }}</div>@endif

<form method="GET" class="flex items-center gap-4 mb-6 bg-surface border executive-border p-4">
    <label class="form-label mb-0">Bulan</label>
    <select name="month" class="form-select w-auto">
        @foreach(range(1,12) as $m) <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option> @endforeach
    </select>
    <select name="year" class="form-select w-auto">
        @foreach(range(now()->year - 2, now()->year + 1) as $y) <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option> @endforeach
    </select>
    <button type="submit" class="btn-secondary" style="padding:8px 20px">Tampilkan</button>
    <button type="button" onclick="document.getElementById('modalOverhead').style.display='flex'" class="btn-secondary ml-auto">+ Tambah Biaya</button>
</form>

<div class="bg-surface border executive-border overflow-hidden">
    @if($transactions->count() > 0)
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-outline-variant bg-surface-container-low">
                <th class="p-4 font-label-caps text-xs text-secondary uppercase">Deskripsi</th>
                <th class="p-4 font-label-caps text-xs text-secondary uppercase">Kategori</th>
                <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Jumlah</th>
                <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
            @foreach($transactions as $t)
            <tr class="hover:bg-surface-container-low transition-colors">
                <td class="p-4 text-sm font-medium text-primary">{{ $t->description }}</td>
                <td class="p-4 text-sm text-on-surface-variant">{{ $t->hpp_category_id ? ($t->category->name ?? "Kategori dihapus") : "-" }}</td>
                <td class="p-4 text-sm text-right">Rp{{ number_format($t->amount, 0, ',', '.') }}</td>
                <td class="p-4 text-right">
                    <form method="POST" action="{{ route('hpp.overhead.destroy', $t) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="text-error font-label-caps text-xs hover:underline" style="background:none;border:none;cursor:pointer;color:#c0392b">Hapus</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="p-8 text-center"><p class="text-on-surface-variant">Belum ada biaya overhead bulan ini.</p></div>
    @endif
</div>

<div id="modalOverhead" class="fixed inset-0 z-50 hidden" style="background:rgba(0,0,0,0.5)" onclick="if(event.target===this)this.style.display='none'">
    <div class="bg-surface max-w-md mx-auto mt-20 rounded-xl p-8 border executive-border">
        <div class="flex justify-between items-center mb-6"><h3 class="font-headline-sm text-headline-sm text-primary">Tambah Biaya</h3><button onclick="document.getElementById('modalOverhead').style.display='none'" style="background:none;border:none;cursor:pointer;font-size:22px">&times;</button></div>
        <form method="POST" action="{{ route('hpp.overhead.store') }}">
            @csrf
            <input type="hidden" name="year" value="{{ $year }}">
            <input type="hidden" name="month" value="{{ $month }}">
            <div class="mb-4"><label class="form-label">Deskripsi</label><input type="text" name="description" class="form-input" required></div>
            <div class="mb-4"><label class="form-label">Kategori</label><select name="hpp_category_id" class="form-select"><option value="">Pilih kategori</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div class="mb-4"><label class="form-label">Jumlah</label><input type="number" name="amount" class="form-input" step="any" min="0" required></div>
            <div class="mb-4"><label class="form-label">Catatan</label><input type="text" name="notes" class="form-input"></div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalOverhead').style.display='none'" class="btn-secondary" style="background:transparent;border:1px solid #c4c6cd;color:#1a1c1c">Batal</button>
                <button type="submit" class="btn-secondary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
