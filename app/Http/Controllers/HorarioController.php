<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HorarioController extends Controller
{
    //
    private function horario(): array
    {
        return [
            "lunes" => ['dia' => 'Lunes', 'apertura' => 10, 'cierre' => 10,],
            "martes" => ['dia' => 'Martes', 'apertura' => 10, 'cierre' => 10],
            "miercoles" => ['dia' => 'Miercoles', 'apertura' => 10, 'cierre' => 10],
            "jueves" => ['dia' => 'Jueves', 'apertura' => 10, 'cierre' => 10],

            "viernes" => ['dia' => 'Viernes', 'apertura' => 10, 'cierre' => 2],
            "sabado" => ['dia' => 'Sabado', 'apertura' => 10, 'cierre' => 2],

        ];
    }

    private function trabajadores(): array
    {
        return [
            'lunes' => ["Pedro", "Juana"],
            'martes' => ["Antonio", "Fernando"],
            'miercoles' => ["Ane", "Jone"],
            'jueves' => ["Rocio", "erlantz"],
            'viernes' => ["Juana", "Jone"],
            'sabado' => ["Ana", "Ane"],
        ];
    }

    public function index()
    {
        return view('horario.index', [ // vista index que esta en la carpeta carta
            'horas' => $this->horario(),
        ]);
    }

    public function dia($dia)
    {

        $horarios = $this->horario();
        $trabajadores = $this->trabajadores();

        if (!isset($horarios[$dia])) {
            abort(404);
        }
        return view('horario.dia', [ // vista index que esta en la carpeta carta
            'dia' => $horarios[$dia],
            'trabajadores' => $trabajadores[$dia]
        ]);

        // o:
        //     return !isset($horarios[$dia])
        // ? abort(404)
        // : view('horario.dia', [
        //     'dia' => $horarios[$dia],
        //     'trabajadores' => $trabajadores[$dia] ?? [],
        // ]);
    }
}
