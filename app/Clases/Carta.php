<?php
namespace App\Clases;

class Carta {
    public static function carta(): array
    {
        return [
            ['codigo' => 'A', 'nombre' => 'Café solo', 'precio' => 1.20],
            ['codigo' => 'B', 'nombre' => 'Café con leche', 'precio' => 1.50],
            ['codigo' => 'C', 'nombre' => 'Bocadillo ', 'precio' => 2.80],
            ['codigo' => 'D', 'nombre' => 'Agua', 'precio' => 1.00],
        ];
    }

}
