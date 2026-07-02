<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PruebaController;

Route::get('/prueba', [PruebaController::class, 'index']);
Route::get('/prueba/{room}', [PruebaController::class, 'show']);
