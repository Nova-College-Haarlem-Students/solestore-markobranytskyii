<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\SneakerController;
use Illuminate\Support\Facades\Route;

Route::get('/over', function () {
    return view('over');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/', function () {
    return view('home');
});

Route::get('/sneakers', [SneakerController::class, 'index'])->name('sneakers.index');
Route::get('/sneakers/{sneaker}', [SneakerController::class, 'show'])->name('sneakers.show');

Route::resource('brands', BrandController::class);
