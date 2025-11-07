<?php

namespace App\Repositories;

use App\Models\Project;
use App\Models\User;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use App\Exceptions\UnauthorizedProjectAccessException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

readonly class ProjectRepository implements ProjectRepositoryInterface
{

    public function __construct(private Project $model)
    {
    }
    public function allByUser(User $user): Collection
    {
        try {
            return $user->projects()->latest()->get();
        } catch (Throwable $e) {
            Log::error('Ошибка при получении проектов пользователя', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            throw new RuntimeException('Не удалось получить список проектов.');
        }
    }

    public function create(array $data): Project
    {
        try {
            return $this->model->query()->create($data);
        } catch (Throwable $e) {
            Log::error('Ошибка при создании проекта', ['data' => $data, 'error' => $e->getMessage()]);
            throw new RuntimeException('Не удалось создать проект.');
        }
    }

    public function find(int $id): ?Project
    {
        try {
            return $this->model->query()->findOrFail($id);
        } catch (ModelNotFoundException) {
            throw new UnauthorizedProjectAccessException(); // или создать отдельный ProjectNotFoundException
        } catch (Throwable $e) {
            Log::error('Ошибка при поиске проекта', ['id' => $id, 'error' => $e->getMessage()]);
            throw new RuntimeException('Ошибка при поиске проекта.');
        }
    }

    public function update(Project $project, array $data): bool
    {
        try {
            return $project->update($data);
        } catch (Throwable $e) {
            Log::error('Ошибка при обновлении проекта', ['project_id' => $project->id, 'error' => $e->getMessage()]);
            throw new RuntimeException('Не удалось обновить проект.');
        }
    }

    public function delete(Project $project): bool
    {
        try {
            return $project->delete();
        } catch (Throwable $e) {
            Log::error('Ошибка при удалении проекта', ['project_id' => $project->id, 'error' => $e->getMessage()]);
            throw new RuntimeException('Не удалось удалить проект.');
        }
    }
}
