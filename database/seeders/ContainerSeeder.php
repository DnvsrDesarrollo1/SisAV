<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Container;
use Illuminate\Support\Str;

class ContainerSeeder extends Seeder
{
    public function run(): void
    {
        $colors = ['red', 'blue', 'green', 'yellow', 'purple', 'orange', 'teal', 'gray'];
        $areas = ['Almacén', 'Oficina', 'Archivo', 'Laboratorio', 'Depósito'];

        foreach (range(1, 10) as $i) {
            Container::create([
                'area' => $areas[array_rand($areas)],
                'name' => 'Contenedor ' . $i,
                'description' => 'Contenedor para ' . Str::random(10),
                'color' => $colors[array_rand($colors)],
            ]);
        }
    }
}