<?php

namespace App\Http\Controllers\Stock\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $items = InventoryItem::ownedBy(auth()->id())->orderBy('type')->orderBy('name')->paginate(20);
        return view('stock.admin.inventory.index', compact('items'));
    }

    public function create()
    {
        return view('stock.admin.inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'type' => 'required|in:Wet Stock,Dry Stock,Karung/Ball,Others',
            'sub_category' => 'nullable|string|max:100',
            'qty' => 'required|numeric|min:0',
            'low_at' => 'required|numeric|min:0',
        ], [
            'type.in' => 'Tipe stock tidak valid.',
        ]);

        InventoryItem::create($validated + ['created_by' => auth()->id()]);

        return redirect()->route('stock.admin.inventory.index')
            ->with('success', 'Item berhasil ditambahkan.');
    }

    public function edit(InventoryItem $inventoryItem)
    {
        if ($inventoryItem->created_by !== auth()->id()) {
            abort(403);
        }
        return view('stock.admin.inventory.edit', ['item' => $inventoryItem]);
    }

    public function update(Request $request, InventoryItem $inventoryItem)
    {
        if ($inventoryItem->created_by !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'type' => 'required|in:Wet Stock,Dry Stock,Karung/Ball,Others',
            'sub_category' => 'nullable|string|max:100',
            'qty' => 'required|numeric|min:0',
            'low_at' => 'required|numeric|min:0',
        ], [
            'type.in' => 'Tipe stock tidak valid.',
        ]);

        $inventoryItem->update($validated);

        return redirect()->route('stock.admin.inventory.index')
            ->with('success', 'Item berhasil diperbarui.');
    }

    public function destroy(InventoryItem $inventoryItem)
    {
        if ($inventoryItem->created_by !== auth()->id()) {
            abort(403);
        }
        if ($inventoryItem->ledgerEntries()->exists()) {
            return back()->with('error', 'Tidak bisa menghapus item yang memiliki riwayat transaksi.');
        }
        $inventoryItem->delete();

        return redirect()->route('stock.admin.inventory.index')
            ->with('success', 'Item berhasil dihapus.');
    }
}
