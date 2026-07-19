<?php

namespace App\Http\Controllers\Stock;
use App\Http\Controllers\Controller;

use App\Models\InventoryItem;
use App\Models\LedgerEntry;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        return view('stock.analytics.index');
    }

    public function summary()
    {
        $userId = auth()->id();

        $monthEntryIds = LedgerEntry::whereHas('inventoryItem', function ($q) use ($userId) {
            $q->where('created_by', $userId);
        })->thisMonth()->get();

        $totalQty = $monthEntryIds->sum('qty');
        $uniqueDays = $monthEntryIds->pluck('date')->unique()->count();
        $avgUsage = $uniqueDays > 0 ? $totalQty / $uniqueDays : 0;
        $lowStockCount = InventoryItem::ownedBy($userId)->lowStock()->count();
        $todayTrans = LedgerEntry::whereHas('inventoryItem', function ($q) use ($userId) {
            $q->where('created_by', $userId);
        })->today()->count();

        return response()->json([
            'total_used' => round($totalQty, 1),
            'avg_usage' => round($avgUsage, 1),
            'low_stock_count' => $lowStockCount,
            'today_transactions' => $todayTrans,
        ]);
    }

    public function trend()
    {
        $userId = auth()->id();
        $days = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $total = LedgerEntry::whereHas('inventoryItem', function ($q) use ($userId) {
                $q->where('created_by', $userId);
            })->whereDate('date', $date)->sum('qty');

            $days->push([
                'date' => $date,
                'label' => now()->subDays($i)->isoFormat('dd'),
                'total' => (float) $total,
            ]);
        }

        return response()->json($days);
    }

    public function topItems()
    {
        $userId = auth()->id();

        $items = LedgerEntry::whereHas('inventoryItem', function ($q) use ($userId) {
            $q->where('created_by', $userId);
        })->select('inventory_item_id', DB::raw('SUM(qty) as total_qty'))
            ->with('inventoryItem')
            ->groupBy('inventory_item_id')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get()
            ->map(function ($entry) {
                return [
                    'name' => $entry->inventoryItem->name,
                    'total_qty' => round((float) $entry->total_qty, 1),
                ];
            });

        $maxQty = $items->max('total_qty') ?: 1;

        return response()->json([
            'items' => $items,
            'max_qty' => $maxQty,
        ]);
    }
}
