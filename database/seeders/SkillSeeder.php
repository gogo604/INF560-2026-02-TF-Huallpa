<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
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
        ];

        foreach ($skills as $name) {
            Skill::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name)]
            );
        }
    }
}
