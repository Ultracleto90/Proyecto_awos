<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComidaController;

// Redirigimos la entrada principal directo al listado del menú
Route::get('/', function () {
    return redirect()->route('comidas.index');
});

// Generamos todas las rutas del CRUD para las comidas
Route::resource('comidas', ComidaController::class);