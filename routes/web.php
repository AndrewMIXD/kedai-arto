<?php

use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Api\MenuController as ApiMenuController;
use App\Http\Controllers\Api\PesananController as ApiPesananController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KasirMasukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\QrisController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasukanController;
use App\Http\Controllers\Admin\MasukanController as AdminMasukanController;

// Halaman customer
Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::get('/cari', [HomeController::class, 'cari'])->name('cari');
Route::post('/meja', [MejaController::class, 'pilih'])->name('meja.pilih');

Route::get('/promo', [PromoController::class, 'index'])->name('promo.index');
Route::get('/promo/{promo:slug}', [PromoController::class, 'show'])->name('promo.show');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{menu:slug}', [MenuController::class, 'show'])->name('menu.show');

// Keranjang
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::post('/keranjang/kurangi', [KeranjangController::class, 'kurangiMenu'])->name('keranjang.kurangi');
Route::post('/keranjang/lanjut', [KeranjangController::class, 'lanjut'])->name('keranjang.lanjut');
Route::patch('/keranjang/{kunci}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
Route::delete('/keranjang/{kunci}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
Route::delete('/keranjang', [KeranjangController::class, 'kosongkan'])->name('keranjang.kosongkan');

// Pembayaran dan status
Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
Route::post('/pembayaran', [PembayaranController::class, 'proses'])->name('pembayaran.proses');
Route::post('/pembayaran/promo', [PembayaranController::class, 'pakaiPromo'])->name('pembayaran.promo');
Route::delete('/pembayaran/promo', [PembayaranController::class, 'hapusPromo'])->name('pembayaran.promo.hapus');
Route::get('/pembayaran/{pesanan}/qris', [PembayaranController::class, 'qris'])->name('pembayaran.qris');
Route::post('/pembayaran/{pesanan}/dibayar', [PembayaranController::class, 'dibayar'])->name('pembayaran.dibayar');
Route::post('/pembayaran/{pesanan}/ganti-metode', [PembayaranController::class, 'gantiMetode'])->name('pembayaran.ganti');

Route::get('/pesanan/{pesanan}', [PesananController::class, 'status'])->name('pesanan.status');

// Login admin cukup pakai PIN
Route::get('/kasir', [KasirMasukController::class, 'form'])->name('kasir.masuk');
Route::post('/kasir', [KasirMasukController::class, 'masuk'])->name('kasir.proses');
Route::post('/kasir/keluar', [KasirMasukController::class, 'keluar'])->name('kasir.keluar');
Route::redirect('/login', '/kasir')->name('login');

// Antrean pesanan, kelola menu, QRIS, dan promo: khusus admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pesanan', [PesananController::class, 'adminIndex'])->name('pesanan');
        Route::get('/masukan', [AdminMasukanController::class, 'index'])->name('masukan.index');
    Route::patch('/masukan/{masukan}/selesai', [AdminMasukanController::class, 'selesai'])->name('masukan.selesai');
    Route::post('/pesanan/{pesanan}/konfirmasi', [PesananController::class, 'konfirmasi'])->name('pesanan.konfirmasi');
    Route::post('/pesanan/{pesanan}/tolak', [PesananController::class, 'tolak'])->name('pesanan.tolak');
    Route::post('/pesanan/{pesanan}/diproses', [PesananController::class, 'diproses'])->name('pesanan.diproses');
    Route::post('/pesanan/{pesanan}/siap', [PesananController::class, 'siap'])->name('pesanan.siap');
    Route::post('/pesanan/{pesanan}/selesai', [PesananController::class, 'selesai'])->name('pesanan.selesai');

    Route::resource('menu', AdminMenuController::class)->except('show');
    Route::patch('menu/{id}/toggle-tersedia', [AdminMenuController::class, 'toggleTersedia'])
        ->whereNumber('id')
        ->name('menu.toggle-tersedia');

    Route::post('qris', [QrisController::class, 'simpan'])->name('qris.simpan');

    Route::prefix('promo')->name('promo.')->group(function () {
        Route::get('/', [PromoController::class, 'adminIndex'])->name('index');
        Route::post('/', [PromoController::class, 'store'])->name('store');
        Route::put('/{promo}', [PromoController::class, 'update'])->name('update');
        Route::patch('/{promo}/toggle', [PromoController::class, 'toggleStatus'])->name('toggle');
        Route::delete('/{promo}', [PromoController::class, 'destroy'])->name('destroy');
    });
});

// REST API (baca saja)
Route::prefix('api')->group(function () {
    Route::get('/menu', [ApiMenuController::class, 'index']);
    Route::get('/pesanan/{pesanan}', [ApiPesananController::class, 'show']);
});

// Auth - Jeki
Route::view('/login', 'login')->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Register - Jeki 
Route::view('/register', 'register')->name('register');
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->middleware('throttle:5,1');

// Terima_Kasih - Jeki
Route::view('/masukan/terima-kasih', 'terima-kasih');
// Masukan - Jeki
Route::post('/masukan', [MasukanController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('masukan.store');
// masukan form
    Route::view('/masukan', 'masukan')->name('masukan.create');
    // Masukan Selesai - Jeki
    Route::patch('/masukan/{masukan}/selesai', [AdminMasukanController::class, 'selesai'])->name('masukan.selesai');
    // Masukan Destroy - Jeki
    Route::delete('/masukan/{masukan}', [AdminMasukanController::class, 'destroy'])->name('masukan.destroy');
