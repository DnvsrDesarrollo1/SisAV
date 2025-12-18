<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Container;
use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Str;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        // Asegurar que exista al menos un usuario
        $user = User::first();
        if (! $user) {
            $user = User::factory()->create([
                'name' => 'Seeding User',
                'email' => 'seeding@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Crear documentos para cada contenedor
        Container::all()->each(function (Container $container) use ($user) {
            foreach (range(1, 10) as $i) {
                $doc = Document::create([
                    'title' => "Documento {$i} - {$container->area}",
                    'description' => "Esta es una descripción detallada para el documento {$i} del área {$container->area}. Generado automáticamente.",
                    'cud' => strtoupper(Str::random(4)) . '-' . rand(1000, 9999),
                    'container_id' => $container->id,
                    'user_id' => $user->id,
                ]);

                // Crear 1 o 2 versiones de archivos para cada documento
                $versions = rand(1, 2);
                for ($v = 1; $v <= $versions; $v++) {
                    $doc->files()->create([
                        'file_name' => "reporte_{$container->id}_{$i}_v{$v}.pdf",
                        'file_path' => "documents/dummy.pdf", // Ruta placeholder
                        'mime_type' => 'application/pdf',
                    ]);
                }
            }
        });
    }
}
