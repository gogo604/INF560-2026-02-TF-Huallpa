<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\JobOffer>
 */
class JobOfferFactory extends Factory
{
    public function definition(): array
    {
        $salaryMin = fake()->numberBetween(2500, 4000);

        return [
            'company_id' => Company::factory(),
            'category_id' => Category::factory(),
            'title' => fake()->jobTitle(),
            'description' => fake()->paragraphs(3, true),
            'location' => fake()->city(),
            'employment_type' => fake()->randomElement([
                'full_time',
                'part_time',
                'internship',
                'contract',
            ]),
            'salary_min' => $salaryMin,
            'salary_max' => $salaryMin + fake()->numberBetween(500, 2500),
            'application_deadline' => fake()->dateTimeBetween('+7 days', '+60 days'),
            'status' => fake()->randomElement([
                'draft',
                'published',
                'closed',
            ]),
        ];
    }
}
