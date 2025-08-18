<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        /** @var \App\Models\Product $product */
        $product = Product::inRandomOrder()->first() ?? Product::factory()->create();

        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'product_id' => $product->id,
            'category_id' => Category::inRandomOrder()->first()->id,
            'quantity' => $this->faker->numberBetween(1, 10),
        ];
    }
}
