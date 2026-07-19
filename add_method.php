<?php
$code = file_get_contents("app/Http/Controllers/CogsController.php");

$newMethod = <<<'METHOD'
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
            return response()->json(['success' => true, 'created' => $stats['created'], 'updated' => $stats['updated']]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

METHOD;

$pos = strpos($code, "public function showRecipe");
if ($pos === false) die("showRecipe not found\n");
$code = substr_replace($code, $newMethod, $pos, 0);
file_put_contents("app/Http/Controllers/CogsController.php", $code);
echo "Method added\n";
passthru("php -l app/Http/Controllers/CogsController.php 2>&1");
