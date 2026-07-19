<?php
$file = "routes/web.php";
$code = file_get_contents($file);
$needle = "Route::post('/recipes/import-file'";
$newRoute = "Route::post('/recipes/save-all', [App\Http\Controllers\CogsController::class, 'saveAllMenus'])->name('recipes.save-all');\n        ";
$pos = strpos($code, $needle);
if ($pos === false) die("not found\n");
$code = substr_replace($code, $newRoute, $pos, 0);
file_put_contents($file, $code);
echo "Route added\n";
