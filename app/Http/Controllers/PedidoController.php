<?php

namespace App\Http\Controllers;

use App\Clases\Carta;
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

    public function ok()
    {
        $pedido = session('pedido');

        // dd($pedido);

        $carta = Carta::carta();
        $precio = 0;
        $nombre = "";

        foreach ($carta as $c) {
            if ($c['codigo'] === $pedido['codigo']) {
                $precio = $c['precio'];
                $nombre = $c['nombre'];
                break;
            }
        }

        $total = $precio * $pedido['unidades'];
        $pedido['total'] = $total;
        $pedido['nombre'] = $nombre;

        return view('pedido.ok', [
            "pedido" => $pedido
        ]);

        // Hay ubna variable pedido en mi lista, entonces luego puedo pintar en la vista,
        // para acceder al array en la vista tengo "pedido"
    }
}
