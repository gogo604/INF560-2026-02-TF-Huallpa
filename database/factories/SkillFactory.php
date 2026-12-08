<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Skill>
 */
class SkillFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'PHP',
            'Laravel',
            'Python',
            'Java',
            'JavaScript',
            'TypeScript',
            'SQL',
            'PostgreSQL',
            'MySQL',
            'Git',
            'Docker',
            'React',
            'Vue.js',
            'HTML',
            'CSS',
        ]);

        return [
            'name' => $name,
            'slug' => str()->slug($name),
            'description' => fake()->sentence(),
        ];
    }
}
