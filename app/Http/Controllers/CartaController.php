<?php

// Es como el include, es una matricula, otras clases lo usaran
// y habra que poner use, esta ruta y el nombre
// Controller por seccion
namespace App\Http\Controllers;

use App\Clases\Carta;
use Illuminate\Http\Request;

class CartaController extends Controller
{
    // en principio esto no deberia ir aqui pero lo estamos haciendo de introduccion

    public function index()
    {
        return view('carta.index', [ // vista index que esta en la carpeta carta
            'productos' => Carta::carta(),
        ]);
    }

    public function view($codigo) // En la ruta hay una variable, ahora va en el parametro
    {
        $ficha = [];
        foreach (Carta::carta() as $p) {
            if ($codigo === $p['codigo']) {
                $ficha = $p;
                break;
            }
        }
        if (!empty($ficha)) {
            return view('carta.view', [
                'producto' => $ficha // Esta clave 'producto' la usaré en la vista que s lo que devuelve
            ]);
        }

        abort(404, 'Producto no hallado');
    }
}
