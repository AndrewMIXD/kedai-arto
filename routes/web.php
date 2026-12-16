<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\MenuController;

// Publik: UC-01 dan UC-02
Route::get('/', fn () => redirect()->route('menu.index'));
Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu.index');
Route::get('/menu/{menu:slug}', [MenuController::class, 'show'])
    ->name('menu.show');

// Admin: UC-09
    Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('menu', AdminMenuController::class)
            ->except('show');

        Route::match(['patch', 'get'], 'menu/{id}/toggle-tersedia', [AdminMenuController::class, 'toggleTersedia'])
            ->whereNumber('id')
            ->name('menu.toggle-tersedia');
        Route::patch('menu/{menu}/toggle-tersedia', [AdminMenuController::class, 'toggleTersedia'])
    ->name('menu.toggle-tersedia');
    });
   