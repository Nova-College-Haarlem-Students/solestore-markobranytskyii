<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\SneakerController;
use Illuminate\Support\Facades\Route;

Route::get('/index', [BrandController::class, 'index'])->name('brands.index');
Route::get('/brands/{brand}', [BrandController::class, 'show'])->name('brands.show');

Route::get('/over', function () {
    return view('over');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/Sneakers', [SneakerController::class, 'index']);
Route::get('/Sneakers/{id}', [SneakerController::class, 'show']);
