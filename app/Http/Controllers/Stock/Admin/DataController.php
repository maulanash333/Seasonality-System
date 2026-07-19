<?php

namespace App\Http\Controllers\Stock\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\LedgerEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DataController extends Controller
{
    public function importForm()
    {
        return view('stock.admin.data.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getPathname();

        if (ob_get_level()) ob_end_clean();
        ob_start();

        try {
            if ($ext === 'csv') {
                $sheets = [['name' => 'Data', 'rows' => $this->parseCsv($path)]];
            } else {
                $sheets = $this->parseExcelSheets($path);
            }

            $imported = 0;
            $errors = [];

            foreach ($sheets as $sheet) {
                $sheetName = $sheet['name'];
                $rows = $sheet['rows'];

                if (count($rows) < 2) continue;

                // Determine main category from sheet name
                $mainCategory = $this->detectCategoryFromSheetName($sheetName);

                // First row = headers — skip baris kosong
                $headerRow = 0;
                foreach ($rows as $idx => $row) {
                    $hasData = false;
                    foreach ($row as $cell) {
                        if ($cell !== null && $cell !== '' && $cell !== ' ') { $hasData = true; break; }
                    }
                    if ($hasData) { $headerRow = $idx; break; }
                }

                $headers = $rows[$headerRow];
                $dataRows = array_slice($rows, $headerRow + 1);

                // DEBUG: log ke session biar user bisa liat
                $debugInfo = [
                    'sheet' => $sheetName,
                    'category_from_sheet' => $mainCategory,
                    'raw_headers' => $headers,
                    'row_count' => count($dataRows),
                ];

                // Detect columns
                $colName = $this->findColumn($headers, ['jenis barang', 'jenis', 'nama barang', 'nama', 'item', 'name', 'bahan', 'barang', 'produk']);
                $colSub = $this->findColumn($headers, ['kategori', 'sub kategori', 'sub category', 'sub kelompok', 'sub group', 'kelompok', 'bagian']);
                $colQty = $this->findColumn($headers, ['stock awal', 'stok awal', 'stok', 'qty', 'stock', 'jumlah', 'qty awal']);
                $colUnit = $this->findColumn($headers, ['satuan', 'unit', 'uom']);

                // If no name column found, try first column as fallback
                if ($colName === null && count($headers) > 0) {
                    $colName = 0;
                }

                $debugInfo['mapped'] = ['colName'=>'col '.$colName, 'colSub'=>'col '.$colSub, 'colQty'=>'col '.$colQty, 'colUnit'=>'col '.$colUnit];
                session()->flash('import_debug', $debugInfo);

                if ($colName === null) continue; // skip sheet

                foreach ($dataRows as $rowIndex => $row) {
                    $name = trim($row[$colName] ?? '');
                    if (empty($name)) continue;

                    $subRaw = $colSub !== null ? trim($row[$colSub] ?? '') : '';
                    $subCategory = $this->normalizeSubCategory($subRaw, $mainCategory);

                    $qty = $this->parseQty($row[$colQty] ?? 0);
                    $unit = $colUnit !== null ? strtolower(trim($row[$colUnit] ?? 'kg')) : 'kg';

                    try {
                        InventoryItem::updateOrCreate(
                            ['name' => $name, 'created_by' => auth()->id()],
                            [
                                'unit' => $unit ?: 'kg',
                                'type' => $mainCategory,
                                'sub_category' => $subCategory,
                                'qty' => max(0, $qty),
                                'low_at' => 1,
                            ]
                        );
                        $imported++;
                    } catch (\Exception $e) {
                        $errors[] = $e->getMessage();
                    }
                }
            }

            if ($imported === 0) {
                ob_end_clean();
                return back()->with('error', 'Tidak ada data yang bisa diimport. Cek format file.');
            }

            $msg = "{$imported} item berhasil diimport!";
            if (!empty($errors)) {
                $msg .= "<br>" . implode('<br>', array_slice($errors, 0, 5));
            }

            ob_end_clean();
            return redirect()->route('stock.data.import')->with('success', $msg);

        } catch (\Exception $e) {
            if (ob_get_level()) ob_end_clean();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function export()
    {
        $date = now()->format('Y-m-d');
        $items = InventoryItem::ownedBy(auth()->id())->orderBy('type')->orderBy('sub_category')->orderBy('name')->get();

        $headers = ['Content-Type' => 'text/csv;charset=utf-8', 'Content-Disposition' => "attachment; filename=\"Stock_Opname_{$date}.csv\""];
        $callback = function () use ($items) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($f, ['Kategori', 'Nama Barang', 'Sub Kategori', 'Stok Tersedia', 'Satuan']);
            foreach ($items as $item) {
                fputcsv($f, [$item->type, $item->name, $item->sub_category ?? '', (float)$item->qty, $item->unit]);
            }
            fclose($f);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function template()
    {
        $headers = ['Content-Type' => 'text/csv;charset=utf-8', 'Content-Disposition' => 'attachment; filename="Template_Stock.csv"'];
        $callback = function () {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($f, ['Jenis', 'Sub Kategori', 'Stock awal', 'Satuan']);
            fputcsv($f, ['Ayam', 'Protein', 10, 'kg']);
            fputcsv($f, ['Bayam', 'Vegetable', 3, 'kg']);
            fputcsv($f, ['Beras', 'Karbohidrat', 50, 'kg']);
            fputcsv($f, ['Minyak Goreng', 'Minyak&Sauce', 12, 'liter']);
            fputcsv($f, ['Sabun Cuci', 'NonFood/Supplies', 5, 'liter']);
            fclose($f);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function destroyAll()
    {
        $userId = auth()->id();
        LedgerEntry::whereHas('inventoryItem', function ($q) use ($userId) {
            $q->where('created_by', $userId);
        })->delete();
        InventoryItem::ownedBy($userId)->delete();
        return redirect()->route('stock.data.import')->with('success', 'Semua data berhasil dihapus.');
    }

    // ---- PRIVATE HELPERS ----

    private function parseCsv($path): array
    {
        $rows = [];
        if (($f = fopen($path, 'r')) !== false) {
            while (($row = fgetcsv($f)) !== false) {
                $rows[] = $row;
            }
            fclose($f);
        }
        return $rows;
    }

    private function parseExcelSheets($path): array
    {
        if (ob_get_level()) ob_clean();

        $spreadsheet = IOFactory::load($path);
        $sheets = [];

        foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
            $sheetName = trim($sheet->getTitle());
            $data = $sheet->toArray(null, true, true, false);

            if (count($data) < 2) continue;

            $trimmed = array_map(function ($row) {
                return array_map(function ($cell) {
                    return is_string($cell) ? trim($cell) : $cell;
                }, $row);
            }, $data);

            $sheets[] = ['name' => $sheetName, 'rows' => $trimmed];
        }

        return $sheets;
    }

    private function detectCategoryFromSheetName(string $name): string
    {
        $lower = strtolower($name);
        if (str_contains($lower, 'wet')) return 'Wet Stock';
        if (str_contains($lower, 'dry')) return 'Dry Stock';
        if (str_contains($lower, 'karung') || str_contains($lower, 'ball')) return 'Karung/Ball';
        if (str_contains($lower, 'other') || str_contains($lower, 'supplies') || str_contains($lower, 'nonfood') || str_contains($lower, 'non food') || str_contains($lower, 'non-food')) return 'Others';
        return 'Others';
    }

    private function normalizeSubCategory(string $sub, string $mainCategory): ?string
    {
        $s = trim($sub);
        if (empty($s) || $s === '-' || $s === '/') return null;
        return $s;
    }

    private function findColumn(array $headers, array $keywords): ?int
    {
        foreach ($keywords as $keyword) {
            $kw = strtolower(trim($keyword));
            foreach ($headers as $i => $header) {
                $h = strtolower(trim((string)$header));
                if ($h === $kw || str_contains($h, $kw) || str_contains($kw, $h)) {
                    return $i;
                }
            }
        }
        return null;
    }

    private function parseQty($value): float
    {
        if (is_numeric($value)) return (float) $value;
        $str = str_replace('.', '', (string)$value);
        $str = str_replace(',', '.', $str);
        return (float) $str;
    }
}
