<?php
$code = file_get_contents('app/Http/Controllers/HppController.php');

$methods = '
    // ===================== IMPORT SALES =====================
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
            $salesData = [];
            $totalQty = 0;
            $totalCost = 0;
            $missing = [];

            // Detect format
            $isMulti = false;
            if (!empty($rows) && count($rows[0]) >= 2) {
                foreach ($rows as $r) {
                    if (!empty($r[1] ?? "") && is_numeric(str_replace([",", "."], "", $r[1]))) {
                        $isMulti = true; break;
                    }
                }
            }

            foreach ($rows as $idx => $row) {
                if ($idx === 0) {
                    $hdr = strtolower($row[0] ?? "");
                    if (in_array($hdr, ["menu","nama menu","name"])) continue;
                }

                if ($isMulti) {
                    $menuName = trim($row[0] ?? "");
                    $qty = (int) str_replace([",", " "], "", $row[1] ?? 0);
                } else {
                    $cell = trim($row[0] ?? "");
                    if (empty($cell)) continue;
                    if ($cell[0] === "-") {
                        $parts = explode(" ", ltrim($cell, "- "), 2);
                        $menuName = $parts[0] ?? "";
                        $qty = (int) ($parts[1] ?? 0);
                    } else {
                        continue;
                    }
                }

                if ($qty <= 0 || empty($menuName)) continue;

                $recipe = $allRecipes->firstWhere("name", $menuName);
                if (!$recipe) {
                    $recipe = $allRecipes->first(fn($r) => str_contains(strtolower($r->name), strtolower($menuName)) || str_contains(strtolower($menuName), strtolower($r->name)));
                }

                if ($recipe) {
                    $totalQty += $qty;
                    $totalCost += ($recipe->total_cost * $qty);
                    $salesData[] = ["menu" => $menuName, "qty" => $qty, "matched" => $recipe->name, "cost" => $recipe->total_cost, "line_cost" => $recipe->total_cost * $qty];
                } else {
                    $missing[] = $menuName;
                }
            }

            if (empty($salesData)) {
                return back()->with("error", "Tidak ada data penjualan valid ditemukan.");
            }

            $totalLabor = HppEmployee::ownedBy($userId)->sum("salary");
            $totalOverhead = HppTransaction::ownedBy($userId)->where("category_type", "overhead")->period($year, $month)->sum("amount");
            $totalHpp = $totalCost + $totalLabor + $totalOverhead;
            $hppPerMenu = $totalQty > 0 ? round($totalHpp / $totalQty, 2) : 0;

            HppReport::updateOrCreate(
                ["user_id" => $userId, "year" => $year, "month" => $month],
                [
                    "total_raw_material" => $totalCost,
                    "total_labor" => $totalLabor,
                    "total_overhead" => $totalOverhead,
                    "total_hpp" => $totalHpp,
                    "total_menus_sold" => $totalQty,
                    "hpp_per_menu" => $hppPerMenu,
                ]
            );

            $msg = "Berhasil import " . count($salesData) . " menu, " . $totalQty . " pcs terjual. Total COGS: Rp" . number_format($totalCost, 0, ",", ".");
            if (!empty($missing)) $msg .= " (" . count($missing) . " menu tidak dikenal: " . implode(", ", array_slice($missing, 0, 5)) . ")";

            return redirect()->route("hpp.index", ["year" => $year, "month" => $month])->with("success", $msg);
        } catch (\Exception $e) {
            return back()->with("error", "Gagal: " . $e->getMessage());
        }
    }
';

$pos = strrpos($code, '}');
if ($pos === false) die("Not found\n");

$code = substr_replace($code, $methods . "\n", $pos, 1);
file_put_contents('app/Http/Controllers/HppController.php', $code);
echo "Done.\n";
passthru('php -l app/Http/Controllers/HppController.php 2>&1');
