<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name'        => ucfirst($this->faker->words(rand(1, 4), true)),
            'description' => $this->faker->sentence(12),
            'price'       => $this->faker->randomFloat(2, 5, 500),
            'stock'       => $this->faker->numberBetween(0, 100),
            'image'       => null,
            'category_id' => Category::factory(),
        ];
    }
}
