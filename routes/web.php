<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\MasukanController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('beranda');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::delete('/keranjang/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

// Form masukan (Jeki)
Route::get('/masukan', [MasukanController::class, 'create'])->name('masukan.create');
Route::post('/masukan', [MasukanController::class, 'store'])->name('masukan.store');

// Login & Register (Jeki)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Kelola masukan di admin (Jeki)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/masukan', [MasukanController::class, 'adminIndex'])->name('masukan.index');
        Route::patch('/masukan/{masukan}/status', [MasukanController::class, 'updateStatus'])->name('masukan.status');
        Route::delete('/masukan/{masukan}', [MasukanController::class, 'destroy'])->name('masukan.destroy');
    });