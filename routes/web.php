<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ChatController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';





// Products routes
Route::prefix('products')->group(function () {
    Route::view('/', 'products.index')->name('products.index');        // main page view
    Route::view('/create', 'products.create')->name('products.create'); // create form view
    Route::view('/products/show', 'products.show')->name('products.show');
    Route::view('/edit', 'products.edit')->name('products.edit');
});

// Controller routes for CRUD
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');




Route::post('/chat', [ChatController::class, 'sendMessage'])->name('chat.send');
