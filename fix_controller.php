<?php
// Fix script: replace parseCSV method
$code = file_get_contents('app/Http/Controllers/CogsController.php');
$start = strpos($code, '// ===================== PARSE CSV ONLY (AJAX) =====================');
$end = strpos($code, '// ===================== IMPORT FILE (SAVE & REDIRECT) =====================', $start);
$before = substr($code, 0, $start);
$after = substr($code, $end);

$newMethod = <<<'METHOD'
    // ===================== PARSE CSV ONLY (AJAX) =====================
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
            $lookup = [];
            foreach ($allIngredients as $ing) {
                $lookup[strtolower($ing->name)] = $ing;
            }

            $aliases = [
                'nasi' => 'White Rice', 'beras' => 'White Rice',
                'telur' => 'Whole Egg', 'telur ayam' => 'Whole Egg',
                'bawang merah' => 'Indonesian Shallot', 'bawang putih' => 'Garlic', 'bawang' => 'Garlic',
                'bawang bombay' => 'Yellow Onion',
                'kecap manis' => 'Kecap Manis', 'kecap asin' => 'Kecap Asin',
                'daging sapi' => 'Ground Beef', 'daging' => 'Ground Beef',
                'santan' => 'Coconut', 'santan kelapa' => 'Coconut', 'kelapa' => 'Coconut',
                'cabai merah' => 'Red Chili', 'cabe merah' => 'Red Chili',
                'cabai rawit' => "Bird's Eye Chili", 'cabe rawit' => "Bird's Eye Chili",
                'cabai' => 'Red Chili', 'cabe' => 'Red Chili',
                'jahe' => 'Ginger', 'kunyit' => 'Turmeric Fresh',
                'lengkuas' => 'Galangal', 'kencur' => 'Fingerroot',
                'daun jeruk' => 'Kaffir Lime Leaves',
                'daun salam' => 'Bay Leaves (Fresh)', 'daun bawang' => 'Spring Onion',
                'garam' => 'Salt', 'gula' => 'White Sugar', 'gula pasir' => 'White Sugar',
                'gula merah' => 'Brown Sugar',
                'merica' => 'Black Pepper', 'lada' => 'Black Pepper',
                'minyak' => 'Palm Oil', 'minyak goreng' => 'Palm Oil',
                'tepung' => 'All Purpose Flour', 'terigu' => 'All Purpose Flour',
                'maizena' => 'Corn Flour (Maizena)',
                'susu' => 'UHT Milk', 'mentega' => 'Unsalted Butter',
                'keju' => 'Cheddar', 'kentang' => 'Potato', 'wortel' => 'Carrot',
                'tomat' => 'Tomato', 'timun' => 'Cucumber', 'buncis' => 'Green Beans',
                'sawi' => 'Mustard Greens', 'pokcoy' => 'Bok Choy',
                'bayam' => 'Spinach', 'kangkung' => 'Water Spinach (Kangkung)',
                'kol' => 'Cabbage', 'kubis' => 'Cabbage', 'brokoli' => 'Broccoli',
                'tempe' => 'Tempe', 'tahu' => 'Tahu Putih',
                'ayam' => 'Whole Chicken', 'daging ayam' => 'Chicken Breast',
                'kecap ikan' => 'Fish Sauce', 'saus tiram' => 'Oyster Sauce',
                'sambal' => 'Sambal',
                'serai' => 'Lemongrass', 'pandan' => 'Pandan Leaves',
                'cengkeh' => 'Clove', 'kayu manis' => 'Cinnamon', 'pala' => 'Nutmeg',
                'kapulaga' => 'Cardamom', 'ketumbar' => 'Coriander Seed', 'jinten' => 'Cumin',
                'kacang tanah' => 'Peanut', 'kacang merah' => 'Red Bean',
                'kacang hijau' => 'Green Bean', 'kacang arab' => 'Chickpea',
                'vanili' => 'Vanilla Extract', 'ragi' => 'Instant Yeast',
                'singkong' => 'Cassava', 'talas' => 'Taro', 'ubi' => 'Sweet Potato',
                'kacang mete' => 'Cashew', 'wijen' => 'Sesame Seed',
                'kismis' => 'Raisin', 'kurma' => 'Date',
                'coklat bubuk' => 'Cocoa Powder', 'baking powder' => 'Baking Powder',
                'baking soda' => 'Baking Soda',
            ];

            $grouped = [];
            $currentMenu = null;
            $headerWords = ['menu','resep','nama menu','name','recipe','bahan','ingredient','qty','jumlah','gramasi'];

            foreach ($rows as $row) {
                $cell = trim($row[0] ?? '');
                if (empty($cell)) { $currentMenu = null; continue; }
                if (in_array(strtolower($cell), $headerWords)) continue;

                if ($cell[0] === '-' || $cell[0] === '–' || $cell[0] === '—') {
                    $line = ltrim($cell, '-–— ');
                    $ingName = ''; $qty = 0;

                    if (preg_match('/^(.+?)\s+([\d.,]+)\s*(gr|gram|g|ml|l|liter|kg|pcs|buah|butir|ons)?\s*$/i', $line, $m)) {
                        $ingName = trim($m[1]); $qty = (float) str_replace([',', ' '], '', $m[2]);
                        $u = strtolower($m[3] ?? '');
                        if ($u === 'kg') $qty *= 1000;
                        if (in_array($u, ['liter','ltr','l'])) $qty *= 1000;
                        if ($u === 'ons') $qty *= 100;
                    } elseif (preg_match('/^(\D+?)([\d.,]+)\s*(gr|gram|g|ml|l|kg)?\s*$/i', $line, $m)) {
                        $ingName = trim($m[1]); $qty = (float) str_replace([',', ' '], '', $m[2]);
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
                        $sn = strtolower(trim($ingName));
                        $found = null;
                        if (isset($aliases[$sn]) && isset($lookup[strtolower($aliases[$sn])])) {
                            $found = $lookup[strtolower($aliases[$sn])];
                        }
                        if (!$found && isset($lookup[$sn])) {
                            $found = $lookup[$sn];
                        }
                        if (!$found) {
                            foreach ($lookup as $k => $v) {
                                if (str_contains($k, $sn) || str_contains($sn, $k)) {
                                    $found = $v; break;
                                }
                            }
                        }
                        if (!$found) {
                            foreach ($aliases as $key => $val) {
                                if ((str_contains($sn, $key) || str_contains($key, $sn)) && isset($lookup[strtolower($val)])) {
                                    $found = $lookup[strtolower($val)]; break;
                                }
                            }
                        }
                        $grouped[$currentMenu][] = [
                            'ingredient_name' => $ingName,
                            'qty_grams' => $qty,
                            'ingredient_id' => $found?->id,
                            'price_per_gram' => (float)($found->price_per_gram ?? 0),
                            'found' => $found !== null,
                        ];
                    }
                } else {
                    $currentMenu = $cell;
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

METHOD;

$newCode = $before . $newMethod . $after;
file_put_contents('app/Http/Controllers/CogsController.php', $newCode);
echo "Done. Checking syntax...\n";
passthru('php -l app/Http/Controllers/CogsController.php 2>&1');
