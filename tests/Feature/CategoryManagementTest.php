<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function testCategoryCrud(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);
        $create = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/categories', [
                'name' => 'Root',
            ]);
        $create->assertCreated();
        $id = $create->json('data.id');
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/v1/categories/' . $id, [
                'name' => 'Root 2',
                'parent_id' => null,
            ])->assertOk()->assertJsonPath('data.name', 'Root 2');
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/categories/' . $id)->assertNoContent();
    }

    public function testCannotDeleteCategoryWithChildren(): void
    {
        $user = User::factory()->create();
        $parent = Category::factory()->create();
        Category::factory()->create(['parent_id' => $parent->id]);
        $token = auth('api')->login($user);
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/categories/' . $parent->id)
            ->assertStatus(422);
    }
}
