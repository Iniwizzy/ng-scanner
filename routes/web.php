<?php

use App\Http\Controllers\Admin\DefectTypeController;
use App\Http\Controllers\Admin\ProductionLineController as AdminProductionLineController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
// Grup untuk semua rute di dalam dashboard admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Rute untuk CRUD Lini Produksi
    // Ini secara otomatis akan membuat rute untuk index, create, store, edit, update, destroy
    Route::get('lines', [AdminProductionLineController::class, 'index'])->name('lines.index');
    Route::get('lines/create', [AdminProductionLineController::class, 'create'])->name('lines.create');
    Route::post('lines', [AdminProductionLineController::class, 'store'])->name('lines.store');
    Route::get('lines/{line}/edit', [AdminProductionLineController::class, 'edit'])->name('lines.edit');
    Route::put('lines/{line}', [AdminProductionLineController::class, 'update'])->name('lines.update');
    Route::delete('lines/{line}', [AdminProductionLineController::class, 'destroy'])->name('lines.destroy');
    // Rute untuk CRUD Tipe Kerusakan
    Route::get('tipe', [DefectTypeController::class, 'index'])->name('tipe.index');
    Route::get('tipe/create', [DefectTypeController::class, 'create'])->name('tipe.create');
    Route::post('tipe', [DefectTypeController::class, 'store'])->name('tipe.store');
    Route::get('tipe/{defectType}/edit', [DefectTypeController::class, 'edit'])->name('tipe.edit');
    Route::put('tipe/{defectType}', [DefectTypeController::class, 'update'])->name('tipe.update');
    Route::delete('tipe/{defectType}', [DefectTypeController::class, 'destroy'])->name('tipe.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductsController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductsController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductsController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductsController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductsController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductsController::class, 'destroy'])->name('products.destroy');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth'])->group(function () {
    // Rute untuk menampilkan daftar upload
    Route::get('/audits', [AuditController::class, 'index'])->name('audit.index');
    
    // Rute untuk form upload
    Route::get('/audit/upload', [AuditController::class, 'create'])->name('audit.upload.form');
    Route::post('/audit/upload', [AuditController::class, 'store'])->name('audit.upload.store');

    // Rute untuk summary, detail, dan approval
    Route::get('/audit/{upload}/summary', [AuditController::class, 'summary'])->name('audit.summary');
    Route::get('/audit/{upload}/details/{tableName}', [AuditController::class, 'details'])->name('audit.details');
    Route::post('/audit/{upload}/request-approval', [AuditController::class, 'requestApproval'])->name('audit.request.approval');
});

// Rute untuk approver (tidak perlu login, tapi terproteksi)
Route::get('/approval/view/{upload}', [AuditController::class, 'viewForApprover'])->name('audit.approve.view')->middleware('signed');

require __DIR__.'/auth.php';
