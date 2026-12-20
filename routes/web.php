<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryHistoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StockTransactionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/katalog', [PublicController::class, 'catalog'])->name('catalog.index');
Route::get('/produk/{slug}', [PublicController::class, 'show'])->name('catalog.show');
Route::get('/tentang-kami', [PublicController::class, 'about'])->name('about');
Route::get('/kontak', [PublicController::class, 'contact'])->name('contact');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::get('barang-masuk', [StockTransactionController::class, 'indexIn'])->name('stock-in.index');
    Route::post('barang-masuk', [StockTransactionController::class, 'storeIn'])->name('stock-in.store');

    Route::get('barang-keluar', [StockTransactionController::class, 'indexOut'])->name('stock-out.index');
    Route::post('barang-keluar', [StockTransactionController::class, 'storeOut'])->name('stock-out.store');

    Route::get('riwayat', [InventoryHistoryController::class, 'index'])->name('history.index');

    Route::get('laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('laporan/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export');

    Route::get('pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::put('pengaturan', [SettingController::class, 'update'])->name('settings.update');
});
