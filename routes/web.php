<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Admin\CafeHighlightController;
Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::middleware('guest')->group(function() {
    Route::get('/ruang-kelola', [LoginController::class, 'create'])->name('login');
    Route::post('/ruang-kelola', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        //Admin dan staff
        Route::middleware('role:admin,staff')->group(function() {
            Route::get('/', function() {
                return view('admin.dashboard');
            })->name('dashboard');

            Route::resource('products', ProductController::class)->except('show');
        });

        //Khusus admin
        Route::middleware('role:admin')->group(function() {
            Route::resource('categories', CategoryController::class)->except('show');
            Route::resource('staffs', StaffController::class);
            Route::get('/highlights', [CafeHighlightController::class, 'index'])->name('highlights.index');
            Route::post('/highlights', [CafeHighlightController::class, 'store'])->name('highlights.store');
            Route::delete('/highlights/{id}', [CafeHighlightController::class, 'destroy'])->name('highlights.destroy');
        });
    });