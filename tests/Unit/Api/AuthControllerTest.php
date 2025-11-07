<?php

namespace Tests\Unit\Api;

use App\Models\User;
use App\Services\AuthService;
use Mockery;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

;

class AuthControllerTest extends TestCase
{
    public function test_registration_fails_with_invalid_data(): void
    {
        $response = $this->postJson('/api/register', [
            'name'                  => '',
            'email'                 => 'invalid',
            'password'              => '12',
            'password_confirmation' => '34',
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_register_calls_service_and_returns_json(): void
    {
        $service = Mockery::mock(AuthService::class);
        $this->app->instance(AuthService::class, $service);

        $service->shouldReceive('register')->once()->andReturn([
            'user'  => new User([
                'name'  => 'John',
                'email' => 'john' . uniqid() . '@example.com',
            ]),
            'token' => 'testtoken'
        ]);

        $response = $this->postJson('/api/register', [
            'name'                  => 'John',
            'email'                 => 'john' . uniqid() . '@example.com',
            'password'              => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(Response::HTTP_CREATED);
        $response->assertJsonStructure(['user', 'token']);
    }

    public function test_login_success_returns_token_and_user(): void
    {
        $service = Mockery::mock(AuthService::class);
        $this->app->instance(AuthService::class, $service);

        $service->shouldReceive('login')
            ->once()
            ->andReturn([
                'user' => [
                    'id'    => 1,
                    'name'  => 'John',
                    'email' => 'john' . uniqid() . '@example.com',
                ],
                'token' => 'testtoken'
            ]);

        $response = $this->postJson('/api/login', [
            'email'    => 'john@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure(['user', 'token']);
    }


    public function test_login_fails_with_wrong_credentials(): void
    {
        $response = $this->postJson('/api/login', [
            'email'    => 'wrong@example.com',
            'password' => 'wrong'
        ]);

        $response->assertStatus(Response::HTTP_UNAUTHORIZED)
            ->assertJson(['error' => 'Unauthorized']);
    }


    public function test_logout_calls_service_and_returns_message(): void
    {
        User::truncate();

        $authService = \Mockery::mock(AuthService::class);
        $this->app->instance(AuthService::class, $authService);

        $user = User::factory()->create();

        $this->actingAs($user);

        $authService->shouldReceive('logout')
            ->once()
            ->with($user) // принимаем текущего авторизованного пользователя
            ->andReturn(true);

        $response = $this->postJson('/api/logout');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJson(['message' => 'Logged out']);
    }

}
