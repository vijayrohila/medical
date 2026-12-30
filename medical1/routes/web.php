<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\PosterController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\TwoFactorChallengeController;
use App\Http\Controllers\Admin\TwoFactorController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/pharmacist-photo', [PublicController::class, 'photo'])->name('photo');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'show'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/admin/two-factor', [TwoFactorChallengeController::class, 'show'])->name('two-factor');
    Route::post('/admin/two-factor', [TwoFactorChallengeController::class, 'verify'])->middleware('throttle:10,1');
});

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.store'));
    Route::get('/store', [StoreController::class, 'edit'])->name('admin.store');
    Route::put('/store', [StoreController::class, 'update']);
    Route::get('/stock', [StockController::class, 'index'])->name('admin.stock');
    Route::post('/stock', [StockController::class, 'upload']);
    Route::get('/stock/template', [StockController::class, 'template'])->name('admin.stock.template');
    Route::get('/poster', PosterController::class)->name('admin.poster');
    Route::get('/password', [PasswordController::class, 'edit'])->name('admin.password');
    Route::put('/password', [PasswordController::class, 'update'])->middleware('throttle:10,1');
    Route::get('/security', [TwoFactorController::class, 'show'])->name('admin.security');
    Route::post('/security', [TwoFactorController::class, 'enable'])->middleware('throttle:10,1');
    Route::delete('/security', [TwoFactorController::class, 'disable'])->middleware('throttle:10,1');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
