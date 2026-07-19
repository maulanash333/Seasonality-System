@extends('layouts.executive')

@section('title', 'Stock Opname | Seasonality System')
@section('page-title', 'Stock Opname')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[50vh] text-center">
    <span class="material-symbols-outlined text-6xl text-primary-container mb-6">inventory_2</span>
    <h2 class="font-headline-md text-headline-md text-primary mb-4">Stock Opname System</h2>
    <p class="text-body-md text-on-surface-variant max-w-lg">Inventory reconciliation tools designed for quarterly audits. Module coming soon with barcode scanning and real-time stock tracking.</p>
    <a href="{{ route('dashboard') }}" class="mt-8 border border-primary text-primary px-8 py-3 font-label-caps text-label-caps hover:bg-surface-container-low transition-colors no-underline uppercase tracking-wider">Back to Hub</a>
</div>
@endsection
