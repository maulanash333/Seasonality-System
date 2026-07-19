@extends('layouts.executive')

@section('title', 'Seasonality System - COGS Dashboard')
@section('page-title', 'COGS')

@section('content')
{{-- Back --}}
<a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-6 font-label-caps text-label-caps tracking-wider">
    BACK TO HUB
</a>

{{-- Header Section --}}
<div class="mb-12">
    <p class="font-label-caps text-label-caps text-secondary mb-2">OPERATIONAL METRICS</p>
    <h2 class="font-headline-md text-headline-md text-primary">Cost of Goods Sold</h2>
    <p class="text-on-surface-variant mt-2 max-w-2xl">Real-time inventory valuation and expenditure tracking across primary food categories for the current fiscal period.</p>
</div>

{{-- Bento Summary Cards --}}
<div class="grid grid-cols-1 md:grid-cols-12 gap-6 mb-section-gap">
    {{-- Total COGS --}}
    <div class="md:col-span-5 bg-surface-container-lowest border border-outline-variant p-8 relative overflow-hidden group">
        <div class="status-bar bg-primary"></div>
        <p class="font-label-caps text-label-caps text-secondary mb-4">Total COGS (Current Month)</p>
        <div class="flex items-baseline gap-2">
            <span class="font-headline-sm text-headline-sm text-primary">$</span>
            <span class="font-display-lg text-display-lg text-primary tracking-tighter">84,290</span>
            <span class="font-label-caps text-label-caps text-error ml-2">
                4.2%
            </span>
        </div>
        <div class="mt-8 h-12 w-full flex items-end gap-1 opacity-40 group-hover:opacity-100 transition-opacity">
            <div class="bg-primary w-full h-[20%]"></div>
            <div class="bg-primary w-full h-[40%]"></div>
            <div class="bg-primary w-full h-[35%]"></div>
            <div class="bg-primary w-full h-[60%]"></div>
            <div class="bg-primary w-full h-[55%]"></div>
            <div class="bg-primary w-full h-[80%]"></div>
            <div class="bg-primary w-full h-[70%]"></div>
        </div>
    </div>

    {{-- Variance vs Target --}}
    <div class="md:col-span-3 bg-surface-container-lowest border border-outline-variant p-8 relative">
        <p class="font-label-caps text-label-caps text-secondary mb-4">Variance vs Target</p>
        <div class="font-headline-sm text-headline-sm text-primary-container mb-1">+$2,410</div>
        <p class="text-body-sm text-on-surface-variant">Over budget in Protein &amp; Dairy</p>
        <div class="mt-8 flex justify-between items-center text-xs border-t border-outline-variant pt-4">
            <span class="text-secondary uppercase tracking-widest font-semibold">Target</span>
            <span class="font-headline-sm text-label-md">$81,880</span>
        </div>
    </div>

    {{-- Food Cost % --}}
    <div class="md:col-span-4 bg-primary-container p-8 relative group">
        <p class="font-label-caps text-label-caps text-on-primary-container mb-4">Food Cost %</p>
        <div class="flex items-baseline">
            <span class="font-display-lg text-display-lg text-on-primary">28.4</span>
            <span class="font-headline-sm text-headline-sm text-on-primary-container ml-1">%</span>
        </div>
        <p class="text-body-sm text-on-primary-container mt-2">Benchmark: 27.5%</p>
        <div class="mt-12 w-full h-1 bg-on-primary-container/20 overflow-hidden">
            <div class="h-full bg-on-primary w-[28.4%]"></div>
        </div>
    </div>
</div>

{{-- Category Breakdown Table --}}
<section class="mb-section-gap">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h3 class="font-headline-sm text-headline-sm text-primary mb-1">Category Breakdown</h3>
            <p class="text-body-sm text-on-surface-variant">Detailed expenditure by inventory classification</p>
        </div>
        <button class="border border-primary text-primary px-6 py-2 font-label-caps text-label-caps hover:bg-surface-container-low transition-colors">
            DOWNLOAD PDF REPORT
        </button>
    </div>

    <div class="border border-outline-variant bg-surface-container-lowest overflow-x-auto hide-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="p-6 font-label-caps text-label-caps text-secondary">CATEGORY</th>
                    <th class="p-6 font-label-caps text-label-caps text-secondary">MTD COGS</th>
                    <th class="p-6 font-label-caps text-label-caps text-secondary">TREND (30D)</th>
                    <th class="p-6 font-label-caps text-label-caps text-secondary text-right">ACTION</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @php
                    $categories = [
                        ['name' => 'Protein', 'desc' => 'Beef, Poultry, Seafood', 'cogs' => '$34,510', 'trend' => '+6.1%', 'trendClass' => 'text-error', 'path' => 'M0 15 L20 18 L40 10 L60 12 L80 5 L100 2', 'stroke' => '#2D3E50'],
                        ['name' => 'Produce', 'desc' => 'Vegetables, Fruits, Herbs', 'cogs' => '$12,840', 'trend' => '-1.2%', 'trendClass' => 'text-on-surface-variant', 'path' => 'M0 10 L20 8 L40 12 L60 10 L80 14 L100 13', 'stroke' => '#5f5e5e'],
                        ['name' => 'Dairy', 'desc' => 'Milk, Cheese, Eggs', 'cogs' => '$9,220', 'trend' => '+8.4%', 'trendClass' => 'text-error', 'path' => 'M0 18 L20 15 L40 17 L60 10 L80 8 L100 2', 'stroke' => '#2D3E50'],
                        ['name' => 'Dry Goods', 'desc' => 'Grains, Oils, Spices', 'cogs' => '$27,720', 'trend' => '+0.5%', 'trendClass' => 'text-on-surface-variant', 'path' => 'M0 10 L20 11 L40 10 L60 9 L80 10 L100 11', 'stroke' => '#5f5e5e'],
                    ];
                @endphp
                @foreach($categories as $cat)
                <tr class="hover:bg-surface-container-low transition-colors group">
                    <td class="p-6 relative">
                        <div class="status-bar bg-{{ $loop->even ? 'secondary' : 'primary-container' }}"></div>
                        <div class="flex items-center gap-3">
                                    <div>
                                <div class="font-bold text-primary">{{ $cat['name'] }}</div>
                                <div class="text-xs text-on-surface-variant">{{ $cat['desc'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="p-6">
                        <div class="font-headline-sm text-headline-sm text-primary-container">{{ $cat['cogs'] }}</div>
                        <div class="text-xs {{ $cat['trendClass'] }} font-semibold">{{ $cat['trend'] }} vs prev. month</div>
                    </td>
                    <td class="p-6 w-48">
                        <svg class="w-full h-10 overflow-visible" viewBox="0 0 100 20">
                            <path d="{{ $cat['path'] }}" fill="none" stroke="{{ $cat['stroke'] }}" stroke-width="2" vector-effect="non-scaling-stroke"/>
                        </svg>
                    </td>
                    <td class="p-6 text-right">
                        <span class="text-secondary">&gt;</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

{{-- Wastage Alert --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="border border-outline-variant p-8 flex flex-col justify-center items-start bg-surface-container-low">
        <h4 class="font-headline-sm text-headline-sm mb-4">Wastage Alert</h4>
        <p class="text-on-surface-variant mb-6">High variance detected in 'Beef Striploin' and 'Salmon Fillets' during the previous weekend shift. Review prep sheets to align with forecasted covers.</p>
        <a class="text-primary font-label-caps text-label-caps underline underline-offset-4 no-underline" href="#">VIEW WASTE LOGS</a>
    </div>
    <div class="border border-outline-variant bg-surface-container p-8 flex items-center justify-center min-h-[200px]">
        <div class="text-center">
            <p class="font-label-caps text-label-caps text-on-surface-variant mt-4">KITCHEN EFFICIENCY GUIDE</p>
            <p class="text-body-sm text-on-surface-variant">Optimize yield and reduce COGS with updated prep protocols.</p>
        </div>
    </div>
</div>
@endsection
