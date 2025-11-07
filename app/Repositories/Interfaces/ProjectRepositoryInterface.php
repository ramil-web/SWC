<?php

namespace App\Repositories\Interfaces;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface ProjectRepositoryInterface
{
    public function allByUser(User $user): Collection;
    public function create(array $data): Project;
    public function find(int $id): ?Project;
    public function update(Project $project, array $data): bool;
    public function delete(Project $project): bool;
}
