<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\SneakerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BrandController::class, 'index'])->name('brands.index');
Route::get('/brands', [BrandController::class, 'index']);
Route::get('/brands/{brand}', [BrandController::class, 'show'])->name('brands.show');

Route::get('/over', function () {
    return view('over');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/sneakers', [SneakerController::class, 'index'])->name('sneakers.index');
Route::get('/sneakers/{sneaker}', [SneakerController::class, 'show'])->name('sneakers.show');
