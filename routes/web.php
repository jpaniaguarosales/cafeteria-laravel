<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('welcome');

});

Route::get('/cafeteria', function () {
   //  return view('welcome');
   return "Cafetería del instituto";
});

Route::get('/productos/{codigo}', function ($codigo) {
   //  return view('welcome');
   return "Codigo $codigo";
});
