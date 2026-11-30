<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\PedidoController;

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
// El archivo index que tiene la carpeta carta
Route::get('/carta/{codigo}', [CartaController::class, 'view'])->name('vista-producto');
// Otra ruta con diferente url, cogiendo diferente metodo y llamnandole funcional

Route::get('/horario', [HorarioController::class, 'index'])->name('horario');

Route::get('/horario/{dia}', [HorarioController::class, 'dia'])->name('horario-dia');

// Ruta Para el controller de Pedido
Route::get('/pedido', [PedidoController::class, 'index'])->name('pedido');
Route::post('/pedido/guardar', [PedidoController::class, 'create'])->name('pedido.guardar');

Route::get('/pedido', [PedidoController::class, 'index'])->name('pedido.ok');

