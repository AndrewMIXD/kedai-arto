<?php

use App\Http\Controllers\PromoController;
use Illuminate\Support\Facades\Route;

Route::get('/promo', [PromoController::class, 'index'])->name('promo.index');