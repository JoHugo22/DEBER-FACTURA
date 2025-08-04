<?php

use App\Http\Controllers\FacturaController;

Route::get('/factura', [FacturaController::class, 'index']);
Route::post('/factura', [FacturaController::class, 'calcular']);
