<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    return [
        'name' => $this->faker->sentence(3),
        'category_id' => rand(1, 5),
        'brand' => $this->faker->randomElement(['Apple', 'Samsung', 'Xiaomi']),
        'price' => rand(5000000, 30000000),
        'description' => $this->faker->paragraph(),
        'image' => 'default.jpg',
    ];
}

}
