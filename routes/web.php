<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'inicio']);

Route::get('/servicios', [HomeController::class, 'servicios']);

Route::get('/nosotros', [HomeController::class, 'nosotros']);

Route::get('/contacto', [ContactController::class, 'contacto']);
