<?php
Route::get('/wines', [WineController::class, 'index']);
Route::get('/wines/{id}', [WineController::class, 'show']);

Route::post('/orders', [OrderController::class, 'store']);
