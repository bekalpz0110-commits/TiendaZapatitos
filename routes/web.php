<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarritoController;

Route::view('/', 'index')->name('Home');
Route::view('/hombres', 'hombres')->name('Hombres');
Route::view('/mujeres', 'mujeres')->name('Mujeres');
Route::view('/ninos', 'ninos')->name('Niños');

// Rutas del carrito
Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::post('/carrito/eliminar', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');