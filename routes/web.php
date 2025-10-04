<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/login', function () {
    return view('login');
});
Route::get('/gioithieu', function () {
    return view('gioithieu');
})->name('gioithieu');
Route::get('/lienhe', function () {
    return view('lienhe');
})->name('lienhe');
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

use App\Http\Controllers\ProductController;

Route::prefix('admin/products')->name('Admin.products.')->group(function () {
    Route::get('/index', [ProductController::class, 'index'])->name('index');
    Route::get('/create', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
    Route::put('/{product}', [ProductController::class, 'update'])->name('update');
    Route::get('/{product}', [ProductController::class, 'show'])->name('show');
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
});