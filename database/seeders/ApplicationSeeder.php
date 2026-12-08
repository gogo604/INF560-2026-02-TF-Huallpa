<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\JobOffer;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 20 estudiantes de prueba.
        $students = User::factory()
            ->count(20)
            ->create();

        // Asignar el rol estudiante.
        foreach ($students as $student) {
            $student->assignRole('estudiante');
        }

        // Obtener ofertas publicadas.
        $jobOffers = JobOffer::where('status', 'published')
            ->get();

        if ($jobOffers->isEmpty()) {
            throw new \RuntimeException(
                'No existen ofertas publicadas para generar postulaciones.'
            );
        }

        // Generar hasta 5 postulaciones por estudiante.
        foreach ($students as $student) {
            $selectedOffers = $jobOffers->random(
                min(5, $jobOffers->count())
            );

            foreach ($selectedOffers as $jobOffer) {
                Application::firstOrCreate(
                    [
                        'user_id' => $student->id,
                        'job_offer_id' => $jobOffer->id,
                    ],
                    [
                        'cover_letter' => fake()->paragraph(),
                        'status' => 'pending',
                        'applied_at' => now(),
                    ]
                );
            }
        }
    }
}
