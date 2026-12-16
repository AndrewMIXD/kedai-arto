<?php

use App\Http\Controllers\PromoController;
use Illuminate\Support\Facades\Route;

Route::get('/promo', [PromoController::class, 'index'])->name('promo.index');
Route::get('/promo/{promo:slug}', [PromoController::class, 'show'])->name('promo.show');

Route::prefix('admin/promo')->name('admin.promo.')->group(function () {
    Route::get('/', [PromoController::class, 'adminIndex'])->name('index');
    Route::post('/', [PromoController::class, 'store'])->name('store');
    Route::put('/{promo}', [PromoController::class, 'update'])->name('update');
    Route::patch('/{promo}/toggle', [PromoController::class, 'toggleStatus'])->name('toggle');
    Route::delete('/{promo}', [PromoController::class, 'destroy'])->name('destroy');
});