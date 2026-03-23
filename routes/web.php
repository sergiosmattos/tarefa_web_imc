<?php

use App\Http\Controllers\IMCController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/imc', [IMCController::class, 'mostrarForm']);
Route::post('/imc/calcularIMC', [IMCController::class, 'mostrarResultado']);