<?php

namespace App\Repositories\Interfaces;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface
{
    public function allByProject(int $projectId, array $filters = []): Collection;
    public function create(array $data): Task;
    public function find(int $id): ?Task;
    public function update(Task $task, array $data): bool;
    public function delete(Task $task): bool;
}
