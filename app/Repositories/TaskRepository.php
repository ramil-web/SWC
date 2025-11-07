<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use App\Exceptions\TaskNotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

readonly class TaskRepository implements TaskRepositoryInterface
{
    public function __construct(private Task $model)
    {
    }
    public function allByProject(int $projectId, array $filters = []): Collection
    {
        try {
            return $this->model->query()
                ->where('project_id', $projectId)
                ->when(isset($filters['status']), fn($q) => $q->where('status', $filters['status']))
                ->when(isset($filters['assignee_id']), fn($q) => $q->where('user_id', $filters['assignee_id']))
                ->when(isset($filters['due_date']), fn($q) => $q->whereDate('due_date', $filters['due_date']))
                ->with('assignee')
                ->latest()
                ->get();
        } catch (Throwable $e) {
            Log::error('Ошибка при получении задач проекта', ['error' => $e->getMessage()]);
            throw new RuntimeException('Не удалось загрузить задачи.');
        }
    }

    public function create(array $data): Task
    {
        try {
            return $this->model->query()->create($data);
        } catch (Throwable $e) {
            Log::error('Ошибка при создании задачи', ['data' => $data, 'error' => $e->getMessage()]);
            throw new RuntimeException('Не удалось создать задачу.');
        }
    }

    public function find(int $id): ?Task
    {
        try {
            return $this->model->query()->with('assignee')->findOrFail($id);
        } catch (ModelNotFoundException) {
            throw new TaskNotFoundException();
        } catch (Throwable $e) {
            Log::error('Ошибка при поиске задачи', ['id' => $id, 'error' => $e->getMessage()]);
            throw new RuntimeException('Ошибка при поиске задачи.');
        }
    }

    public function update(Task $task, array $data): bool
    {
        try {
            return $task->update($data);
        } catch (Throwable $e) {
            Log::error('Ошибка при обновлении задачи', ['task_id' => $task->id, 'error' => $e->getMessage()]);
            throw new RuntimeException('Не удалось обновить задачу.');
        }
    }

    public function delete(Task $task): bool
    {
        try {
            return $task->delete();
        } catch (Throwable $e) {
            Log::error('Ошибка при удалении задачи', ['task_id' => $task->id, 'error' => $e->getMessage()]);
            throw new RuntimeException('Не удалось удалить задачу.');
        }
    }
}
