<?php

namespace Tests\Unit\Api;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Services\AuthService;
use App\Services\TaskService;
use Illuminate\Support\Facades\Gate;
use Mockery;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    protected User $user;
    protected Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        // Создаём реальные записи (используем фабрики)
        $this->user = User::factory()->create();
        $this->project = Project::factory()->create();

        // По умолчанию авторизуемся
        $this->actingAs($this->user, 'sanctum');

        // Мокаем Gate (policy) глобально
        Gate::shouldReceive('authorize')->andReturnTrue();
        Gate::shouldReceive('allows')->andReturnTrue();
    }

    public function test_index_returns_collection(): void
    {
        $service = Mockery::mock(TaskService::class);
        $this->app->instance(TaskService::class, $service);

        $tasks = Task::factory()->count(2)->make()->toArray();

        $service->shouldReceive('list')
            ->once()
            ->with(Mockery::type(Project::class), Mockery::type('array'))
            ->andReturn($tasks);

        $response = $this->getJson("/api/projects/{$this->project->id}/tasks");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure(['success', 'data', 'message', 'meta']);
    }

    public function test_store_creates_task(): void
    {
        $service = Mockery::mock(TaskService::class);
        $this->app->instance(TaskService::class, $service);

        // Передаем attachment как null, чтобы JSON сериализация не ломалась
        $payload = [
            'title'       => 'Test Task',
            'description' => 'Description',
            'status'      => 'planned',
            'due_date'    => now()->addDay()->format('Y-m-d'),
            'user_id'     => $this->user->id,
            'attachment'  => null,
        ];

        $service->shouldReceive('create')
            ->once()
            ->with(Mockery::type(Project::class), Mockery::type('array'), Mockery::any())
            ->andReturn(array_merge($payload, ['id' => 1]));

        $response = $this->postJson("/api/projects/{$this->project->id}/tasks", $payload);

        $response->assertStatus(Response::HTTP_CREATED)
            ->assertJsonStructure(['success', 'data', 'message']);
    }

    public function test_show_returns_task(): void
    {
        $task = Task::factory()->create([
            'project_id' => $this->project->id,
            'user_id'    => $this->user->id,
        ]);

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonFragment(['id' => $task->id]);
    }

    public function test_update_updates_task(): void
    {
        $task = Task::factory()->create([
            'project_id' => $this->project->id,
            'user_id'    => $this->user->id,
        ]);

        $payload = [
            'title'       => 'Updated Task',
            'description' => 'Updated description',
            'status'      => 'in_progress',
            'due_date'    => now()->addDay()->format('Y-m-d'),
            'user_id'     => $this->user->id,
        ];

        // Для обхода политики мокаем update через Gate
        Gate::shouldReceive('authorize')->with('update', Mockery::type(Task::class))->andReturnTrue();

        $response = $this->putJson("/api/tasks/{$task->id}", $payload);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonFragment(['title' => 'Updated Task']);

        $this->assertDatabaseHas('tasks', [
            'id'    => $task->id,
            'title' => 'Updated Task',
        ]);
    }

    public function test_destroy_deletes_task(): void
    {
        $task = Task::factory()->create([
            'project_id' => $this->project->id,
            'user_id'    => $this->user->id,
        ]);

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure(['success', 'data', 'message']);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_unauthenticated_cannot_access(): void
    {
        // 1. Отключаем текущего пользователя
        auth('sanctum')->forgetUser();

        // 2. Делаем запрос
        $response = $this->getJson("/api/projects/{$this->project->id}/tasks");

        $response->assertStatus(Response::HTTP_UNAUTHORIZED)
            ->assertJson(['message' => 'Unauthenticated.']);
    }


    public function test_logout_calls_service_and_returns_message(): void
    {
        $authService = Mockery::mock(AuthService::class);
        $this->app->instance(AuthService::class, $authService);

        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $authService->shouldReceive('logout')
            ->once()
            ->with($user)
            ->andReturnTrue();

        $response = $this->postJson('/api/logout');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJson(['message' => 'Logged out']);
    }
}
