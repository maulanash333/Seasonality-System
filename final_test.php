<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$userId = 1;
$file = 'D:/PROJECT/SEASONALITY SYSTEM/DATABASE/Rekap_Resep_Masakan_Jepang_V3.xlsx';

// TEST 1: raw parsing (skip controller)
echo "=== TEST 1: RAW PARSE ===\n";
use PhpOffice\PhpSpreadsheet\IOFactory;
$rows = IOFactory::load($file)->getActiveSheet()->toArray();

$fmtMulti2 = false;
$hasDashInA = false;
$colBHasUnit = false;
$nonEmpty = array_filter($rows, fn($r) => !empty(trim($r[0] ?? '')));
foreach (array_slice(array_values($nonEmpty), 0, 15) as $r) {
    $a = trim($r[0] ?? ''); $b = trim($r[1] ?? '');
    if (str_starts_with($a, '-') || str_starts_with($a, '–')) $hasDashInA = true;
    if ($hasDashInA && !empty($b) && !is_numeric(str_replace([',','.'], '', $b))) $colBHasUnit = true;
}
$fmtMulti2 = $hasDashInA && $colBHasUnit;
echo "fmtMulti2: " . ($fmtMulti2 ? 'YES' : 'NO') . "\n";

// TEST 2: controller method
echo "\n=== TEST 2: CONTROLLER importRecipes ===\n";
$uploadedFile = new Illuminate\Http\UploadedFile(
    $file, basename($file),
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    null, true
);
$req = new Illuminate\Http\Request();
$req->setMethod('POST');
$req->merge(['category' => 'main', 'target_fc' => 30]);
$req->files->set('file', $uploadedFile);
$req->setUserResolver(function() use ($userId) {
    $u = App\Models\User::find($userId);
    \Illuminate\Support\Facades\Auth::setUser($u);
    return $u;
});

$controller = new App\Http\Controllers\CogsController();

try {
    $result = $controller->importRecipes($req);
    echo "Result: " . get_class($result) . "\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "FILE: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "\n--- DB STATE ---\n";
echo "Recipes: " . App\Models\Recipe::count() . "\n";
echo "Items: " . App\Models\RecipeItem::count() . "\n";
