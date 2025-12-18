<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;

class FileSeeder extends Seeder
{
    public function run(): void
    {
        $extensions = ['pdf', 'docx', 'xlsx', 'jpg', 'png'];
        $mimes = [
            'pdf' => 'application/pdf',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
        ];

        Document::all()->each(function (Document $document) use ($extensions, $mimes) {
            foreach (range(1, random_int(1, 3)) as $i) {
                $ext = $extensions[array_rand($extensions)];
                $filename = "documento_{$document->id}_{$i}.{$ext}";
                $path = "documents/{$filename}";

                $document->files()->create([
                    'file_name' => $filename,
                    'file_path' => $path,
                    'mime_type' => $mimes[$ext] ?? null,
                ]);
            }
        });
    }
}
