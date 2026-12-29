<?php

namespace Database\Factories;

use App\Models\TourGallery;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TourGallery>
 */
class TourGalleryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tour_package_id' => null,
            'title' => 'Dokumentasi '.ucwords(fake()->words(3, true)),
            'caption' => fake()->sentence(12),
            'image_path' => 'images/demo/gallery-1.svg',
            'is_published' => true,
        ];
    }
}
