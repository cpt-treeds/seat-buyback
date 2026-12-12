<?php

use EveBuyback\\Http\\Controllers\\BuybackController;
use EveBuyback\\Http\\Middleware\\EnsureBuybackAdmin;
use Illuminate\\Support\\Facades\\Route;

Route::middleware(['web', 'auth'])
    ->prefix('buyback')
    ->name('buyback.')
    ->group(function () {
        Route::get('/', [BuybackController::class, 'index'])->name('index');
        Route::post('/', [BuybackController::class, 'store'])->middleware('throttle:10,1')->name('store');
        Route::get('/{submission}', [BuybackController::class, 'show'])->whereNumber('submission')->name('show');

        Route::middleware(EnsureBuybackAdmin::class)->prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [BuybackController::class, 'adminIndex'])->name('index');
            Route::patch('/{submission}', [BuybackController::class, 'updateStatus'])->whereNumber('submission')->name('status');
        });
    });
