<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/products',[ProductController::class, "index"])->name('products');
Route::get('/products/edit/{id}',[ProductController::class, "edit"])->name('product.edit');
Route::put('/products/edit/{id}',[ProductController::class, "update"])->name('product.update');

Route::get('/products/add',[ProductController::class, "create"])->name('product.create');
Route::post('/products/add',[ProductController::class, "store"])->name('product.store');

Route::get('/products/delete/{id}',[ProductController::class, "destroy"])->name('product.delete');

