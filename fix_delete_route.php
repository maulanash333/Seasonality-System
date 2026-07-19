<?php
// Change from DELETE to POST
$code = file_get_contents("routes/web.php");
$code = str_replace(
    "Route::delete('/delete-report', [App\Http\Controllers\HppController::class, 'deleteReport'])->name('delete-report');",
    "        Route::post('/delete-report', [App\Http\Controllers\HppController::class, 'deleteReport'])->name('delete-report');",
    $code
);
file_put_contents("routes/web.php", $code);

// Update form from DELETE to POST
$code2 = file_get_contents("resources/views/modules/hpp/dashboard.blade.php");
$code2 = str_replace(
    '@csrf @method("DELETE")',
    '@csrf',
    $code2
);
file_put_contents("resources/views/modules/hpp/dashboard.blade.php", $code2);
echo "Done\n";
