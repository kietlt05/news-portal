<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'        => $this->faker->sentence(6),
            'slug'         => $this->faker->unique()->slug(),
            'summary'      => $this->faker->sentence(15),
            'content'      => $this->faker->paragraphs(5, true),
            'image'        => 'posts/' . $this->faker->imageUrl(800, 600, 'news', true, 'post', false),
            'category_id'  => Category::factory(),
            'published_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}