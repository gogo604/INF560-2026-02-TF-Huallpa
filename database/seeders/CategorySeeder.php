<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Tecnología',
            'Administración',
            'Contabilidad',
            'Marketing',
            'Ingeniería',
            'Recursos Humanos',
            'Diseño',
            'Educación',
            'Salud',
            'Comunicación',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name)]
            );
        }
    }
}
