<?php

use App\Http\Controllers\Api\ProjectApiController;
use Illuminate\Support\Facades\Route;

// Endpoints JSON para Postman
Route::get('/projects', [ProjectApiController::class, 'index']);      // 1. Listar
Route::get('/projects/{id}', [ProjectApiController::class, 'show']);  // 2. Ver uno
Route::post('/projects', [ProjectApiController::class, 'store']);     // 3. Crear
Route::put('/projects/{id}', [ProjectApiController::class, 'update']); // 4. Actualizar
Route::delete('/projects/{id}', [ProjectApiController::class, 'destroy']); // 5. Eliminar