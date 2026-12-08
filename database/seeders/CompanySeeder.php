<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        // Obtener los usuarios que tienen el rol empresa.
        $companyUsers = User::role('empresa')->get();

        // Crear perfiles empresariales faltantes.
        foreach ($companyUsers as $user) {
            Company::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => fake()->company(),
                    'nit' => fake()->unique()->numerify('##########'),
                    'description' => fake()->paragraph(),
                    'address' => fake()->address(),
                    'phone' => fake()->numerify('7#######'),
                    'website' => fake()->optional()->url(),
                ]
            );
        }

        // Completar hasta alcanzar 10 empresas.
        $missingCompanies = max(0, 10 - Company::count());

        for ($i = 0; $i < $missingCompanies; $i++) {
            $user = User::factory()->create();

            $user->assignRole('empresa');

            Company::factory()->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
