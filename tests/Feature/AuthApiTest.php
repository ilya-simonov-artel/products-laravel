<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function testLoginSuccess(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123')
        ]);
        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);
        $response->assertOk()->assertJsonStructure(['access_token']);
    }

    public function testLoginFail(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123')
        ]);
        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'wrong',
        ]);
        $response->assertStatus(422); // Ожидаем 422, так как это ошибка валидации
    }

    public function testLogout(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/logout');
        $response->assertOk();
    }

    public function testFetchUser(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/fetchUser');
        $response->assertOk()->assertJsonPath('data.email', $user->email);
    }

    public function testProtectedRouteWithoutToken(): void
    {
        $response = $this->getJson('/api/v1/products');
        $response->assertStatus(401);
    }
}
