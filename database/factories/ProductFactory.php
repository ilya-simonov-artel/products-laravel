<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $categoryId = Category::query()->inRandomOrder()->value('id') ?? Category::factory()->create()->id;

        return [
            'name' => $this->faker->words(3, true),
            'content' => $this->faker->realText(60),
            'price' => $this->faker->randomFloat(2, 10, 5000),
            'in_stock' => $this->faker->boolean(75),
            'category_id' => $categoryId,
        ];
    }
}
