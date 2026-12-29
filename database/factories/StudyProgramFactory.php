<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Program Studi '.ucwords(fake()->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 999),
            'degree_level' => fake()->randomElement(['D3', 'D4']),
            'accreditation' => 'Unggul',
            'summary' => fake()->sentence(14),
            'description' => fake()->paragraphs(3, true),
            'career_prospects' => ['Hospitality Supervisor', 'Tourism Consultant'],
            'image' => 'images/demo/prodi-hotel.svg',
        ];
    }
}
