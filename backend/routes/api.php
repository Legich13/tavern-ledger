<?php

declare(strict_types=1);

use App\Http\Controllers\AdventurersController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\LootController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('health', HealthController::class)->name('health');

Route::prefix('v1')->group(function (): void {
    Route::get('adventurers', AdventurersController::class)->name('adventurers.index');
    Route::get('menu', MenuController::class)->name('menu.index');
    Route::post('orders', OrderController::class)->name('orders.store');
    Route::post('adventurers/{id}/loot', LootController::class)->where('id', '[0-9]{1,16}')->name('adventurers.loot');
});
