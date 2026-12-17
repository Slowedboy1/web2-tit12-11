<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index'])->name('products.index');

Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');

Route::post('/products',[ProductController::class, 'store'])
    ->name('product.store');

Route::get('/products/{products}/edit', [ProductController::class, 'edit'])
    ->name('products.edit');

Route::put('products/{products}/update', [ProductController::class, 'update'])
    ->name('products.update');

Route::get('/products/{product}',[ProductController::class, 'delete'])
    ->name('products.delete');
