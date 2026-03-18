<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
             'name' => $this->faker->unique()->word(),
            'description' => $this->faker->text(100),
            'cover_url' => $this->faker->optional()->imageUrl(200, 300, 'books'),
            'is_active' => $this->faker->boolean(80),
        ];
    }
}
