<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PromoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;


Route::get('/promo', [PromoController::class, 'index'])->name('promo.index');
Route::get('/promo/{promo:slug}', [PromoController::class, 'show'])->name('promo.show');

Route::prefix('admin/promo')->name('admin.promo.')->group(function () {
    Route::get('/', [PromoController::class, 'adminIndex'])->name('index');
    Route::post('/', [PromoController::class, 'store'])->name('store');
    Route::put('/{promo}', [PromoController::class, 'update'])->name('update');
    Route::patch('/{promo}/toggle', [PromoController::class, 'toggleStatus'])->name('toggle');
    Route::delete('/{promo}', [PromoController::class, 'destroy'])->name('destroy');
});


Route::get('/', [HomeController::class, 'index'])->name('beranda');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::post('/keranjang/kurangi', [KeranjangController::class, 'kurangi'])->name('keranjang.kurangi');
Route::delete('/keranjang/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
Route::post('/pembayaran', [PembayaranController::class, 'proses'])->name('pembayaran.proses');
Route::get('/pembayaran/{pesanan}/qris', [PembayaranController::class, 'qris'])->name('pembayaran.qris');
Route::post('/pembayaran/{pesanan}/dibayar', [PembayaranController::class, 'dibayar'])->name('pembayaran.dibayar');

Route::get('/pesanan/{pesanan}', [PesananController::class, 'status'])->name('pesanan.status');

Route::middleware('auth')->group(function () {
    Route::get('/admin/pesanan', [PesananController::class, 'adminIndex'])->name('admin.pesanan');

    Route::post('/admin/pesanan/{pesanan}/konfirmasi', [PesananController::class, 'konfirmasi'])->name('admin.pesanan.konfirmasi');
    Route::post('/admin/pesanan/{pesanan}/diproses', [PesananController::class, 'diproses'])->name('admin.pesanan.diproses');
    Route::post('/admin/pesanan/{pesanan}/siap', [PesananController::class, 'siap'])->name('admin.pesanan.siap');
});

Route::resource('meja', MejaController::class);
// Detail Menu Publik
Route::get('/menu/{menu:slug}', [MenuController::class, 'show'])
    ->name('menu.show');

// Admin Menu
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('menu', AdminMenuController::class)
            ->except('show');

        Route::match(['patch', 'get'], 'menu/{id}/toggle-tersedia', [AdminMenuController::class, 'toggleTersedia'])
            ->whereNumber('id')
            ->name('menu.toggle-tersedia');
    });