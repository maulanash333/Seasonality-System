@extends('layouts.executive')
@section('title', 'Import | COGS')
@section('page-title', 'Import Bahan')

@section('content')
<a href="{{ route('cogs.ingredients') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
    BACK TO BAHAN
</a>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="bg-surface border executive-border p-8">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Import File</h3>
        <p class="text-body-sm text-on-surface-variant mb-6">Upload file Excel/CSV dengan kolom: <strong>Nama, Satuan, Harga, Loss%</strong></p>
        <form method="POST" action="{{ route('cogs.import.process') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="form-input">
            </div>
            <button type="submit" class="btn-secondary w-full">Import Sekarang</button>
        </form>
    </div>

    <div class="bg-surface border executive-border p-8">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Download Template</h3>
        <p class="text-body-sm text-on-surface-variant mb-6">Gunakan template CSV untuk mengisi data bahan dengan benar.</p>
        <a href="{{ route('cogs.template') }}" class="btn-secondary w-full text-center block">Download Template</a>
    </div>
</div>

<div class="mt-8 bg-surface border executive-border p-6">
    <h3 class="font-headline-sm text-headline-sm text-primary mb-4">Format File</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="p-3 font-label-caps text-xs text-secondary">Nama</th>
                    <th class="p-3 font-label-caps text-xs text-secondary">Satuan</th>
                    <th class="p-3 font-label-caps text-xs text-secondary">Harga</th>
                    <th class="p-3 font-label-caps text-xs text-secondary">Loss%</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-outline-variant"><td class="p-3 text-sm">Daging Sapi</td><td class="p-3 text-sm">kg</td><td class="p-3 text-sm">120000</td><td class="p-3 text-sm">20</td></tr>
                <tr class="border-b border-outline-variant"><td class="p-3 text-sm">Minyak Goreng</td><td class="p-3 text-sm">liter</td><td class="p-3 text-sm">20000</td><td class="p-3 text-sm">5</td></tr>
                <tr><td class="p-3 text-sm">Beras</td><td class="p-3 text-sm">kg</td><td class="p-3 text-sm">15000</td><td class="p-3 text-sm">2</td></tr>
            </tbody>
        </table>
    </div>
    <p class="text-xs text-on-surface-variant mt-3">Baris pertama = header. Data akan di-update jika nama bahan sudah ada.</p>
</div>
@endsection
