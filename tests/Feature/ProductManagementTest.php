<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function testProductsIndexReturnsPaginatedDataWithAggregates(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id, 'in_stock' => true, 'price' => 10]);
        Product::factory()->create(['category_id' => $category->id, 'in_stock' => true, 'price' => 20]);
        Product::factory()->create(['category_id' => $category->id, 'in_stock' => false, 'price' => 30]);
        $token = auth('api')->login($user);
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/products?category_id=' . $category->id);
        $response->assertOk()
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('aggregates.in_stock_count', 2)
            ->assertJsonPath('aggregates.in_stock_total_price', '30.00');
    }

    public function testProductCrud(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $token = auth('api')->login($user);
        $create = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/products', [
                'name' => 'Test',
                'content' => 'Desc',
                'price' => 99.99,
                'category_id' => $category->id,
                'in_stock' => true,
            ]);
        $create->assertCreated();
        $id = $create->json('data.id');
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/v1/products/' . $id, [
                'name' => 'Updated',
                'content' => 'Desc2',
                'price' => 199.99,
                'category_id' => $category->id,
                'in_stock' => false,
            ])->assertOk()->assertJsonPath('data.name', 'Updated');
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/products/' . $id)->assertNoContent();
    }
}
