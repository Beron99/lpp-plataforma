<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EbookController;
use App\Http\Controllers\Admin\AudiobookController;
use App\Http\Controllers\Admin\ObraController;
use App\Http\Controllers\Admin\MembroController;
use App\Http\Controllers\Admin\PedidoController;

Route::middleware(['auth:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('ebooks', EbookController::class);
    Route::resource('audiobooks', AudiobookController::class);
    Route::resource('obras', ObraController::class);
    Route::resource('membros', MembroController::class);
    Route::resource('pedidos', PedidoController::class);
});
