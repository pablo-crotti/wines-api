<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\WineController;
use Illuminate\Support\Facades\Route;

Route::get('/wines', [WineController::class, 'index']);
Route::get('/wines/{id}', [WineController::class, 'show']);

Route::post('/orders', [OrderController::class, 'store']);
