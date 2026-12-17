<?php

use App\Http\Controllers\BlogPageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/nosotros', 'about')->name('about');
Route::get('/contacto', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contacto', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

// Tienda / Productos
Route::prefix('productos')->name('shop.')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::get('/categoria/{slug}', [ShopController::class, 'category'])->name('category');
    Route::get('/{slug}', [ShopController::class, 'show'])->name('show');
});

// Servicios
Route::prefix('servicios')->name('services.')->group(function () {
    Route::get('/', [ServiceController::class, 'index'])->name('index');
    Route::get('/{slug}', [ServiceController::class, 'show'])->name('show');
});

// Blog
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogPageController::class, 'index'])->name('index');
    Route::get('/categoria/{slug}', [BlogPageController::class, 'category'])->name('category');
    Route::get('/{slug}', [BlogPageController::class, 'show'])->name('show');
});
