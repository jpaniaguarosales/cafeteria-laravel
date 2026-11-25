<?php

// Es como el include, es una matricula, otras clases lo usaran
// y habra que poner use, esta ruta y el nombre
// Controller por seccion
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartaController extends Controller
{
    // en principio esto no deberia ir aqui pero lo estamos haciendo de introduccion
    private function carta(): array
    {
        return [
            ['codigo' => 'A', 'nombre' => 'Café solo', 'precio' => 1.20],
            ['codigo' => 'B', 'nombre' => 'Café con leche', 'precio' => 1.50],
            ['codigo' => 'C', 'nombre' => 'Bocadillo ', 'precio' => 2.80],
            ['codigo' => 'D', 'nombre' => 'Agua', 'precio' => 1.00],
        ];
    }

    public function index()
    {
        return view('carta.index', [
            'productos' => $this->carta(),
        ]);
    }

    public function view()
    {
        return view('carta.view', [
            'producto' => ['codigo' => 'A', 'nombre' => 'Café solo', 'precio' => 1.20]
        ]);
    }
}
