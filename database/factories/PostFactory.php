<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = ucwords(fake()->unique()->words(5, true));

        return [
            'type' => Post::TYPE_NEWS,
            'category' => fake()->randomElement(Post::DEFAULT_CATEGORIES),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'excerpt' => fake()->sentence(18),
            'content' => fake()->paragraphs(4, true),
            'thumbnail' => 'images/demo/news-1.svg',
            'is_published' => true,
            'published_at' => now()->subDay(),
            'author_id' => User::factory(),
        ];
    }

    public function announcement(): static
    {
        return $this->state(fn () => ['type' => Post::TYPE_ANNOUNCEMENT]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
