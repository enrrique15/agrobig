<?php

use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products-list', [ProductController::class, 'products']);

Route::prefix('blog')->group(function () {
    Route::get('/', [BlogController::class, 'index']);
    Route::get('/categorias', [BlogController::class, 'categories']);
    Route::get('/categoria/{slug}', [BlogController::class, 'byCategory']);
    Route::get('/{slug}', [BlogController::class, 'show']);
});
/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/

