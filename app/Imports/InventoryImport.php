<?php

namespace App\Imports;

use App\Models\InventoryItem;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class InventoryImport implements ToModel, WithHeadingRow
{
    protected $userId;
    protected $rowIndex = 0;

    public function __construct()
    {
        $this->userId = auth()->id() ?? 1;
    }

    public function model(array $row)
    {
        $this->rowIndex++;

        // Log header detection (first row)
        if ($this->rowIndex === 1) {
            Log::info('IMPORT ROW KEYS: ' . json_encode(array_keys($row)));
            Log::info('IMPORT ROW VALS: ' . json_encode($row));
        }

        $name = $this->findValue($row, [
            'nama_barang', 'nama', 'item', 'name', 'bahan', 'barang',
            'Nama Barang', 'Nama', 'Item', 'Name', 'Bahan', 'Barang',
            'NAMA BARANG', 'nama barang', 'produk', 'Produk',
        ]);
        if (empty($name)) {
            Log::warning('IMPORT: Row ' . ($this->rowIndex + 1) . ' skipped - no name');
            return null;
        }

        $qty = $this->parseNumeric($this->findValue($row, [
            'stok_awal', 'stok', 'qty', 'stock', 'jumlah',
            'Stok Awal', 'Stok', 'Qty', 'Stock', 'Jumlah',
        ], 0));

        $unit = strtolower(trim($this->findValue($row, [
            'satuan', 'unit', 'uom', 'sat',
            'Satuan', 'Unit', 'UOM',
        ], 'kg')));

        $type = $this->normalizeType($this->findValue($row, [
            'kategori', 'tipe', 'type', 'category', 'jenis',
            'Kategori', 'Tipe', 'Type', 'Category', 'Jenis',
            'jenis_barang',
        ], 'Dry Stock'));

        $lowAt = $this->parseNumeric($this->findValue($row, [
            'minimal_stok', 'minimal', 'low_at', 'min', 'min_stok',
            'Minimal Stok', 'Minimal', 'Low At', 'Min', 'Min Stok',
            'minimum_stock',
        ], 1));

        return InventoryItem::updateOrCreate(
            ['name' => $name],
            [
                'unit' => $unit,
                'type' => $type,
                'qty' => max(0, $qty),
                'low_at' => max(0, $lowAt),
                'created_by' => $this->userId,
            ]
        );
    }

    private function findValue(array $row, array $keys, $default = null)
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row) && $row[$key] !== '' && $row[$key] !== null) {
                return $row[$key];
            }
        }
        return $default;
    }

    private function normalizeType(string $type): string
    {
        $lower = strtolower(trim($type));
        if (str_contains($lower, 'wet') || str_contains($lower, 'basah')) return 'Wet Stock';
        if (str_contains($lower, 'others') || str_contains($lower, 'other') || str_contains($lower, 'non-food') || str_contains($lower, 'cleaning') || str_contains($lower, 'non food')) return 'Others';
        if (str_contains($lower, 'dry') || str_contains($lower, 'kering')) return 'Dry Stock';
        if (str_contains($lower, 'karung') || $lower === 'ball' || str_contains($lower, 'ball')) return 'Karung/Ball';
        return 'Others';
    }

    private function parseNumeric($value): float
    {
        if (is_numeric($value)) return (float) $value;
        $str = str_replace('.', '', (string)$value);
        $str = str_replace(',', '.', $str);
        return (float) $str;
    }
}
