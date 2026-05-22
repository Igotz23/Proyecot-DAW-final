<?php

use App\Http\Controllers\PartidaController;
use App\Http\Controllers\PistaController;
use App\Http\Controllers\ProgresoPruebaController;
use App\Http\Controllers\PruebaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\UsuarioController;


// Devuelve el ranking
Route::get('/ranking/{dificultad}', [RankingController::class, 'index']);

// Devuelve datos de usuario
Route::middleware('auth:sanctum')->get('/user', [UsuarioController::class, 'authenticatedUser']);

Route::post('/partidas', [PartidaController::class, 'store']);

Route::get('/dificultad/{partida_id}', [PartidaController::class, 'getDificultad']);

Route::post('/progresoPruebas', [ProgresoPruebaController::class, 'store']);

Route::get('/pruebas/{dificultad}', [PruebaController::class, 'getPruebasPorDificultad']);

Route::get('/partidas/{usuario_id}', [PartidaController::class, 'getPartidasPorUsuario']);

Route::delete('/partidas/{partida_id}', [PartidaController::class, 'eliminarPartida']);

Route::get('/progresoPruebas/{partida_id}', [ProgresoPruebaController::class, 'getProgresoPruebasPorPartida']);

Route::get('/tiempo/{partida_id}', [PartidaController::class, 'getTiempoPorPartida']);

Route::post('/guardarTiempo/{partida_id}', [PartidaController::class, 'guardarTiempoPorPartida']);

Route::post('/guardarProgresoPruebas/{partida_id}', [ProgresoPruebaController::class, 'guardarProgresoPruebas']);

Route::get('/pistas/{prueba_id}', [PistaController::class, 'getPistasPorPruebaId']);

?>
