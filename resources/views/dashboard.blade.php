@extends('layouts.executive')

@section('title', 'Seasonality System')
@section('page-title', 'Seasonality System')

@section('content')
{{-- Welcome Hero Section --}}
<section class="mb-section-gap">
    <div class="border-l-4 border-primary pl-6 py-2 mb-12">
        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest mb-2">Operational Dashboard</p>
        <h2 class="font-display-lg text-headline-md md:text-display-lg text-primary">Welcome back, {{ Auth::user()->name }}.</h2>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mt-4">
            Access the core operational frameworks for the Seasonality System. Monitor attendance, manage procurement costs, and maintain inventory integrity with precision.
        </p>
    </div>

    {{-- Bento Hub Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">
        {{-- Attendance System --}}
        <a href="{{ route('absensi.admin.dashboard') }}" class="lg:col-span-4 group cursor-pointer no-underline">
            <div class="executive-border bg-surface p-8 h-full transition-all duration-300 hover-card relative overflow-hidden">
                <div class="flex justify-between items-start mb-12">
                    <span class="material-symbols-outlined text-4xl text-primary-container">schedule</span>
                    <span class="text-[10px] font-bold tracking-[0.2em] text-on-surface-variant px-2 py-1 border border-outline-variant uppercase">Module 01</span>
                </div>
                <h3 class="font-headline-md text-headline-md text-primary mb-4">Attendance System</h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8">Streamlined workforce tracking and shift synchronization for multi-location operations.</p>
                <div class="flex items-center gap-2 text-primary font-semibold font-label-caps text-label-caps tracking-wider group-hover:gap-4 transition-all">
                    ENTER SYSTEM <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </div>
            </div>
        </a>

        {{-- COGS System (Large Feature) --}}
        <a href="{{ route('cogs.index') }}" class="lg:col-span-8 group cursor-pointer no-underline">
            <div class="executive-border bg-surface p-8 h-full transition-all duration-300 hover-card relative overflow-hidden">
                <div class="flex justify-between items-start mb-12">
                    <span class="material-symbols-outlined text-4xl text-primary-container">payments</span>
                    <span class="text-[10px] font-bold tracking-[0.2em] text-on-surface-variant px-2 py-1 border border-outline-variant uppercase">Module 02</span>
                </div>
                <h3 class="font-headline-md text-headline-md text-primary mb-4">COGS System</h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8">Real-time Cost of Goods Sold analysis with intelligent price-point fluctuations and margin protection.</p>
                <div class="flex items-center gap-2 text-primary font-semibold font-label-caps text-label-caps tracking-wider group-hover:gap-4 transition-all">
                    OPEN ANALYTICS <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </div>
            </div>
        </a>

        {{-- HPP System --}}
        <a href="{{ route('hpp.index') }}" class="lg:col-span-6 group cursor-pointer no-underline">
            <div class="executive-border bg-surface p-8 h-full transition-all duration-300 hover-card relative overflow-hidden">
                <div class="flex justify-between items-start mb-12">
                    <span class="material-symbols-outlined text-4xl text-primary-container">analytics</span>
                    <span class="text-[10px] font-bold tracking-[0.2em] text-on-surface-variant px-2 py-1 border border-outline-variant uppercase">Module 03</span>
                </div>
                <h3 class="font-headline-md text-headline-md text-primary mb-4">HPP System</h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8">Advanced 'Harga Pokok Penjualan' calculation engine for ingredient-level profitability mapping.</p>
                <div class="flex items-center gap-2 text-primary font-semibold font-label-caps text-label-caps tracking-wider group-hover:gap-4 transition-all">
                    CALCULATE MARGINS <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </div>
            </div>
        </a>

        {{-- Stock Opname System --}}
        <a href="{{ route('stock.dashboard') }}" class="lg:col-span-6 group cursor-pointer no-underline">
            <div class="executive-border bg-surface p-8 h-full transition-all duration-300 hover-card relative overflow-hidden">
                <div class="flex justify-between items-start mb-12">
                    <span class="material-symbols-outlined text-4xl text-primary-container">inventory_2</span>
                    <span class="text-[10px] font-bold tracking-[0.2em] text-on-surface-variant px-2 py-1 border border-outline-variant uppercase">Module 04</span>
                </div>
                <h3 class="font-headline-md text-headline-md text-primary mb-4">Stock Opname System</h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8">Rigorous inventory reconciliation tools designed for speed and accuracy during quarterly audits.</p>
                <div class="flex items-center gap-2 text-primary font-semibold font-label-caps text-label-caps tracking-wider group-hover:gap-4 transition-all">
                    INITIATE AUDIT <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </div>
            </div>
        </a>
    </div>
</section>

{{-- System Health Status Table --}}
<section class="mt-section-gap">
    <h4 class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest mb-6">System Health Status</h4>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="py-4 font-label-caps text-label-caps text-secondary uppercase">Node</th>
                    <th class="py-4 font-label-caps text-label-caps text-secondary uppercase">Availability</th>
                    <th class="py-4 font-label-caps text-label-caps text-secondary uppercase">Last Sync</th>
                    <th class="py-4 font-label-caps text-label-caps text-secondary uppercase text-right">Action</th>
                </tr>
            </thead>
            <tbody class="font-body-sm text-body-sm">
                <tr class="border-b border-outline-variant group hover:bg-surface-container-low transition-colors">
                    <td class="py-6 flex items-center gap-3">
                        <div class="w-1 h-4 bg-primary"></div>
                        <span class="font-semibold text-primary">Core Operational API</span>
                    </td>
                    <td class="py-6 text-on-surface-variant">99.9% Uptime</td>
                    <td class="py-6 text-on-surface-variant italic">2 minutes ago</td>
                    <td class="py-6 text-right"><span class="material-symbols-outlined text-primary cursor-pointer">settings</span></td>
                </tr>
                <tr class="border-b border-outline-variant group hover:bg-surface-container-low transition-colors">
                    <td class="py-6 flex items-center gap-3">
                        <div class="w-1 h-4 bg-primary"></div>
                        <span class="font-semibold text-primary">Regional Warehouse Sync</span>
                    </td>
                    <td class="py-6 text-on-surface-variant">Active</td>
                    <td class="py-6 text-on-surface-variant italic">Just now</td>
                    <td class="py-6 text-right"><span class="material-symbols-outlined text-primary cursor-pointer">settings</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Hover interactions for the Hub
    document.addEventListener('DOMContentLoaded', () => {
        console.log('Seasonality Hub initialized.');
    });
</script>
@endpush
