<?php
$code = file_get_contents("routes/web.php");
$code = str_replace(
    'Route::post("/sales/import", [App\Http\Controllers\HppController::class, "importSales"])->name("sales.import.process");',
    '        Route::post("/sales/import", [App\Http\Controllers\HppController::class, "importSales"])->name("sales.import.process");',
    $code
);
$code = str_replace(
    '                Route::get("/sales/import", [App\Http\Controllers\HppController::class, "importSalesForm"])->name("sales.import");',
    '        Route::get("/sales/import", [App\Http\Controllers\HppController::class, "importSalesForm"])->name("sales.import");',
    $code
);
// Fix generate-report to be inside the group
$code = str_replace(
    'Route::post('/generate-report', [App\Http\Controllers\HppController::class, 'generateReport'])->name('generate-report');',
    '        Route::post('/generate-report', [App\Http\Controllers\HppController::class, 'generateReport'])->name('generate-report');',
    $code
);
file_put_contents("routes/web.php", $code);
echo "Fixed\n";
