<?php

namespace App\Http\Controllers\Stock;
use App\Http\Controllers\Controller;

use App\Models\InventoryItem;
use App\Models\LedgerEntry;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $totalItems = InventoryItem::ownedBy($userId)->count();
        $todayTransactions = LedgerEntry::whereHas('inventoryItem', function ($q) use ($userId) {
            $q->where('created_by', $userId);
        })->today()->count();
        $lowStockCount = InventoryItem::ownedBy($userId)->lowStock()->count();
        $todayTotalQty = LedgerEntry::whereHas('inventoryItem', function ($q) use ($userId) {
            $q->where('created_by', $userId);
        })->today()->sum('qty');

        return view('stock.dashboard.index', compact(
            'totalItems',
            'todayTransactions',
            'lowStockCount',
            'todayTotalQty'
        ));
    }
}
