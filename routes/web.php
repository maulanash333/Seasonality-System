<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Absensi\AttendanceController as AbsensiController;
use App\Http\Controllers\Absensi\Admin\DashboardController as AbsensiDashboardController;
use App\Http\Controllers\Absensi\Admin\EmployeeController as AbsensiEmployeeController;
use App\Http\Controllers\Absensi\Admin\AttendanceController as AbsensiAttendanceController;
use App\Http\Controllers\Absensi\Admin\ExportController as AbsensiExportController;
use App\Http\Controllers\Absensi\Admin\SettingsController as AbsensiSettingsController;
use App\Http\Controllers\Absensi\Admin\SuperAdminController as SuperAdminController;
use App\Http\Controllers\Stock\DashboardController as StockDashboardController;
use App\Http\Controllers\Stock\InventoryController as StockInventoryController;
use App\Http\Controllers\Stock\LedgerController as StockLedgerController;
use App\Http\Controllers\Stock\AnalyticsController as StockAnalyticsController;
use App\Http\Controllers\Stock\Admin\DataController as StockDataController;
use App\Http\Controllers\Stock\Admin\InventoryController as StockAdminInventoryController;
use App\Http\Controllers\Stock\Admin\UserController as StockUserController;
use Illuminate\Support\Facades\Route;

// ===== LANDING =====
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }
    return view('welcome');
});

// ===== DASHBOARD =====
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ===== AUTHENTICATED =====
Route::middleware('auth')->group(function () {

    // --- PROFILE ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================================
    // 1. MODULE: ABSENSI (Attendance)
    // ==========================================
    Route::prefix('absensi')->name('absensi.')->group(function () {
        // Public attendance (no login required for selfie)
        Route::get('/', [AbsensiController::class, 'create'])->withoutMiddleware('auth')->name('create');
        Route::post('/', [AbsensiController::class, 'store'])->withoutMiddleware('auth')->name('store');

        // Admin
        Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
            Route::get('/', [AbsensiDashboardController::class, 'index'])->name('dashboard');
            Route::resource('employees', AbsensiEmployeeController::class)->except(['show']);
            Route::get('/employees/{employee}/attendance', [AbsensiEmployeeController::class, 'attendance'])->name('employees.attendance');
            Route::get('/attendance', [AbsensiAttendanceController::class, 'index'])->name('attendance.index');
            Route::get('/attendance/data', [AbsensiAttendanceController::class, 'data'])->name('attendance.data');
            Route::get('/export/excel', [AbsensiExportController::class, 'excel'])->name('export.excel');
            Route::get('/export/csv', [AbsensiExportController::class, 'csv'])->name('export.csv');
            Route::get('/settings', [AbsensiSettingsController::class, 'index'])->name('settings');
            Route::post('/settings', [AbsensiSettingsController::class, 'update'])->name('settings.update');
        });
    });

    // ==========================================
    // 2. MODULE: STOCK OPNAME
    // ==========================================
    Route::prefix('stock')->name('stock.')->group(function () {
        // Dashboard Stock
        Route::get('/dashboard', [StockDashboardController::class, 'index'])->name('dashboard');

        // Out Stock
        Route::get('/out-stock', [StockLedgerController::class, 'index'])->name('out-stock.index');
        Route::post('/out-stock', [StockLedgerController::class, 'store'])->name('out-stock.store');
        Route::get('/out-stock/today', [StockLedgerController::class, 'today'])->name('out-stock.today');
        Route::get('/out-stock/ledger', [StockLedgerController::class, 'byDate'])->name('out-stock.ledger');

        // General Stock
        Route::get('/general-stock', [StockInventoryController::class, 'general'])->name('general-stock.index');
        Route::get('/general-stock/data', [StockInventoryController::class, 'generalData'])->name('general-stock.data');

        // Data Import/Export
        Route::get('/data/import', [StockDataController::class, 'importForm'])->name('data.import');
        Route::post('/data/import', [StockDataController::class, 'import'])->name('data.import.process');
        Route::get('/data/export', [StockDataController::class, 'export'])->name('data.export');
        Route::get('/data/template', [StockDataController::class, 'template'])->name('data.template');
        Route::delete('/data/clear', [StockDataController::class, 'destroyAll'])->name('data.clear');

        // Analytics
        Route::get('/analytics', [StockAnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/analytics/summary', [StockAnalyticsController::class, 'summary'])->name('analytics.summary');
        Route::get('/analytics/trend', [StockAnalyticsController::class, 'trend'])->name('analytics.trend');
        Route::get('/analytics/top-items', [StockAnalyticsController::class, 'topItems'])->name('analytics.top-items');

        // Admin CRUD
        Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
            Route::resource('inventory', StockAdminInventoryController::class)->except(['show']);
            Route::resource('users', StockUserController::class);
        });
    });

    // ==========================================
    // 3. MODULE: COGS
    // ==========================================
    Route::prefix('cogs')->name('cogs.')->group(function () {
        Route::get('/', [App\Http\Controllers\CogsController::class, 'index'])->name('index');
        Route::get('/ingredients', [App\Http\Controllers\CogsController::class, 'ingredients'])->name('ingredients');
        Route::post('/ingredients', [App\Http\Controllers\CogsController::class, 'storeIngredient'])->name('ingredients.store');
        Route::post('/ingredients/{ingredient}', [App\Http\Controllers\CogsController::class, 'updateIngredient'])->name('ingredients.update');
        Route::delete('/ingredients/{ingredient}', [App\Http\Controllers\CogsController::class, 'destroyIngredient'])->name('ingredients.destroy');
        Route::post('/clear-all', [App\Http\Controllers\CogsController::class, 'clearAllData'])->name('clear-all');
        Route::get('/import', [App\Http\Controllers\CogsController::class, 'importForm'])->name('import');
        Route::post('/import', [App\Http\Controllers\CogsController::class, 'import'])->name('import.process');
        Route::get('/template', [App\Http\Controllers\CogsController::class, 'template'])->name('template');
        Route::get('/recipes', [App\Http\Controllers\CogsController::class, 'recipes'])->name('recipes');
        Route::get('/recipes/import', [App\Http\Controllers\CogsController::class, 'importRecipesForm'])->name('recipes.import');
        Route::post('/recipes/import', [App\Http\Controllers\CogsController::class, 'importRecipes'])->name('recipes.import.process');
        Route::post('/import-direct', [App\Http\Controllers\CogsController::class, 'importRecipesViaFile'])->name('import-file-direct');
        Route::post('/recipes/save-all', [App\Http\Controllers\CogsController::class, 'saveAllMenus'])->name('recipes.save-all');
        Route::post('/recipes/parse-csv', [App\Http\Controllers\CogsController::class, 'parseCSV'])->name('recipes.parse-csv');
        Route::get('/recipes/create', [App\Http\Controllers\CogsController::class, 'createRecipe'])->name('recipes.create');
        Route::post('/recipes', [App\Http\Controllers\CogsController::class, 'storeRecipe'])->name('recipes.store');
        Route::get('/recipes/{recipe}', [App\Http\Controllers\CogsController::class, 'showRecipe'])->name('recipes.show');
        Route::get('/recipes/{recipe}/edit', [App\Http\Controllers\CogsController::class, 'editRecipe'])->name('recipes.edit');
        Route::post('/recipes/{recipe}', [App\Http\Controllers\CogsController::class, 'updateRecipe'])->name('recipes.update');
        Route::delete('/recipes/{recipe}', [App\Http\Controllers\CogsController::class, 'destroyRecipe'])->name('recipes.destroy');
        Route::get('/export', [App\Http\Controllers\CogsController::class, 'export'])->name('export');
    });

    // ==========================================
    // 4. MODULE: HPP
    // ==========================================
    Route::prefix('hpp')->name('hpp.')->group(function () {
        Route::get('/', [App\Http\Controllers\HppController::class, 'index'])->name('index');
        Route::get('/employees', [App\Http\Controllers\HppController::class, 'employees'])->name('employees');
        Route::post('/employees', [App\Http\Controllers\HppController::class, 'storeEmployee'])->name('employees.store');
        Route::post('/employees/{hppEmployee}', [App\Http\Controllers\HppController::class, 'updateEmployee'])->name('employees.update');
        Route::delete('/employees/{hppEmployee}', [App\Http\Controllers\HppController::class, 'destroyEmployee'])->name('employees.destroy');
        Route::get('/employees/import', [App\Http\Controllers\HppController::class, 'importForm'])->name('employees.import');
        Route::post('/employees/import', [App\Http\Controllers\HppController::class, 'importEmployees'])->name('employees.import.process');
        Route::get('/employees/template', [App\Http\Controllers\HppController::class, 'templateEmployees'])->name('employees.template');
        Route::get('/overhead', [App\Http\Controllers\HppController::class, 'overhead'])->name('overhead');
        Route::post('/overhead', [App\Http\Controllers\HppController::class, 'storeOverhead'])->name('overhead.store');
        Route::delete('/overhead/{hppTransaction}', [App\Http\Controllers\HppController::class, 'destroyOverhead'])->name('overhead.destroy');
        Route::get('/categories', [App\Http\Controllers\HppController::class, 'categories'])->name('categories');
        Route::post('/categories', [App\Http\Controllers\HppController::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{hppCategory}', [App\Http\Controllers\HppController::class, 'destroyCategory'])->name('categories.destroy');
                Route::get("/sales/import", [App\Http\Controllers\HppController::class, "importSalesForm"])->name("sales.import");
        Route::post("/sales/import", [App\Http\Controllers\HppController::class, "importSales"])->name("sales.import.process");
                Route::post('/delete-report', [App\Http\Controllers\HppController::class, 'deleteReport'])->name('delete-report');
Route::post('/generate-report', [App\Http\Controllers\HppController::class, 'generateReport'])->name('generate-report');
        Route::get('/export', [App\Http\Controllers\HppController::class, 'export'])->name('export');
    });

    // ==========================================
    // SUPER ADMIN
    // ==========================================
    Route::prefix('super')->name('super.')->middleware('admin')->group(function () {
        Route::get('/users', [SuperAdminController::class, 'index'])->name('users.index');
        Route::get('/users/create', [SuperAdminController::class, 'create'])->name('users.create');
        Route::post('/users', [SuperAdminController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [SuperAdminController::class, 'destroy'])->name('users.destroy');
        Route::get('/impersonate/{user}', [SuperAdminController::class, 'impersonate'])->name('impersonate');
        Route::get('/stop-impersonating', [SuperAdminController::class, 'stopImpersonate'])->name('stop-impersonate');
    });
});

require __DIR__.'/auth.php';
