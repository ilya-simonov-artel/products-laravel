<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as FakerFactory;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = FakerFactory::create('ru_RU');

        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => Hash::make('password')],
        );

        $baseCategories = collect();

        for ($i = 0; $i < 10; $i++) {
            $baseCategories->push(
                Category::factory()
                    ->create([
                        'name' => $faker->unique()->word() . ' ' . $faker->unique()->word(),
                    ])
            );
        }

        foreach ($baseCategories as $i => $parent) {
            if ($i % 2 === 1) {
                $count = rand(2, 3);
                for ($j = 0; $j < $count; $j++) {
                    Category::factory()
                        ->create([
                            'name' => $faker->unique()->word() . ' ' . $faker->unique()->word(),
                            'parent_id' => $parent->id,
                        ]);
                }
            }
        }

        $categoryIds = Category::pluck('id')->all();

        Product::factory(200)->create()->each(function (Product $product) use ($faker, $categoryIds) {
            $product->update([
                'name' => $faker->words(3, true),
                'content' => $faker->realText(60),
                'category_id' => $faker->randomElement($categoryIds),
            ]);
        });
    }
}
