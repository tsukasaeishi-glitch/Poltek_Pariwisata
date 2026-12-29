<?php

namespace Database\Factories;

use App\Models\TourPackage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TourPackage>
 */
class TourPackageFactory extends Factory
{
    public function definition(): array
    {
        $title = 'Paket Wisata '.fake()->unique()->words(3, true);

        return [
            'title' => ucwords($title),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'category' => fake()->randomElement(array_keys(TourPackage::CATEGORIES)),
            'destination' => 'Kawasan Edukasi '.fake()->city(),
            'duration' => fake()->randomElement(TourPackage::DURATIONS),
            'price' => fake()->randomElement([350000, 750000, 985000, 1250000, 1750000]),
            'quota' => fake()->numberBetween(12, 35),
            'summary' => fake()->sentence(16),
            'description' => fake()->paragraphs(3, true),
            'itinerary' => [
                ['day' => 1, 'title' => 'Orientasi & Kunjungan Edukasi', 'description' => 'Sesi pembukaan bersama dosen pembimbing dan eksplorasi lapangan.'],
            ],
            'facilities_included' => ['Tiket masuk', 'Pemandu edukasi', 'Modul belajar', 'Sertifikat'],
            'cover_image' => 'images/demo/tour-kuliner.svg',
            'is_featured' => false,
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true, 'is_published' => true]);
    }
}
