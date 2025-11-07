<?php

namespace Tests\Unit\Api;

use App\Models\Project;
use App\Models\User;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use App\Services\ProjectService;
use Illuminate\Support\Facades\Gate;
use Mockery;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        // Авторизация Sanctum
        $this->actingAs($this->user, 'sanctum');

        // Подменяем Gate
        Gate::shouldReceive('authorize')->andReturnTrue();
        Gate::shouldReceive('allows')->andReturnTrue();

        //  Мокаем репозиторий, чтобы сервис не падал
        $repoMock = Mockery::mock(ProjectRepositoryInterface::class);
        $this->app->instance(ProjectRepositoryInterface::class, $repoMock);
    }

    public function test_index_returns_collection(): void
    {
        $service = Mockery::mock(ProjectService::class);
        $this->app->instance(ProjectService::class, $service);

        $projects = Project::factory()->count(2)->make()->toArray();

        $service->shouldReceive('list')
            ->once()
            ->with($this->user)
            ->andReturn($projects);

        $response = $this->getJson('/api/projects');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure(['success', 'data', 'message', 'meta']);
    }

    public function test_store_creates_project(): void
    {
        $service = Mockery::mock(ProjectService::class);
        $this->app->instance(ProjectService::class, $service);

        $payload = [
            'name' => 'New Project',
            'description' => 'Project description',
        ];

        $service->shouldReceive('create')
            ->once()
            ->with($this->user, $payload)
            ->andReturn(array_merge($payload, ['id' => 1, 'user_id' => $this->user->id]));

        $response = $this->postJson('/api/projects', $payload);

        $response->assertStatus(Response::HTTP_CREATED)
            ->assertJsonStructure(['success', 'data', 'message']);
    }

    public function test_show_returns_project(): void
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);

        $service = Mockery::mock(ProjectService::class);
        $this->app->instance(ProjectService::class, $service);

        $service->shouldReceive('show')
            ->once()
            ->with(Mockery::type(Project::class))   //  фикс
            ->andReturn($project->toArray());

        $response = $this->getJson("/api/projects/{$project->id}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonFragment(['id' => $project->id]);
    }

    public function test_update_updates_project(): void
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);

        $payload = [
            'name' => 'Updated Project',
            'description' => 'Updated description',
        ];

        $service = Mockery::mock(ProjectService::class);
        $this->app->instance(ProjectService::class, $service);

        // ключевой фикс — матч модели через type()
        $service->shouldReceive('update')
            ->once()
            ->with(Mockery::type(Project::class), $payload)
            ->andReturn(array_merge($payload, [
                'id'      => $project->id,
                'user_id' => $this->user->id,
            ]));

        $response = $this->putJson("/api/projects/{$project->id}", $payload);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonFragment(['name' => 'Updated Project']);
    }

    public function test_destroy_deletes_project(): void
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);

        $service = Mockery::mock(ProjectService::class);
        $this->app->instance(ProjectService::class, $service);

        //  такой же фикс как в update
        $service->shouldReceive('delete')
            ->once()
            ->with(Mockery::type(Project::class))
            ->andReturnTrue();

        $response = $this->deleteJson("/api/projects/{$project->id}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure(['success', 'data', 'message']);
    }

    public function test_unauthenticated_cannot_access(): void
    {
        auth('sanctum')->forgetUser();

        $response = $this->getJson('/api/projects');

        $response->assertStatus(Response::HTTP_UNAUTHORIZED)
            ->assertJson(['message' => 'Unauthenticated.']);
    }
}
