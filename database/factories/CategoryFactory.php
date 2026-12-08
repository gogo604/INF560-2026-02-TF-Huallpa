<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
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
        ]);

        return [
            'name' => $name,
            'slug' => str()->slug($name),
            'description' => fake()->sentence(),
        ];
    }
}
