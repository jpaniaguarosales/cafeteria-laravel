<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        return view('pedido.index');
    }

    public function create(Request $request)
    {
        // Validate es un metodo que tiene $request para las validaciones
        $datos = $request->validate([
            'codigo' => ['required', 'in:A,B,C,D'],
            'unidades' => ['required', 'integer', 'min:1'],
        ]);
        // Estas validaciones estan integradas y ya en los parametros

        // Para que me salga en panatlla lo que hay en la variable
        // Se el valor que tiene el usuario
        // dd ($datos);

        session(['pedido' => $datos]); // simula guardar
        return redirect()->route('pedido.ok');
    }
}
