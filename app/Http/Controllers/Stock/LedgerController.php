<?php

namespace App\Http\Controllers\Stock;
use App\Http\Controllers\Controller;

use App\Exceptions\InsufficientStockException;
use App\Models\InventoryItem;
use App\Models\LedgerEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LedgerController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $items = InventoryItem::ownedBy($userId)->orderBy('type')->orderBy('name')->get();
        $todayEntries = LedgerEntry::whereHas('inventoryItem', function ($q) use ($userId) {
            $q->where('created_by', $userId);
        })->today()->with('inventoryItem', 'user')->orderBy('created_at', 'desc')->get();

        return view('stock.out-stock.index', compact('items', 'todayEntries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'date' => 'required|date|before_or_equal:today',
            'qty' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:500',
        ], [
            'inventory_item_id.required' => 'Pilih barang terlebih dahulu.',
            'qty.min' => 'Jumlah harus lebih dari 0.',
            'date.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
        ]);

        $userId = auth()->id();

        try {
            DB::beginTransaction();

            $item = InventoryItem::ownedBy($userId)
                ->where('id', $validated['inventory_item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->qty < $validated['qty']) {
                throw new InsufficientStockException(
                    "Stock {$item->name} tidak mencukupi. Tersedia: {$item->qty} {$item->unit}, diminta: {$validated['qty']} {$item->unit}."
                );
            }

            $item->decrement('qty', $validated['qty']);

            LedgerEntry::create([
                'inventory_item_id' => $item->id,
                'user_id' => $userId,
                'date' => $validated['date'],
                'qty' => $validated['qty'],
                'unit' => $item->unit,
                'type' => $item->type,
                'notes' => $validated['notes'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('out-stock.index')
                ->with('success', "{$item->name} — {$validated['qty']} {$item->unit} berhasil dicatat!");

        } catch (InsufficientStockException $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.')->withInput();
        }
    }

    public function today()
    {
        $userId = auth()->id();
        $entries = LedgerEntry::whereHas('inventoryItem', function ($q) use ($userId) {
            $q->where('created_by', $userId);
        })->today()->with('inventoryItem', 'user')->orderBy('created_at', 'desc')->get()
            ->map(function ($entry) {
                return [
                    'id' => $entry->id,
                    'item' => $entry->inventoryItem->name,
                    'qty' => (float) $entry->qty,
                    'unit' => $entry->unit,
                    'type' => $entry->type,
                    'notes' => $entry->notes,
                    'user' => $entry->user->name,
                    'date' => $entry->date->format('Y-m-d'),
                    'time' => $entry->created_at->format('H:i'),
                ];
            });

        return response()->json($entries);
    }

    public function byDate(Request $request)
    {
        $userId = auth()->id();
        $date = $request->input('date', today()->toDateString());

        $entries = LedgerEntry::whereHas('inventoryItem', function ($q) use ($userId) {
            $q->where('created_by', $userId);
        })->whereDate('date', $date)->with('inventoryItem', 'user')->orderBy('created_at', 'desc')->get()
            ->map(function ($entry) {
                return [
                    'id' => $entry->id,
                    'item' => $entry->inventoryItem->name,
                    'qty' => (float) $entry->qty,
                    'unit' => $entry->unit,
                    'type' => $entry->type,
                    'notes' => $entry->notes,
                    'user' => $entry->user->name,
                    'date' => $entry->date->format('Y-m-d'),
                    'time' => $entry->created_at->format('H:i'),
                ];
            });

        return response()->json($entries);
    }
}
