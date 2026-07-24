<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ServiciosController;
use App\Http\Controllers\NosotrosController;
use App\Http\Controllers\ContactoController;

Route::get('/', [InicioController::class, 'index']);

Route::get('/servicios', [ServiciosController::class, 'index']);

Route::get('/nosotros', [NosotrosController::class, 'index']);

Route::get('/contacto', [ContactoController::class, 'index']);