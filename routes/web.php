<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/reporte', [ProductController::class, 'reporte'])->name('products.reporte');
Route::resource('products', ProductController::class);
