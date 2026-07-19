@extends('layouts.executive')

@section('title', 'HPP Monitoring | Seasonality System')
@section('page-title', 'HPP Monitoring')

@section('content')
{{-- Back --}}
<a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-6 font-label-caps text-label-caps tracking-wider">
    <span class="material-symbols-outlined text-sm">arrow_back</span> BACK TO HUB
</a>

{{-- Hero Metrics Bento --}}
<section class="grid grid-cols-1 md:grid-cols-12 gap-6 mb-8">
    {{-- Main Stat --}}
    <div class="md:col-span-8 bg-surface border border-outline-variant p-8 flex flex-col justify-between relative overflow-hidden group">
        <div class="status-bar bg-primary"></div>
        <div>
            <p class="font-label-caps text-on-surface-variant mb-2">AVERAGE GROSS MARGIN</p>
            <h3 class="font-display-lg text-[56px] md:text-[80px] text-primary leading-none">68.4<span class="text-headline-sm">%</span></h3>
        </div>
        <div class="mt-8 flex items-end justify-between">
            <div class="flex gap-4">
                <span class="text-body-sm text-on-surface-variant"><span class="text-primary font-bold">+2.4%</span> from last period</span>
            </div>
        </div>
    </div>

    {{-- Side Stat --}}
    <div class="md:col-span-4 bg-primary-container text-on-primary-container p-8 flex flex-col justify-between border border-primary">
        <div>
            <p class="font-label-caps opacity-70 mb-2">TOP MARGIN ITEM</p>
            <h4 class="font-headline-sm text-on-primary-container mb-1">Signature Steak</h4>
            <p class="font-display-lg text-headline-md">82.1%</p>
        </div>
        <div class="mt-6">
            <button class="w-full py-4 bg-surface-container-lowest text-primary font-label-caps tracking-widest hover:bg-surface-bright transition-colors uppercase">View Analysis</button>
        </div>
    </div>
</section>

{{-- Product Margin Analysis Table --}}
<section class="mb-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="font-label-caps text-on-surface-variant">PRODUCT MARGIN ANALYSIS</h3>
        <div class="flex gap-2">
            <button class="px-4 py-2 border border-outline-variant font-label-caps hover:bg-surface-container transition-colors">EXPORT PDF</button>
            <button class="px-4 py-2 border border-outline-variant font-label-caps hover:bg-surface-container transition-colors">FILTER</button>
        </div>
    </div>

    <div class="overflow-x-auto hide-scrollbar">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="border-b border-on-surface">
                    <th class="py-4 font-label-caps text-on-surface-variant">RANK</th>
                    <th class="py-4 font-label-caps text-on-surface-variant">MENU ITEM</th>
                    <th class="py-4 font-label-caps text-on-surface-variant text-right">SALE PRICE</th>
                    <th class="py-4 font-label-caps text-on-surface-variant text-right">HPP (COST)</th>
                    <th class="py-4 font-label-caps text-on-surface-variant text-right">GROSS PROFIT</th>
                    <th class="py-4 font-label-caps text-on-surface-variant text-right">MARGIN %</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @php
                    $menuItems = [
                        ['rank' => '01', 'name' => 'Signature Steak', 'price' => 42.00, 'cost' => 7.50, 'profit' => 34.50, 'margin' => 82.1, 'high' => true],
                        ['rank' => '02', 'name' => 'Pasta Carbonara', 'price' => 28.00, 'cost' => 6.15, 'profit' => 21.85, 'margin' => 78.0, 'high' => true],
                        ['rank' => '03', 'name' => 'Seared Salmon', 'price' => 36.00, 'cost' => 10.40, 'profit' => 25.60, 'margin' => 71.1, 'high' => true],
                        ['rank' => '04', 'name' => 'Classic Martini', 'price' => 18.00, 'cost' => 2.90, 'profit' => 15.10, 'margin' => 83.9, 'high' => true],
                        ['rank' => '05', 'name' => 'Wagyu Burger', 'price' => 26.00, 'cost' => 9.80, 'profit' => 16.20, 'margin' => 62.3, 'high' => false],
                    ];
                @endphp
                @foreach($menuItems as $item)
                <tr class="hover:bg-surface-container-low transition-colors group cursor-pointer">
                    <td class="py-6 font-display-lg text-headline-sm text-outline-variant group-hover:text-primary">{{ $item['rank'] }}</td>
                    <td class="py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 border border-outline-variant bg-surface-container flex-shrink-0 flex items-center justify-center text-primary-container">
                                <span class="material-symbols-outlined">{{ $loop->first ? 'restaurant' : ($loop->index === 1 ? 'ramen_dining' : ($loop->index === 2 ? 'set_meal' : ($loop->index === 3 ? 'local_bar' : 'lunch_dining'))) }}</span>
                            </div>
                            <span class="font-body-lg font-semibold text-primary">{{ $item['name'] }}</span>
                        </div>
                    </td>
                    <td class="py-6 text-right font-body-md">${{ number_format($item['price'], 2) }}</td>
                    <td class="py-6 text-right font-body-md">${{ number_format($item['cost'], 2) }}</td>
                    <td class="py-6 text-right font-body-md">${{ number_format($item['profit'], 2) }}</td>
                    <td class="py-6 text-right">
                        <span class="bg-{{ $item['high'] ? 'primary' : 'secondary' }} text-on-{{ $item['high'] ? 'primary' : 'secondary' }} px-3 py-1 font-label-caps">{{ $item['margin'] }}%</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

{{-- Margin Threshold Warning --}}
<section class="bg-surface border border-error p-6 flex flex-col md:flex-row items-center gap-6 relative">
    <div class="status-bar bg-error"></div>
    <div class="flex-grow">
        <h4 class="font-label-caps text-error mb-1">MARGIN ALERT</h4>
        <p class="text-body-md text-on-surface">3 items have dropped below the 60% threshold due to rising ingredient costs for <span class="font-bold">Dairy and Poultry</span>.</p>
    </div>
    <button class="whitespace-nowrap px-6 py-3 bg-error text-on-error font-label-caps hover:opacity-90 transition-opacity">RECALCULATE HPP</button>
</section>
@endsection
