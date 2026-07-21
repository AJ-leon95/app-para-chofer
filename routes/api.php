<?php

use App\Http\Controllers\casaController;
use App\Http\Controllers\clienteController;
use App\Http\Controllers\lugarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/



Route::apiResource("clientes",clienteController::class);
Route::apiResource("casas",casaController::class);
Route::apiResource("lugares",lugarController::class);
Route::post('lugares/{id_lug}/precio', [lugarController::class, 'calcularPrecio']);
