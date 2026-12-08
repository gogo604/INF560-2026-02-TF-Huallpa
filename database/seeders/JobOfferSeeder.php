<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\JobOffer;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class JobOfferSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();
        $categories = Category::all();
        $skills = Skill::all();

        // Comprobar que existan los datos necesarios.
        if (
            $companies->isEmpty() ||
            $categories->isEmpty() ||
            $skills->count() < 2
        ) {
            throw new \RuntimeException(
                'Primero debes registrar empresas, categorías y habilidades.'
            );
        }

        // Generar 50 ofertas laborales.
        $missingOffers = max(0,50 - JobOffer::count());
        for ($i = 0; $i < $missingOffers; $i++) {
            $jobOffer = JobOffer::factory()->create([
                'company_id' => $companies->random()->id,
                'category_id' => $categories->random()->id,
            ]);

            // Seleccionar entre 2 y 5 habilidades.
            $selectedSkills = $skills->random(
                fake()->numberBetween(2, min(5, $skills->count()))
            );

            // Preparar los datos adicionales de la tabla pivote.
            $pivotData = [];

            foreach ($selectedSkills as $skill) {
                $pivotData[$skill->id] = [
                    'is_required' => fake()->boolean(70),
                    'required_level' => fake()->randomElement([
                        'basic',
                        'intermediate',
                        'advanced',
                    ]),
                ];
            }

            // Asociar las habilidades con la oferta.
            $jobOffer->skills()->attach($pivotData);
        }
    }
}
