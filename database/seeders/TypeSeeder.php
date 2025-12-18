<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'INFORME',
            'NOTA INTERNA',
            'NOTA EXTERNA',
            'CARTA',
        ];

        foreach ($types as $type) {
            \App\Models\Type::firstOrCreate(['name' => $type]);
        }
    }
}
