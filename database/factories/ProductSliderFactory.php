<?php

namespace Database\Factories;
use App\Models\Product;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductSlider>
 */
class ProductSliderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->words(3, true),
            'short_description' => $this->faker->sentence(), 
            'price' => $this->faker->randomFloat(2, 1, 50), // $1 – $50
            'image' => 'products/' . $this->faker->image(
                storage_path('app/public/products'),
                400,
                300,
                'food',
                false
            ),
            'product_id' => Product::factory(), // relates to Product model
        ];
    }
}
