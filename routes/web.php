<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profile'])->name('profile');
Route::get('/produk', [PageController::class, 'products'])->name('products');
Route::get('/produk/{product}', [PageController::class, 'product'])->name('product');
Route::get('/cara-pembelian', [PageController::class, 'howToBuy'])->name('how');

Route::redirect('/login', '/admin/login');
Route::get('/admin/login', [AuthController::class, 'form'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login']);

Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('products', AdminProduct::class)->except('show');
    Route::get('settings/{group}', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings/{group}', [SettingController::class, 'update'])->name('settings.update');
    Route::prefix('items/{type}')->whereIn('type', ['mission', 'service', 'value', 'advantage'])->group(function () {
        Route::get('/', [ItemController::class, 'index'])->name('items.index');
        Route::post('/', [ItemController::class, 'store'])->name('items.store');
        Route::put('{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    });
});
