<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CogsController extends Controller
{
    // ===================== DASHBOARD =====================
    public function index()
    {
        $userId = auth()->id();
        $stats = [
            'total_ingredients' => Ingredient::ownedBy($userId)->count(),
            'total_recipes' => Recipe::ownedBy($userId)->count(),
            'avg_margin' => Recipe::ownedBy($userId)->where('selling_price', '>', 0)->avg('margin_percent') ?? 0,
        ];
        $recipes = Recipe::ownedBy($userId)->withCount('items')->orderBy('name')->get();

        return view('modules.cogs.dashboard', compact('stats', 'recipes'));
    }

    // ===================== INGREDIENTS =====================
    public function ingredients()
    {
        $ingredients = Ingredient::ownedBy(auth()->id())->orderBy('name')->paginate(20);
        return view('modules.cogs.ingredients', compact('ingredients'));
    }

    public function storeIngredient(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|in:kg,liter,gram,ml,butir',
            'base_price' => 'required|numeric|min:0',
            'loss_percent' => 'required|numeric|min:0|max:99.99',
            'notes' => 'nullable|string|max:500',
        ]);

        $data['user_id'] = auth()->id();
        $ing = new Ingredient($data);
        $ing->calculatePrices();
        $ing->save();

        return redirect()->route('cogs.ingredients')->with('success', 'Bahan berhasil ditambahkan!');
    }

    public function updateIngredient(Request $request, Ingredient $ingredient)
    {
        if ($ingredient->user_id !== auth()->id()) abort(403);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|in:kg,liter,gram,ml,butir',
            'base_price' => 'required|numeric|min:0',
            'loss_percent' => 'required|numeric|min:0|max:99.99',
            'notes' => 'nullable|string|max:500',
        ]);

        $ingredient->fill($data);
        $ingredient->calculatePrices();
        $ingredient->save();

        // Recalculate all affected recipes
        foreach ($ingredient->recipes as $item) {
            $item->calculateCost();
            $item->save();
            $item->recipe->calculateCost();
            $item->recipe->save();
        }

        return redirect()->route('cogs.ingredients')->with('success', 'Bahan berhasil diperbarui!');
    }

    public function destroyIngredient(Ingredient $ingredient)
    {
        if ($ingredient->user_id !== auth()->id()) abort(403);
        $ingredient->delete();
        return redirect()->route('cogs.ingredients')->with('success', 'Bahan berhasil dihapus.');
    }

    public function clearAllData()
    {
        $userId = auth()->id();

        DB::beginTransaction();
        try {
            // Hapus semua recipe_items terkait user (via recipes)
            $recipeIds = Recipe::ownedBy($userId)->pluck('id');
            RecipeItem::whereIn('recipe_id', $recipeIds)->delete();
            Recipe::ownedBy($userId)->delete();
            Ingredient::ownedBy($userId)->delete();

            DB::commit();
            return redirect()->route('cogs.ingredients')->with('success', 'Semua data berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    // ===================== IMPORT =====================
    public function importForm()
    {
        return view('modules.cogs.import');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:5120']);
        $userId = auth()->id();
        $file = $request->file('file');

        try {
            $spreadsheet = IOFactory::load($file->getPathname());
            $rows = $spreadsheet->getActiveSheet()->toArray();
            $headers = array_map('trim', $rows[0] ?? []);
            $colName = array_search('Nama', $headers) ?: array_search('name', $headers) ?: 0;
            $colUnit = array_search('Satuan', $headers) ?: array_search('unit', $headers) ?: 1;
            $colPrice = array_search('Harga', $headers) ?: array_search('base_price', $headers) ?: 2;
            $colLoss = array_search('Loss%', $headers) ?: array_search('loss', $headers) ?: 3;

            $count = 0;
            DB::beginTransaction();
            foreach (array_slice($rows, 1) as $row) {
                if (empty($row[$colName])) continue;
                $ing = Ingredient::updateOrCreate(
                    ['user_id' => $userId, 'name' => trim($row[$colName])],
                    [
                        'unit' => trim($row[$colUnit] ?? 'kg'),
                        'base_price' => (float) str_replace([',','Rp',' '], '', $row[$colPrice] ?? 0),
                        'loss_percent' => (float) ($row[$colLoss] ?? 0),
                    ]
                );
                $ing->calculatePrices();
                $ing->save();
                $count++;
            }
            DB::commit();
            return redirect()->route('cogs.ingredients')->with('success', "Berhasil import {$count} bahan!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    // ===================== TEMPLATE =====================
    public function template()
    {
        $headers = ['Nama', 'Satuan', 'Harga', 'Loss%'];
        $data = [
            ['Daging Sapi', 'kg', 120000, 20],
            ['Minyak Goreng', 'liter', 20000, 5],
            ['Beras', 'kg', 15000, 2],
        ];
        $callback = function () use ($headers, $data) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($f, $headers);
            foreach ($data as $row) fputcsv($f, $row);
            fclose($f);
        };
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_ingredients.csv"',
        ]);
    }

    // ===================== RECIPES =====================
    public function recipes()
    {
        $recipes = Recipe::ownedBy(auth()->id())->withCount('items')->withSum('items', 'cost')->orderBy('name')->paginate(20);
        return view('modules.cogs.recipes', compact('recipes'));
    }

    public function createRecipe()
    {
        $ingredients = Ingredient::ownedBy(auth()->id())->orderBy('name')->get();
        return view('modules.cogs.recipe-form', compact('ingredients'));
    }

    public function storeRecipe(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'target_fc' => 'required|numeric|min:1|max:100',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.ingredient_id' => 'required|exists:ingredients,id',
            'items.*.qty_grams' => 'required|numeric|min:0.01',
        ]);

        $data['user_id'] = auth()->id();
        $data['selling_price'] = 0; // will be auto-calculated
        DB::beginTransaction();
        try {
            $recipe = Recipe::create($data);

            foreach ($data['items'] as $item) {
                $ing = Ingredient::findOrFail($item['ingredient_id']);
                $ri = RecipeItem::create([
                    'recipe_id' => $recipe->id,
                    'ingredient_id' => $ing->id,
                    'qty_grams' => $item['qty_grams'],
                    'cost' => round($item['qty_grams'] * $ing->price_per_gram, 2),
                ]);
            }

            $recipe->calculateCost();
            $recipe->save();

            DB::commit();
            return redirect()->route('cogs.recipes')->with('success', 'Menu berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    public function editRecipe(Recipe $recipe)
    {
        if ($recipe->user_id !== auth()->id()) abort(403);
        $recipe->load('items.ingredient');
        $ingredients = Ingredient::ownedBy(auth()->id())->orderBy('name')->get();
        return view('modules.cogs.recipe-form', compact('recipe', 'ingredients'));
    }

    public function updateRecipe(Request $request, Recipe $recipe)
    {
        if ($recipe->user_id !== auth()->id()) abort(403);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'target_fc' => 'required|numeric|min:1|max:100',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.ingredient_id' => 'required|exists:ingredients,id',
            'items.*.qty_grams' => 'required|numeric|min:0.01',
        ]);

        DB::beginTransaction();
        try {
            $data['selling_price'] = 0; // will be auto-calculated
            $recipe->update($data);
            $recipe->items()->delete();

            foreach ($data['items'] as $item) {
                $ing = Ingredient::findOrFail($item['ingredient_id']);
                RecipeItem::create([
                    'recipe_id' => $recipe->id,
                    'ingredient_id' => $ing->id,
                    'qty_grams' => $item['qty_grams'],
                    'cost' => round($item['qty_grams'] * $ing->price_per_gram, 2),
                ]);
            }

            $recipe->calculateCost();
            $recipe->save();

            DB::commit();
            return redirect()->route('cogs.recipes')->with('success', 'Menu berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    public function destroyRecipe(Recipe $recipe)
    {
        if ($recipe->user_id !== auth()->id()) abort(403);
        $recipe->items()->delete();
        $recipe->delete();
        return redirect()->route('cogs.recipes')->with('success', 'Menu berhasil dihapus.');
    }

    // ===================== IMPORT RECIPES =====================
    public function importRecipesForm()
    {
        $ingredients = Ingredient::ownedBy(auth()->id())->orderBy('name')->pluck('name')->toArray();
        return view('modules.cogs.import-recipes', compact('ingredients'));
    }

    /**
     * Helper: extract alias map for ingredient matching
     */
    private function getAliasMap(): array
    {
        return [
            'nasi' => 'White Rice', 'beras' => 'White Rice', 'nasi putih' => 'White Rice',
            'telur' => 'Whole Egg', 'telur ayam' => 'Whole Egg', 'egg' => 'Whole Egg',
            'bawang merah' => 'Indonesian Shallot', 'brambang' => 'Indonesian Shallot',
            'bawang putih' => 'Garlic', 'bawang' => 'Garlic',
            'bawang bombay' => 'Yellow Onion', 'bombay' => 'Yellow Onion',
            'kecap manis' => 'Kecap Manis',
            'kecap asin' => 'Kecap Asin',
            'daging sapi' => 'Ground Beef', 'daging' => 'Ground Beef', 'beef' => 'Ground Beef',
            'santan' => 'Coconut Milk', 'santan kelapa' => 'Coconut Milk',
            'kelapa' => 'Coconut', 'coconut' => 'Coconut',
            'cabai merah' => 'Red Chili', 'cabe merah' => 'Red Chili',
            'cabai' => 'Red Chili', 'cabe' => 'Red Chili', 'chili' => 'Red Chili',
            'cabai rawit' => "Bird's Eye Chili", 'cabe rawit' => "Bird's Eye Chili", 'rawit' => "Bird's Eye Chili",
            'jahe' => 'Ginger', 'ginger' => 'Ginger',
            'kunyit' => 'Turmeric Fresh', 'turmeric' => 'Turmeric Fresh', 'kunir' => 'Turmeric Fresh',
            'lengkuas' => 'Galangal', 'laos' => 'Galangal', 'galangal' => 'Galangal',
            'kencur' => 'Fingerroot', 'fingerroot' => 'Fingerroot',
            'daun jeruk' => 'Kaffir Lime Leaves', 'daun limau' => 'Kaffir Lime Leaves',
            'daun salam' => 'Bay Leaves (Fresh)', 'salam' => 'Bay Leaves (Fresh)',
            'daun bawang' => 'Spring Onion', 'spring onion' => 'Spring Onion',
            'garam' => 'Salt', 'salt' => 'Salt',
            'gula' => 'White Sugar', 'gula pasir' => 'White Sugar', 'sugar' => 'White Sugar',
            'gula merah' => 'Brown Sugar', 'brown sugar' => 'Brown Sugar',
            'merica' => 'Black Pepper', 'lada' => 'Black Pepper', 'pepper' => 'Black Pepper',
            'minyak' => 'Palm Oil', 'minyak goreng' => 'Palm Oil', 'cooking oil' => 'Palm Oil',
            'minyak wijen' => 'Sesame Oil',
            'minyak zaitun' => 'Olive Oil Extra Virgin',
            'tepung' => 'All Purpose Flour', 'tepung terigu' => 'All Purpose Flour', 'terigu' => 'All Purpose Flour',
            'maizena' => 'Corn Flour (Maizena)', 'cornstarch' => 'Cornstarch',
            'susu' => 'Fresh Milk', 'susu uht' => 'UHT Milk', 'milk' => 'UHT Milk',
            'butter' => 'Unsalted Butter', 'mentega' => 'Unsalted Butter',
            'keju' => 'Mozzarella', 'keju cheddar' => 'Cheddar', 'cheese' => 'Cheddar',
            'kentang' => 'Potato', 'potato' => 'Potato',
            'wortel' => 'Carrot', 'carrot' => 'Carrot',
            'tomat' => 'Tomato', 'tomato' => 'Tomato',
            'timun' => 'Cucumber', 'cucumber' => 'Cucumber', 'mentimun' => 'Cucumber',
            'buncis' => 'Green Beans',
            'kacang panjang' => 'Yardlong Bean',
            'sawi' => 'Mustard Greens',
            'pokcoy' => 'Bok Choy', 'bok choy' => 'Bok Choy',
            'bayam' => 'Spinach', 'spinach' => 'Spinach',
            'kangkung' => 'Water Spinach (Kangkung)',
            'kol' => 'Cabbage', 'kubis' => 'Cabbage', 'cabbage' => 'Cabbage',
            'brokoli' => 'Broccoli', 'broccoli' => 'Broccoli',
            'kembang kol' => 'Cauliflower', 'cauliflower' => 'Cauliflower', 'kol bunga' => 'Cauliflower',
            'paprika merah' => 'Red Bell Pepper',
            'paprika hijau' => 'Green Bell Pepper',
            'paprika' => 'Red Bell Pepper',
            'kacang tanah' => 'Peanut', 'peanut' => 'Peanut',
            'kacang merah' => 'Red Bean',
            'kacang hijau' => 'Green Bean',
            'kacang arab' => 'Chickpea',
            'tempe' => 'Tempe',
            'tahu' => 'Tahu Putih', 'tofu' => 'Tahu Putih',
            'ayam' => 'Whole Chicken', 'chicken' => 'Whole Chicken',
            'daging ayam' => 'Chicken Breast',
            'kecap ikan' => 'Fish Sauce', 'fish sauce' => 'Fish Sauce',
            'saus tiram' => 'Oyster Sauce', 'oyster sauce' => 'Oyster Sauce',
            'saus tomat' => 'Tomato Sauce', 'ketchup' => 'Ketchup',
            'sambal' => 'Sambal',
            'daun ketumbar' => 'Cilantro',
            'seledri' => 'Celery', 'celery' => 'Celery',
            'bawang prei' => 'Leek', 'leek' => 'Leek', 'prei' => 'Leek',
            'serai' => 'Lemongrass', 'lemongrass' => 'Lemongrass', 'sereh' => 'Lemongrass',
            'pandan' => 'Pandan Leaves',
            'cengkeh' => 'Clove', 'clove' => 'Clove',
            'kayu manis' => 'Cinnamon', 'cinnamon' => 'Cinnamon',
            'pala' => 'Nutmeg', 'nutmeg' => 'Nutmeg',
            'kapulaga' => 'Cardamom', 'cardamom' => 'Cardamom',
            'ketumbar' => 'Coriander Seed', 'coriander' => 'Coriander Seed',
            'jinten' => 'Cumin', 'cumin' => 'Cumin',
            'vanili' => 'Vanilla Extract', 'vanilla' => 'Vanilla Extract',
            'coklat bubuk' => 'Cocoa Powder', 'cocoa' => 'Cocoa Powder',
            'ragi' => 'Instant Yeast', 'yeast' => 'Instant Yeast',
            'madu' => 'White Sugar', 'honey' => 'White Sugar',
            'baking powder' => 'Baking Powder',
            'baking soda' => 'Baking Soda',
            'telur bebek' => 'Whole Egg', 'egg yolk' => 'Egg Yolk', 'kuning telur' => 'Egg Yolk',
            'putih telur' => 'Egg White', 'egg white' => 'Egg White',
            'kacang mete' => 'Cashew', 'cashew' => 'Cashew',
            'almond' => 'Almond',
            'kenari' => 'Walnut', 'walnut' => 'Walnut',
            'pistachio' => 'Pistachio',
            'wijen' => 'Sesame Seed', 'sesame' => 'Sesame Seed',
            'chia' => 'Chia Seed',
            'kismis' => 'Raisin', 'raisin' => 'Raisin',
            'kurma' => 'Date', 'dates' => 'Date',
            'bengkuang' => 'Yam Bean (Bengkuang)',
            'ubi jalar' => 'Sweet Potato',
            'singkong' => 'Cassava', 'cassava' => 'Cassava',
            'talas' => 'Taro', 'taro' => 'Taro',
        ];
    }

    /**
     * Parse a qty string like "30 gr", "1 kg", "150 ml", "1 pcs" into grams
     */
    private function parseQtyFromString(string $str): float
    {
        $str = trim($str);
        $qty = 0;
        if (preg_match('/^([\d.,]+)\s*(gr|gram|g|ml|l|liter|kg|pcs|buah|butir|ons|lembar|mangkok|slice|sdm|sdt|cup)?$/i', $str, $m)) {
            $qty = (float) str_replace([',', ' '], '', $m[1]);
            $unit = strtolower($m[2] ?? '');
            if ($unit === 'kg') $qty *= 1000;
            if (in_array($unit, ['liter', 'ltr', 'l'])) $qty *= 1000;
            if ($unit === 'ons') $qty *= 100;
        } elseif (is_numeric(str_replace([',', '.'], '', $str))) {
            $qty = (float) str_replace([',', ' '], '', $str);
        }
        return $qty;
    }

    /**
     * Find ingredient by name (exact, alias, partial match)
     */
    private function findIngredient(string $name, $allIngredients, array $aliasMap): ?\App\Models\Ingredient
    {
        $sn = strtolower(trim($name));
        $found = $allIngredients->first(fn($i) => strtolower($i->name) === $sn);
        if (!$found && isset($aliasMap[$sn])) {
            $found = $allIngredients->first(fn($i) => strtolower($i->name) === strtolower($aliasMap[$sn]));
        }
        if (!$found) {
            foreach ($aliasMap as $key => $val) {
                if (str_contains($sn, $key) || str_contains($key, $sn)) {
                    $found = $allIngredients->first(fn($i) => strtolower($i->name) === strtolower($val));
                    if ($found) break;
                }
            }
        }
        if (!$found) {
            $found = $allIngredients->first(fn($i) => str_contains(strtolower($i->name), $sn));
        }
        if (!$found) {
            $words = array_filter(explode(' ', $sn), fn($w) => strlen($w) > 2);
            foreach ($words as $word) {
                $found = $allIngredients->first(fn($i) => str_contains(strtolower($i->name), $word));
                if ($found) break;
            }
        }
        return $found;
    }

    // ===================== IMPORT RECIPES =====================
    public function importRecipes(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:5120']);
        $userId = auth()->id();
        $file = $request->file('file');

        try {
            $spreadsheet = IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            $allIngredients = Ingredient::ownedBy($userId)->orderBy('name')->get();
            $aliasMap = $this->getAliasMap();
            $headerWords = ['menu', 'resep', 'nama menu', 'name', 'recipe', 'bahan', 'ingredient', 'qty', 'jumlah', 'gramasi'];

            $grouped = [];
            $currentMenu = null;

            // Detect format:
            // - fmtMulti3: colA=Ingredient, colB=qty(number), colC=unit  (3-col)
            // - fmtMulti2: colA=" - Ingredient", colB="30 gr" (dash + qty+unit combined)
            // - fmtSingle: colA="- Ingredient 30gr" (single column)

            $fmtMulti3 = false;
            $fmtMulti2 = false;
            $hasDashInA = false;
            $colBHasUnit = false;

            // Scan first rows to detect format
            $nonEmpty = array_filter($rows, fn($r) => !empty(trim($r[0] ?? '')));
            foreach (array_slice(array_values($nonEmpty), 0, 15) as $r) {
                $a = trim($r[0] ?? '');
                $b = trim($r[1] ?? '');

                if (str_starts_with($a, '-') || str_starts_with($a, '–') || str_starts_with($a, '—')) {
                    $hasDashInA = true;
                }
                if (!empty($b) && is_numeric(str_replace([',', '.'], '', $b)) && !empty(trim($r[2] ?? ''))) {
                    $fmtMulti3 = true;
                }
                if ($hasDashInA && !empty($b) && !is_numeric(str_replace([',', '.'], '', $b))) {
                    $colBHasUnit = true; // colB contains "30 gr" not just "30"
                }
            }

            if (!$fmtMulti3 && $hasDashInA && $colBHasUnit) {
                $fmtMulti2 = true;
            }

            // Also detect if colA has no dash but row count >= 3 and colB numeric -> 3-col mode
            if (!$fmtMulti3 && !$hasDashInA) {
                // Could be mixed: check more thoroughly
                foreach (array_slice(array_values($nonEmpty), 0, 20) as $r) {
                    $a = trim($r[0] ?? '');
                    $b = trim($r[1] ?? '');
                    if (!empty($a) && !empty($b) && is_numeric(str_replace([',', '.'], '', $b)) && empty($r[2])) {
                        // colB is pure number, colC empty -> try single-col mode where " - " is part of name
                        break;
                    }
                    if (!empty($a) && !empty($b) && !empty(trim($r[2] ?? ''))) {
                        $fmtMulti3 = true; break;
                    }
                }
            }

            // ===== PARSE ROWS =====
            foreach ($rows as $row) {
                $colA = trim($row[0] ?? '');
                $colB = trim($row[1] ?? '');
                $colC = trim($row[2] ?? '');

                if (empty($colA) && empty($colB)) { $currentMenu = null; continue; }

                // Clean dash from colA
                $cleanA = $colA;
                $looksLikeIngredient = false;
                if (str_starts_with($colA, '-') || str_starts_with($colA, '–') || str_starts_with($colA, '—')) {
                    $looksLikeIngredient = true;
                    $cleanA = ltrim($colA, '-–— ');
                }

                // ----- MULTI-3 FORMAT -----
                if ($fmtMulti3) {
                    $qty = $this->parseQtyFromString($colB);
                    if (empty($qty) && !empty($colC)) $qty = $this->parseQtyFromString($colC);
                    if ($qty > 0 && $currentMenu && !empty($cleanA)) {
                        $ing = $this->findIngredient($cleanA, $allIngredients, $aliasMap);
                        $grouped[$currentMenu][] = [
                            'ingredient_name' => $cleanA,
                            'qty_grams' => $qty,
                            'ingredient_id' => $ing?->id,
                            'price_per_gram' => (float)($ing->price_per_gram ?? 0),
                            'found' => $ing !== null,
                        ];
                    } elseif (empty($qty) && !empty($cleanA)) {
                        // This is a menu name (no qty)
                        if (!$looksLikeIngredient || empty($currentMenu)) {
                            $currentMenu = $cleanA;
                            if (!isset($grouped[$currentMenu])) $grouped[$currentMenu] = [];
                        }
                    }
                    continue;
                }

                // ----- MULTI-2 FORMAT: -Bahan | 30 gr -----
                if ($fmtMulti2) {
                    if ($looksLikeIngredient && !empty($colB)) {
                        $qty = $this->parseQtyFromString($colB);
                        if ($qty > 0 && $currentMenu) {
                            $ing = $this->findIngredient($cleanA, $allIngredients, $aliasMap);
                            $grouped[$currentMenu][] = [
                                'ingredient_name' => $cleanA,
                                'qty_grams' => $qty,
                                'ingredient_id' => $ing?->id,
                                'price_per_gram' => (float)($ing->price_per_gram ?? 0),
                                'found' => $ing !== null,
                            ];
                        }
                        continue;
                    }
                    // Menu name (no dash)
                    $currentMenu = $cleanA;
                    if (!isset($grouped[$currentMenu])) $grouped[$currentMenu] = [];
                    continue;
                }

                // ----- SINGLE-COL FORMAT -----
                if (empty($colA)) { $currentMenu = null; continue; }
                $lower = strtolower($colA);
                if (in_array($lower, $headerWords)) continue;

                if ($looksLikeIngredient) {
                    $line = $cleanA;
                    $ingName = ''; $qty = 0;

                    if (preg_match('/^(.+?)\s+([\d.,]+)\s*(gr|gram|g|ml|l|liter|kg|pcs|buah|butir|ons|lembar|slice|sdm|sdt)?$/i', $line, $m)) {
                        $ingName = trim($m[1]);
                        $qty = (float) str_replace([',', ' '], '', $m[2]);
                        $u = strtolower($m[3] ?? '');
                        if ($u === 'kg') $qty *= 1000;
                        if (in_array($u, ['liter', 'ltr', 'l'])) $qty *= 1000;
                        if ($u === 'ons') $qty *= 100;
                    } elseif (preg_match('/^(\D+?)([\d.,]+)\s*(gr|gram|g|ml|l|kg|pcs)?$/i', $line, $m)) {
                        $ingName = trim($m[1]);
                        $qty = (float) str_replace([',', ' '], '', $m[2]);
                        $u = strtolower($m[3] ?? '');
                        if ($u === 'kg') $qty *= 1000;
                    } else {
                        $parts = preg_split('/\s+/', $line);
                        if (count($parts) >= 2) {
                            $qty = (float) preg_replace('/[^0-9.]/', '', end($parts));
                            $ingName = trim(implode(' ', array_slice($parts, 0, -1)));
                        }
                    }

                    if (!empty($ingName) && $qty > 0 && $currentMenu) {
                        $ing = $this->findIngredient($ingName, $allIngredients, $aliasMap);
                        $grouped[$currentMenu][] = [
                            'ingredient_name' => $ingName,
                            'qty_grams' => $qty,
                            'ingredient_id' => $ing?->id,
                            'price_per_gram' => (float)($ing->price_per_gram ?? 0),
                            'found' => $ing !== null,
                        ];
                    }
                } else {
                    $currentMenu = $colA;
                    if (!isset($grouped[$currentMenu])) $grouped[$currentMenu] = [];
                }
            }

            // ===== SAVE TO DATABASE =====
            if (empty($grouped)) {
                return back()->with('error', 'Tidak ada data valid dalam file. Pastikan format sesuai.');
            }

            $stats = ['created' => 0, 'updated' => 0, 'missing' => []];
            $category = $request->input('category', 'Main Course');
            $targetFc = (float) $request->input('target_fc', 30);

            DB::beginTransaction();
            foreach ($grouped as $menuName => $items) {
                if (empty($items)) continue;

                $existing = Recipe::ownedBy($userId)->where('name', $menuName)->first();
                $recipeData = [
                    'user_id' => $userId,
                    'name' => $menuName,
                    'category' => $category,
                    'target_fc' => $targetFc,
                    'selling_price' => 0,
                    'notes' => 'Imported',
                ];

                if ($existing) {
                    $recipe = $existing;
                    $recipe->update($recipeData);
                    $recipe->items()->delete();
                    $stats['updated']++;
                } else {
                    $recipe = Recipe::create($recipeData);
                    $stats['created']++;
                }

                foreach ($items as $item) {
                    if (!$item['found'] || !$item['ingredient_id']) {
                        $stats['missing'][] = $item['ingredient_name'] . ' (' . $menuName . ')';
                        continue;
                    }

                    $ing = $allIngredients->firstWhere('id', $item['ingredient_id']);
                    $cost = round($item['qty_grams'] * ($ing->price_per_gram ?? 0), 2);
                    RecipeItem::create([
                        'recipe_id' => $recipe->id,
                        'ingredient_id' => $item['ingredient_id'],
                        'qty_grams' => $item['qty_grams'],
                        'cost' => $cost,
                    ]);
                }

                $recipe->calculateCost();
                $recipe->save();
            }
            DB::commit();

            $msg = "✅ Berhasil import {$stats['created']} menu baru, {$stats['updated']} menu diupdate.";
            if (!empty($stats['missing'])) {
                $missingNames = array_unique(array_map(fn($m) => explode(' (', $m)[0], $stats['missing']));
                $msg .= " ⏭️ " . count($missingNames) . " bahan dilewati (tidak ada di database): " . implode(', ', array_slice($missingNames, 0, 15));
                if (count($missingNames) > 15) $msg .= ', +' . (count($missingNames) - 15) . ' lainnya';
            }

            return redirect()->route('cogs.recipes')->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    // ===================== PARSE CSV (AJAX) — MODERN =====================
    public function parseCSV(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:5120']);
        $userId = auth()->id();
        try {
            $file = $request->file('file');
            $ext = strtolower($file->getClientOriginalExtension());
            $rows = [];
            if (in_array($ext, ['xlsx', 'xls'])) {
                $rows = IOFactory::load($file->getPathname())->getActiveSheet()->toArray();
            } else {
                $h = fopen($file->getPathname(), 'r');
                while (($l = fgets($h)) !== false) {
                    $l = preg_replace('/^\xEF\xBB\xBF/', '', trim($l));
                    $rows[] = [$l];
                }
                fclose($h);
            }

            $allIngredients = Ingredient::ownedBy($userId)->orderBy('name')->get();
            $aliasMap = $this->getAliasMap();
            $headerWords = ['menu', 'resep', 'nama menu', 'name', 'recipe', 'bahan', 'ingredient'];

            $grouped = [];
            $currentMenu = null;

            // Detect format
            $fmtMulti2 = false;
            $hasDashInA = false;
            $colBHasUnit = false;
            $nonEmpty = array_filter($rows, fn($r) => !empty(trim($r[0] ?? '')));
            foreach (array_slice(array_values($nonEmpty), 0, 15) as $r) {
                $a = trim($r[0] ?? '');
                $b = trim($r[1] ?? '');
                if (str_starts_with($a, '-') || str_starts_with($a, '–') || str_starts_with($a, '—')) $hasDashInA = true;
                if ($hasDashInA && !empty($b) && !is_numeric(str_replace([',', '.'], '', $b))) $colBHasUnit = true;
            }
            $fmtMulti2 = $hasDashInA && $colBHasUnit;

            foreach ($rows as $row) {
                $colA = trim($row[0] ?? '');
                $colB = trim($row[1] ?? '');
                if (empty($colA) && empty($colB)) { $currentMenu = null; continue; }

                $cleanA = $colA;
                $looksLikeIngredient = false;
                if (str_starts_with($colA, '-') || str_starts_with($colA, '–') || str_starts_with($colA, '—')) {
                    $looksLikeIngredient = true;
                    $cleanA = ltrim($colA, '-–— ');
                }

                if ($fmtMulti2) {
                    if ($looksLikeIngredient && !empty($colB)) {
                        $qty = $this->parseQtyFromString($colB);
                        if ($qty > 0 && $currentMenu) {
                            $ing = $this->findIngredient($cleanA, $allIngredients, $aliasMap);
                            $grouped[$currentMenu][] = [
                                'ingredient_name' => $cleanA,
                                'qty_grams' => $qty,
                                'ingredient_id' => $ing?->id,
                                'price_per_gram' => (float)($ing->price_per_gram ?? 0),
                                'found' => $ing !== null,
                            ];
                        }
                        continue;
                    }
                    $currentMenu = $cleanA;
                    if (!isset($grouped[$currentMenu])) $grouped[$currentMenu] = [];
                    continue;
                }

                // Single-col
                if (empty(trim($colA))) { $currentMenu = null; continue; }
                if (in_array(strtolower($colA), $headerWords)) continue;

                if ($looksLikeIngredient) {
                    $line = $cleanA;
                    $ingName = ''; $qty = 0;
                    if (preg_match('/^(.+?)\s+([\d.,]+)\s*(gr|gram|g|ml|l|liter|kg|pcs|buah|butir|ons)?\s*$/i', $line, $m)) {
                        $ingName = trim($m[1]); $qty = (float) str_replace([',', ' '], '', $m[2]);
                        $u = strtolower($m[3] ?? ''); if ($u === 'kg') $qty *= 1000; if (in_array($u, ['liter','ltr','l'])) $qty *= 1000;
                    } elseif (preg_match('/^(\D+?)([\d.,]+)\s*(gr|gram|g|ml|l|kg)?\s*$/i', $line, $m)) {
                        $ingName = trim($m[1]); $qty = (float) str_replace([',', ' '], '', $m[2]);
                        $u = strtolower($m[3] ?? ''); if ($u === 'kg') $qty *= 1000;
                    } else {
                        $parts = preg_split('/\s+/', $line);
                        if (count($parts) >= 2) { $qty = (float) preg_replace('/[^0-9.]/', '', end($parts)); $ingName = trim(implode(' ', array_slice($parts, 0, -1))); }
                    }
                    if (!empty($ingName) && $qty > 0 && $currentMenu) {
                        $ing = $this->findIngredient($ingName, $allIngredients, $aliasMap);
                        $grouped[$currentMenu][] = [
                            'ingredient_name' => $ingName,
                            'qty_grams' => $qty,
                            'ingredient_id' => $ing?->id,
                            'price_per_gram' => (float)($ing->price_per_gram ?? 0),
                            'found' => $ing !== null,
                        ];
                    }
                } else {
                    $currentMenu = $colA;
                    if (!isset($grouped[$currentMenu])) $grouped[$currentMenu] = [];
                }
            }

            return response()->json([
                'success' => true,
                'data' => $grouped,
                'all_ingredients' => $allIngredients->map(fn($i) => ['id' => $i->id, 'name' => $i->name, 'price_per_gram' => (float)($i->price_per_gram ?? 0)]),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }
// ===================== IMPORT FILE (SAVE & REDIRECT) — MODERN =====================
    public function importRecipesViaFile(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:5120']);
        $userId = auth()->id();

        try {
            $file = $request->file('file');
            $rows = [];

            $ext = $file->getClientOriginalExtension();
            if (in_array($ext, ['xlsx', 'xls'])) {
                $spreadsheet = IOFactory::load($file->getPathname());
                $rows = $spreadsheet->getActiveSheet()->toArray();
            } else {
                $handle = fopen($file->getPathname(), 'r');
                while (($line = fgets($handle)) !== false) {
                    $line = preg_replace('/^\xEF\xBB\xBF/', '', trim($line));
                    $rows[] = [$line];
                }
                fclose($handle);
            }

            $allIngredients = Ingredient::ownedBy($userId)->orderBy('name')->get();
            $aliasMap = $this->getAliasMap();
            $headerWords = ['menu', 'resep', 'nama menu', 'name', 'recipe', 'bahan', 'ingredient', 'qty', 'jumlah', 'gramasi'];

            $grouped = [];
            $currentMenu = null;

            // Detect format
            $fmtMulti2 = false;
            $hasDashInA = false;
            $colBHasUnit = false;
            $nonEmpty = array_filter($rows, fn($r) => !empty(trim($r[0] ?? '')));
            foreach (array_slice(array_values($nonEmpty), 0, 15) as $r) {
                $a = trim($r[0] ?? '');
                $b = trim($r[1] ?? '');
                if (str_starts_with($a, '-') || str_starts_with($a, '–') || str_starts_with($a, '—')) $hasDashInA = true;
                if ($hasDashInA && !empty($b) && !is_numeric(str_replace([',', '.'], '', $b))) $colBHasUnit = true;
            }
            $fmtMulti2 = $hasDashInA && $colBHasUnit;

            foreach ($rows as $row) {
                $colA = trim($row[0] ?? '');
                $colB = trim($row[1] ?? '');
                if (empty($colA) && empty($colB)) { $currentMenu = null; continue; }

                $cleanA = $colA;
                $looksLikeIngredient = false;
                if (str_starts_with($colA, '-') || str_starts_with($colA, '–') || str_starts_with($colA, '—')) {
                    $looksLikeIngredient = true;
                    $cleanA = ltrim($colA, '-–— ');
                }

                // ----- 2-COL FORMAT: -Bahan | 30 gr -----
                if ($fmtMulti2) {
                    if ($looksLikeIngredient && !empty($colB)) {
                        $qty = $this->parseQtyFromString($colB);
                        if ($qty > 0 && $currentMenu) {
                            $ing = $this->findIngredient($cleanA, $allIngredients, $aliasMap);
                            $grouped[$currentMenu][] = [
                                'ingredient_name' => $cleanA,
                                'qty_grams' => $qty,
                                'ingredient_id' => $ing?->id,
                                'price_per_gram' => (float)($ing->price_per_gram ?? 0),
                                'found' => $ing !== null,
                            ];
                        }
                        continue;
                    }
                    $currentMenu = $cleanA;
                    if (!isset($grouped[$currentMenu])) $grouped[$currentMenu] = [];
                    continue;
                }

                // ----- SINGLE-COL FORMAT -----
                if (empty($colA)) { $currentMenu = null; continue; }
                $lower = strtolower($colA);
                if (in_array($lower, $headerWords)) continue;

                if ($looksLikeIngredient) {
                    $line = $cleanA;
                    $ingName = ''; $qty = 0;

                    if (preg_match('/^(.+?)\s+([\d.,]+)\s*(gr|gram|g|ml|l|liter|kg|pcs|buah|butir|ons|lembar|slice|sdm|sdt)?$/i', $line, $m)) {
                        $ingName = trim($m[1]); $qty = (float) str_replace([',', ' '], '', $m[2]);
                        $u = strtolower($m[3] ?? ''); if ($u === 'kg') $qty *= 1000;
                        if (in_array($u, ['liter', 'ltr', 'l'])) $qty *= 1000;
                    } elseif (preg_match('/^(\D+?)([\d.,]+)\s*(gr|gram|g|ml|l|kg|pcs)?$/i', $line, $m)) {
                        $ingName = trim($m[1]); $qty = (float) str_replace([',', ' '], '', $m[2]);
                        $u = strtolower($m[3] ?? ''); if ($u === 'kg') $qty *= 1000;
                    } else {
                        $parts = preg_split('/\s+/', $line);
                        if (count($parts) >= 2) {
                            $qty = (float) preg_replace('/[^0-9.]/', '', end($parts));
                            $ingName = trim(implode(' ', array_slice($parts, 0, -1)));
                        }
                    }

                    if (!empty($ingName) && $qty > 0 && $currentMenu) {
                        $ing = $this->findIngredient($ingName, $allIngredients, $aliasMap);
                        $grouped[$currentMenu][] = [
                            'ingredient_name' => $ingName,
                            'qty_grams' => $qty,
                            'ingredient_id' => $ing?->id,
                            'price_per_gram' => (float)($ing->price_per_gram ?? 0),
                            'found' => $ing !== null,
                        ];
                    }
                } else {
                    $currentMenu = $colA;
                    if (!isset($grouped[$currentMenu])) $grouped[$currentMenu] = [];
                }
            }

            // === SAVE ===
            if (empty($grouped)) {
                return back()->with('error', 'Tidak ada data valid dalam file. Pastikan format sesuai.');
            }

            $stats = ['created' => 0, 'updated' => 0, 'missing' => []];
            $category = $request->input('category', 'Main Course');
            $targetFc = (float) $request->input('target_fc', 30);

            DB::beginTransaction();
            foreach ($grouped as $menuName => $items) {
                if (empty($items)) continue;

                $existing = Recipe::ownedBy($userId)->where('name', $menuName)->first();
                $recipeData = [
                    'user_id' => $userId,
                    'name' => $menuName,
                    'category' => $category,
                    'target_fc' => $targetFc,
                    'selling_price' => 0,
                    'notes' => 'Imported',
                ];

                if ($existing) {
                    $recipe = $existing;
                    $recipe->update($recipeData);
                    $recipe->items()->delete();
                    $stats['updated']++;
                } else {
                    $recipe = Recipe::create($recipeData);
                    $stats['created']++;
                }

                foreach ($items as $item) {
                    if (!$item['found'] || !$item['ingredient_id']) {
                        $stats['missing'][] = $item['ingredient_name'];
                        continue;
                    }

                    $ing = $allIngredients->firstWhere('id', $item['ingredient_id']);
                    $cost = round($item['qty_grams'] * ($ing->price_per_gram ?? 0), 2);
                    RecipeItem::create([
                        'recipe_id' => $recipe->id,
                        'ingredient_id' => $item['ingredient_id'],
                        'qty_grams' => $item['qty_grams'],
                        'cost' => $cost,
                    ]);
                }

                $recipe->calculateCost();
                $recipe->save();
            }
            DB::commit();

            $msg = "✅ Berhasil import {$stats['created']} menu baru, {$stats['updated']} menu diupdate.";
            if (!empty($stats['missing'])) {
                $missingNames = array_unique($stats['missing']);
                $msg .= " ⏭️ " . count($missingNames) . " bahan dilewati (tidak ada di database): " . implode(', ', array_slice($missingNames, 0, 15));
                if (count($missingNames) > 15) $msg .= ', +' . (count($missingNames) - 15) . ' lainnya';
            }

            return redirect()->route('cogs.recipes')->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    // ===================== SAVE ALL MENUS =====================
    public function saveAllMenus(Request $request)
    {
        $userId = auth()->id();
        $data = json_decode($request->input('data', '{}'), true);
        if (empty($data)) {
            return response()->json(['success' => false, 'error' => 'No data received']);
        }

        $allIngredients = Ingredient::ownedBy($userId)->orderBy('name')->get();
        $lookup = [];
        foreach ($allIngredients as $ing) { $lookup[strtolower($ing->name)] = $ing; }

        $stats = ['created' => 0, 'updated' => 0, 'missing' => []];
        DB::beginTransaction();
        try {
            foreach ($data as $menuName => $items) {
                if (empty($items)) continue;
                $menuName = trim($menuName);

                $existing = Recipe::ownedBy($userId)->where('name', $menuName)->first();
                $recipeData = [
                    'user_id' => $userId,
                    'name' => $menuName,
                    'category' => request('category', 'Main Course'),
                    'target_fc' => (float) request('target_fc', 30),
                    'selling_price' => 0,
                    'notes' => 'Imported',
                ];

                if ($existing) { $recipe = $existing; $recipe->update($recipeData); $recipe->items()->delete(); $stats['updated']++; }
                else { $recipe = Recipe::create($recipeData); $stats['created']++; }

                foreach ($items as $item) {
                    $ingredientId = $item['ingredient_id'] ?? null;
                    $qty = (float) ($item['qty_grams'] ?? 0);
                    if (!$ingredientId || $qty <= 0) continue;

                    $ing = $allIngredients->firstWhere('id', $ingredientId);
                    if (!$ing) continue;

                    $cost = round($qty * ($ing->price_per_gram ?? 0), 2);
                    RecipeItem::create([
                        'recipe_id' => $recipe->id,
                        'ingredient_id' => $ingredientId,
                        'qty_grams' => $qty,
                        'cost' => $cost,
                    ]);
                }
                $recipe->calculateCost();
                $recipe->save();
            }
            DB::commit();
            $msg = "✅ Berhasil import {$stats['created']} menu baru, {$stats['updated']} menu diupdate.";
            return redirect()->route('cogs.recipes')->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
public function showRecipe(Recipe $recipe)
    {
        if ($recipe->user_id !== auth()->id()) abort(403);
        $recipe->load('items.ingredient');
        return view('modules.cogs.recipe-detail', compact('recipe'));
    }

    // ===================== EXPORT =====================
    public function export()
    {
        $userId = auth()->id();
        $ingredients = Ingredient::ownedBy($userId)->orderBy('name')->get();

        $callback = function () use ($ingredients) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($f, ['Nama', 'Satuan', 'Harga Dasar', 'Loss%', 'Yield%', 'Harga After Loss', 'Harga/Gram', 'Keterangan']);
            foreach ($ingredients as $ing) {
                fputcsv($f, [$ing->name, $ing->unit, $ing->base_price, $ing->loss_percent, $ing->yield_percent, $ing->price_after_loss, $ing->price_per_gram, $ing->notes]);
            }
            fclose($f);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="cogs_data_export.csv"',
        ]);
    }
}
