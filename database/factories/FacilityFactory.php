<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Fasilitas '.ucwords(fake()->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 999),
            'location' => 'Gedung Terpadu Lantai 1',
            'capacity' => 40,
            'description' => fake()->paragraphs(2, true),
            'image' => 'images/demo/facility-edotel.svg',
        ];
    }
}
