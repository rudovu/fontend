<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\ProductController as FrontProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PhoneController as AdminPhoneController;
use App\Http\Controllers\HomeController; // thêm import

// Frontend
Route::get('/', [FrontProductController::class, 'index'])->name('home');
Route::get('/products/{product}', [FrontProductController::class, 'show'])->name('products.show');
Route::get('/categories/{category}', [FrontProductController::class, 'category'])->name('categories.show');

// Auth (Breeze)
require __DIR__.'/auth.php';
Route::get('/dashboard', function () { return view('dashboard'); })
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function() {
    Route::get('/', [HomeController::class, 'index'])->name('dashboard');
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('products', AdminProductController::class);
    Route::resource('phones', AdminPhoneController::class); // nếu có module phones
});
