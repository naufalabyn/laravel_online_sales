<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman katalog sementara
Route::get('/', function () {
    return redirect()->route('shop.index');
});

Route::get('/shop', function () {
    return view('shop.index');
})->name('shop.index');

// Route login dan registrasi
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

});

// Route logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

    });


Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Kategori
        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');

        // Produk
        Route::resource('products', AdminProductController::class)
            ->except('show');

        Route::middleware('guest')->group(function () { 
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); 
        Route::post('/login', [AuthController::class, 'login'])->name('login.store'); 
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register'); 
        Route::post('/register', [AuthController::class, 'register'])->name('register.store'); 
        }); 

        Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function () { 
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index'); 
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store'); 
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update'); 
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy'); 
        Route::resource('products', AdminProductController::class)->except('show'); 
}); 
 
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
    });