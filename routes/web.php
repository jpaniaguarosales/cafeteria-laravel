<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartaController;

Route::get('/', function () {
  return view('welcome');

})->name("inicio");

// Route::get('/cafeteria', function () {
//    //  return view('welcome');
//    return "Cafetería del instituto";
// });

// Route::get('/productos/{codigo}', function ($codigo) {
//    //  return view('welcome');
//    return "Codigo $codigo";
// });

Route::get('/carta', [CartaController::class, 'index'])->name('carta');
// Le estoy mandando un array, el nombre de la clase es el controller y tiene este método 'index'

Route::get('/carta/{codigo}', [CartaController::class, 'view'])->name('vista-producto');
// Otra ruta con diferente url, cogiendo diferente metodo y llamnandole funcional


