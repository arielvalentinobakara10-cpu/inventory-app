<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthModuleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockManagementController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('auth.index');
});

Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('/', [AuthModuleController::class, 'index'])->name('index');
    Route::post('/login', [AuthModuleController::class, 'login'])->name('login');
    Route::post('/forgot-password', [AuthModuleController::class, 'sendResetLink'])->name('forgot');
    Route::post('/reset-password', [AuthModuleController::class, 'resetPassword'])->name('reset');
    Route::post('/sessions/{id}/end', [AuthModuleController::class, 'endSession'])->name('sessions.end');
    Route::post('/logout', [AuthModuleController::class, 'logout'])->name('logout');
    Route::post('/keep-alive', [AuthModuleController::class, 'keepAlive'])->name('keep-alive');
});

// Modul 2: Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Modul 3: Manajemen Pengguna
Route::prefix('users')->name('users.')->group(function () {
    Route::get('/', [UserManagementController::class, 'index'])->name('index');
    Route::post('/', [UserManagementController::class, 'store'])->name('store');
    Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    Route::post('/permissions', [UserManagementController::class, 'updatePermissions'])->name('permissions.update');
});

// Modul 4: Master Data Barang
Route::prefix('items')->name('items.')->group(function () {
    Route::get('/', [ItemController::class, 'index'])->name('index');
    Route::post('/', [ItemController::class, 'store'])->name('store');
    Route::put('/{item}', [ItemController::class, 'update'])->name('update');
    Route::delete('/{item}', [ItemController::class, 'destroy'])->name('destroy');
});

// Modul 5: Kategori Barang
Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::post('/', [CategoryController::class, 'store'])->name('store');
    Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
    Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
});

// Modul 6: Satuan Barang
Route::prefix('units')->name('units.')->group(function () {
    Route::get('/', [UnitController::class, 'index'])->name('index');
    Route::post('/', [UnitController::class, 'store'])->name('store');
    Route::put('/{unit}', [UnitController::class, 'update'])->name('update');
    Route::delete('/{unit}', [UnitController::class, 'destroy'])->name('destroy');
});

// Modul 7: Data Supplier
Route::prefix('suppliers')->name('suppliers.')->group(function () {
    Route::get('/', [SupplierController::class, 'index'])->name('index');
    Route::post('/', [SupplierController::class, 'store'])->name('store');
    Route::put('/{supplier}', [SupplierController::class, 'update'])->name('update');
    Route::delete('/{supplier}', [SupplierController::class, 'destroy'])->name('destroy');
});

// Modul 8: Data Lokasi/Gudang
Route::prefix('locations')->name('locations.')->group(function () {
    Route::get('/', [LocationController::class, 'index'])->name('index');
    Route::post('/', [LocationController::class, 'store'])->name('store');
    Route::put('/{location}', [LocationController::class, 'update'])->name('update');
    Route::delete('/{location}', [LocationController::class, 'destroy'])->name('destroy');
});

// Modul 9: Transaksi Barang Masuk
Route::prefix('stock-in')->name('stock-in.')->group(function () {
    Route::get('/', [StockInController::class, 'index'])->name('index');
    Route::post('/', [StockInController::class, 'store'])->name('store');
    Route::delete('/{stockIn}', [StockInController::class, 'destroy'])->name('destroy');
});

// Modul 10: Transaksi Barang Keluar
Route::prefix('stock-out')->name('stock-out.')->group(function () {
    Route::get('/', [StockOutController::class, 'index'])->name('index');
    Route::post('/', [StockOutController::class, 'store'])->name('store');
    Route::delete('/{stockOut}', [StockOutController::class, 'destroy'])->name('destroy');
});

// Modul 11: Manajemen Stok
Route::prefix('stock')->name('stock.')->group(function () {
    Route::get('/', [StockManagementController::class, 'index'])->name('index');
    Route::post('/{item}/adjust', [StockManagementController::class, 'adjust'])->name('adjust');
});

// Modul 12: Stock Opname
Route::prefix('opname')->name('opname.')->group(function () {
    Route::get('/', [StockOpnameController::class, 'index'])->name('index');
    Route::post('/', [StockOpnameController::class, 'store'])->name('store');
    Route::post('/{opname}/adjust', [StockOpnameController::class, 'adjustStock'])->name('adjust');
    Route::delete('/{opname}', [StockOpnameController::class, 'destroy'])->name('destroy');
});

// Modul 13: Laporan
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

// Modul 14: Notifikasi & Peringatan
Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/acknowledge', [NotificationController::class, 'acknowledge'])->name('acknowledge');
});

// Modul 15: Pengaturan Sistem
Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [SettingController::class, 'index'])->name('index');
    Route::put('/', [SettingController::class, 'update'])->name('update');
});

// Modul 16: Audit Log
Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

// Route sementara untuk modul lanjutan agar sidebar 16 modul siap diakses bertahap
$pendingModules = [];

foreach ($pendingModules as $name => $uri) {
    Route::get($uri, function () use ($name) {
        return redirect()->route('auth.index')->with('error', "Modul ({$name}) akan dibangun pada tahap berikutnya.");
    })->name($name);
}