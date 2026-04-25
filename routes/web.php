<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController; // Import controller baru
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/about', [App\Http\Controllers\AboutController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('about');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes untuk Product - hanya admin yang bisa akses
Route::middleware(['auth', 'can:manage-product'])->group(function () {
    Route::get('/product', [ProductController::class, 'index'])->name('product.index');
    Route::post('/product', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
    Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::get('/product/edit/{product}', [ProductController::class, 'edit'])->name('product.edit');
    Route::delete('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');
});

// Routes untuk Category - hanya admin yang bisa akses
// 'can:manage-category' menggunakan Gate yang didefinisikan di AppServiceProvider
Route::middleware(['auth', 'can:manage-category'])->group(function () {
    // GET /category - Menampilkan daftar category
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    
    // GET /category/create - Menampilkan form tambah category
    Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
    
    // POST /category - Menyimpan category baru
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    
    // GET /category/edit/{category} - Menampilkan form edit
    Route::get('/category/edit/{category}', [CategoryController::class, 'edit'])->name('category.edit');
    
    // PUT /category/update/{id} - Mengupdate category
    Route::put('/category/update/{id}', [CategoryController::class, 'update'])->name('category.update');
    
    // DELETE /category/delete/{id} - Menghapus category
    Route::delete('/category/delete/{id}', [CategoryController::class, 'delete'])->name('category.delete');
});

require __DIR__.'/auth.php';