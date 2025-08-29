<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpresaController;


// Obtener todas las empresas (con filtros opcionales)
Route::get('/empresas', [EmpresaController::class, 'index']);

// Consultar empresa por NIT
Route::get('/empresas/{nit}', [EmpresaController::class, 'show']);

// Crear nueva empresa
Route::post('/empresas', [EmpresaController::class, 'store']);

// Actualizar empresa existente
Route::put('/empresas/{nit}', [EmpresaController::class, 'update']);

// Eliminar empresa (solo inactivas)
Route::delete('/empresas/{nit}', [EmpresaController::class, 'destroy']);