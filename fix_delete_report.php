<?php
// Add route
$file = "routes/web.php";
$code = file_get_contents($file);
$route = "        Route::delete('/delete-report', [App\Http\Controllers\HppController::class, 'deleteReport'])->name('delete-report');\n";
$pos = strpos($code, "Route::post('/generate-report'");
if ($pos === false) { echo "route not found\n"; exit(1); }
$code = substr_replace($code, $route, $pos, 0);
file_put_contents($file, $code);
echo "Route added\n";

// Add method to controller
$ctrl = "app/Http/Controllers/HppController.php";
$ccode = file_get_contents($ctrl);
$method = "\n\n    public function deleteReport(Request \$request)\n";
$method .= "    {\n";
$method .= "        \$userId = auth()->id();\n";
$method .= "        \$year = (int) \$request->input('year', now()->year);\n";
$method .= "        \$month = (int) \$request->input('month', now()->month);\n";
$method .= "        \$report = HppReport::ownedBy(\$userId)->period(\$year, \$month)->first();\n";
$method .= "        if (\$report) { \$report->delete(); }\n";
$method .= "        return redirect()->route('hpp.index')->with('success', \"Laporan \$month/\$year berhasil dihapus!\");\n";
$method .= "    }";

$pos = strrpos($ccode, "}");
$ccode = substr_replace($ccode, $method, $pos, 0);
file_put_contents($ctrl, $ccode);
echo "Method added\n";
passthru("php -l $ctrl 2>&1");
