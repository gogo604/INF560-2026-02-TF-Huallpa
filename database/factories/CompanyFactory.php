<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->company(),
            'nit' => fake()->unique()->numerify('##########'),
            'description' => fake()->paragraph(),
            'address' => fake()->address(),
            'phone' => fake()->numerify('7#######'),
            'website' => fake()->optional()->url(),
            'logo' => null,
        ];
    }
}
