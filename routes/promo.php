<?php

use App\Http\Controllers\PromoController;
use Illuminate\Support\Facades\Route;

Route::get('/promo', [PromoController::class, 'index'])->name('promo.index');
Route::get('/promo/{promo}', [PromoController::class, 'show'])->name('promo.show');