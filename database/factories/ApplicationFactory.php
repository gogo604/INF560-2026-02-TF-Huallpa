<?php

namespace Database\Factories;

use App\Models\JobOffer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'job_offer_id' => JobOffer::factory(),
            'cover_letter' => fake()->paragraph(),
            'status' => fake()->randomElement([
                'pending',
                'reviewing',
                'accepted',
                'rejected',
            ]),
            'applied_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
