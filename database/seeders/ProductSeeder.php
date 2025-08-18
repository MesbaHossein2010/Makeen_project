<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        \App\Models\Category::all()->each(function(Category $cat) {
            Product::factory()->count(8)->state([
                'category_id' => $cat->id,
            ])->create();
        });
    }
}
