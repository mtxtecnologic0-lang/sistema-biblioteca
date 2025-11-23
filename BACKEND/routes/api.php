<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LibroController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\PrestamoController;
use App\Http\Controllers\Api\EstadisticaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rutas de Libros
Route::apiResource('libros', LibroController::class);

// Rutas de Usuarios
Route::apiResource('usuarios', UsuarioController::class);

// Rutas de Préstamos
Route::apiResource('prestamos', PrestamoController::class);
Route::post('prestamos/{id}/devolver', [PrestamoController::class, 'devolver']);

// Rutas de Estadísticas
Route::get('estadisticas', [EstadisticaController::class, 'index']);
Route::get('estadisticas/tendencias', [EstadisticaController::class, 'tendencias']);