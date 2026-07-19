<?php

namespace App\Http\Controllers;

use App\Models\HppEmployee;
use App\Models\HppCategory;
use App\Models\HppTransaction;
use App\Models\HppReport;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HppController extends Controller
{
    // ===================== DASHBOARD =====================
    public function index()
    {
        $userId = auth()->id();
        $year = request('year', now()->year);
        $month = request('month', now()->month);

        $report = HppReport::ownedBy($userId)->period($year, $month)->first();
        $employees = HppEmployee::ownedBy($userId)->count();
        $categories = HppCategory::ownedBy($userId)->count();

        // COGS data (total cost from recipes this month)
        $cogsTotal = Recipe::ownedBy($userId)->sum('total_cost');

        return view('modules.hpp.dashboard', compact('report', 'employees', 'categories', 'cogsTotal', 'year', 'month'));
    }

    // ===================== KARYAWAN =====================
    public function employees()
    {
        $employees = HppEmployee::ownedBy(auth()->id())->orderBy('name')->paginate(20);
        return view('modules.hpp.employees', compact('employees'));
    }

    public function storeEmployee(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'salary' => 'required|numeric|min:0',
        ]);
        $data['user_id'] = auth()->id();
        HppEmployee::create($data);
        return back()->with('success', 'Karyawan berhasil ditambahkan!');
    }

    public function updateEmployee(Request $request, HppEmployee $employee)
    {
        if ($employee->user_id !== auth()->id()) abort(403);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'salary' => 'required|numeric|min:0',
        ]);
        $employee->update($data);
        return back()->with('success', 'Karyawan berhasil diperbarui!');
    }

    public function destroyEmployee(HppEmployee $employee)
    {
        if ($employee->user_id !== auth()->id()) abort(403);
        $employee->delete();
        return back()->with('success', 'Karyawan berhasil dihapus.');
    }

    public function importEmployees(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:5120']);
        $userId = auth()->id();

        try {
            $file = $request->file('file');
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
            $rows = $spreadsheet->getActiveSheet()->toArray();
            $headers = array_map('trim', $rows[0] ?? []);
            $colName = array_search('Nama', $headers) ?: 0;
            $colPos = array_search('Jabatan', $headers) ?: array_search('Posisi', $headers) ?: 1;
            $colSalary = array_search('Gaji', $headers) ?: 2;

            $count = 0;
            DB::beginTransaction();
            foreach (array_slice($rows, 1) as $row) {
                if (empty($row[$colName])) continue;
                HppEmployee::updateOrCreate(
                    ['user_id' => $userId, 'name' => trim($row[$colName])],
                    ['position' => trim($row[$colPos] ?? ''), 'salary' => (float) str_replace([',','Rp',' '], '', $row[$colSalary] ?? 0)]
                );
                $count++;
            }
            DB::commit();
            return redirect()->route('hpp.employees')->with('success', "Berhasil import {$count} karyawan!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function templateEmployees()
    {
        $callback = function () {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($f, ['Nama', 'Jabatan', 'Gaji']);
            fputcsv($f, ['Chef', 'Kepala Kitchen', 5000000]);
            fputcsv($f, ['Cook 1', 'Cook', 3500000]);
            fclose($f);
        };
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_karyawan.csv"',
        ]);
    }

    // ===================== OVERHEAD =====================
    public function overhead()
    {
        $userId = auth()->id();
        $year = request('year', now()->year);
        $month = request('month', now()->month);
        $categories = HppCategory::ownedBy($userId)->orderBy('name')->get();
        $transactions = HppTransaction::ownedBy($userId)->where('category_type', 'overhead')->period($year, $month)->orderBy('created_at', 'desc')->get();
        return view('modules.hpp.overhead', compact('categories', 'transactions', 'year', 'month'));
    }

    public function storeOverhead(Request $request)
    {
        $data = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'hpp_category_id' => 'nullable|exists:hpp_categories,id',
            'notes' => 'nullable|string',
        ]);
        $data['user_id'] = auth()->id();
        $data['category_type'] = 'overhead';
        $data['year'] = (int) ($request->input('year', now()->year));
        $data['month'] = (int) ($request->input('month', now()->month));
        HppTransaction::create($data);
        return back()->with('success', 'Biaya berhasil dicatat!');
    }

    public function destroyOverhead(HppTransaction $transaction)
    {
        if ($transaction->user_id !== auth()->id() || $transaction->category_type !== 'overhead') abort(403);
        $transaction->delete();
        return back()->with('success', 'Biaya berhasil dihapus.');
    }

    // ===================== CATEGORIES =====================
    public function categories()
    {
        $categories = HppCategory::ownedBy(auth()->id())->orderBy('name')->get();
        return view('modules.hpp.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $data['user_id'] = auth()->id();
        HppCategory::create($data);
        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function destroyCategory(HppCategory $category)
    {
        if ($category->user_id !== auth()->id()) abort(403);
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    // ===================== REPORT =====================
    public function generateReport(Request $request)
    {
        $userId = auth()->id();
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $menusSold = (int) $request->input('total_menus_sold', 0);

        // Raw material from COGS
        $totalRawMaterial = Recipe::ownedBy($userId)->sum('total_cost');

        // Labor: salary of all employees
        $totalLabor = HppEmployee::ownedBy($userId)->sum('salary');

        // Overhead: sum of overhead transactions this period
        $totalOverhead = HppTransaction::ownedBy($userId)
            ->where('category_type', 'overhead')
            ->period($year, $month)
            ->sum('amount');

        $totalHpp = $totalRawMaterial + $totalLabor + $totalOverhead;
        $hppPerMenu = $menusSold > 0 ? round($totalHpp / $menusSold, 2) : 0;

        $report = HppReport::updateOrCreate(
            ['user_id' => $userId, 'year' => $year, 'month' => $month],
            [
                'total_raw_material' => $totalRawMaterial,
                'total_labor' => $totalLabor,
                'total_overhead' => $totalOverhead,
                'total_hpp' => $totalHpp,
                'total_menus_sold' => $menusSold,
                'hpp_per_menu' => $hppPerMenu,
            ]
        );

        return redirect()->route('hpp.index', ['year' => $year, 'month' => $month])
            ->with('success', 'Laporan HPP periode ' . $month . '/' . $year . ' berhasil digenerate!');
    }

    // ===================== EXPORT =====================
    public function export()
    {
        $userId = auth()->id();
        $reports = HppReport::ownedBy($userId)->orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        $callback = function () use ($reports) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($f, ['Periode', 'Bahan Baku', 'Tenaga Kerja', 'Overhead', 'Total HPP', 'Menu Terjual', 'HPP/Menu']);
            foreach ($reports as $r) {
                fputcsv($f, [$r->month . '/' . $r->year, $r->total_raw_material, $r->total_labor, $r->total_overhead, $r->total_hpp, $r->total_menus_sold, $r->hpp_per_menu]);
            }
            fclose($f);
        };
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="hpp_report_export.csv"',
        ]);
    }

    // ===================== IMPORT SALES =====================
    

    // ===================== IMPORT PENJUALAN =====================
    public function importSalesForm()
    {
        $userId = auth()->id();
        $recipes = Recipe::ownedBy($userId)->orderBy("name")->pluck("name");
        return view("modules.hpp.import-sales", compact("recipes"));
    }

    public function importSales(Request $request)
    {
        $request->validate(["file" => "required|file|mimes:xlsx,xls,csv|max:5120"]);
        $userId = auth()->id();
        try {
            $file = $request->file("file");
            $ext = strtolower($file->getClientOriginalExtension());
            $rows = [];
            if (in_array($ext, ["xlsx", "xls"])) {
                $rows = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname())->getActiveSheet()->toArray();
            } else {
                $h = fopen($file->getPathname(), "r");
                while (($l = fgets($h)) !== false) { $rows[] = str_getcsv(trim($l)); }
                fclose($h);
            }
            $allRecipes = Recipe::ownedBy($userId)->withSum("items", "cost")->get();
            $year = (int) $request->input("year", now()->year);
            $month = (int) $request->input("month", now()->month);
            $salesData = []; $totalQty = 0; $totalCost = 0; $missing = [];
            $isMulti = false;
            if (!empty($rows) && count($rows[0]) >= 2) {
                foreach ($rows as $r) { if (!empty($r[1] ?? "") && is_numeric(str_replace([",", "."], "", $r[1]))) { $isMulti = true; break; } }
            }
            foreach ($rows as $idx => $row) {
                if ($idx === 0 && in_array(strtolower($row[0] ?? ""), ["menu","nama menu","name"])) continue;
                if ($isMulti) { $menuName = trim($row[0] ?? ""); $qty = (int) str_replace([",", " "], "", $row[1] ?? 0); }
                else { continue; }
                if ($qty <= 0 || empty($menuName)) continue;
                $recipe = $allRecipes->firstWhere("name", $menuName);
                if (!$recipe) $recipe = $allRecipes->first(fn($r) => str_contains(strtolower($r->name), strtolower($menuName)) || str_contains(strtolower($menuName), strtolower($r->name)));
                if ($recipe) { $totalQty += $qty; $totalCost += ($recipe->total_cost * $qty); $salesData[] = ["menu"=>$menuName,"qty"=>$qty]; }
                else { $missing[] = $menuName; }
            }
            if (empty($salesData)) return back()->with("error", "Tidak ada data penjualan valid ditemukan.");
            $totalLabor = HppEmployee::ownedBy($userId)->sum("salary");
            $totalOverhead = HppTransaction::ownedBy($userId)->where("category_type", "overhead")->period($year, $month)->sum("amount");
            $totalHpp = $totalCost + $totalLabor + $totalOverhead;
            HppReport::updateOrCreate(
                ["user_id"=>$userId,"year"=>$year,"month"=>$month],
                ["total_raw_material"=>$totalCost,"total_labor"=>$totalLabor,"total_overhead"=>$totalOverhead,"total_hpp"=>$totalHpp,"total_menus_sold"=>$totalQty,"hpp_per_menu"=>$totalQty>0?round($totalHpp/$totalQty,2):0]
            );
            $msg = "Berhasil import ".count($salesData)." menu, $totalQty pcs terjual.";
            if (!empty($missing)) $msg .= " (".count($missing)." menu tidak dikenal)";
            return redirect()->route("hpp.index", ["year"=>$year,"month"=>$month])->with("success", $msg);
        } catch (\Exception $e) { return back()->with("error", "Gagal: ".$e->getMessage()); }
    }



    public function deleteReport(Request $request)
    {
        $userId = auth()->id();
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $report = HppReport::ownedBy($userId)->period($year, $month)->first();
        if ($report) { $report->delete(); }
        return redirect()->route('hpp.index')->with('success', "Laporan $month/$year berhasil dihapus!");
    }}