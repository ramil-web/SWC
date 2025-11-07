<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use App\Repositories\Interfaces\ProjectRepositoryInterface;

class ProjectService
{
    public function __construct(
        protected ProjectRepositoryInterface $repository
    )
    {
    }


    public function list(User $user): array
    {
        return $this->repository
            ->allByUser($user)
            ->map(fn(Project $project) => $this->format($project))
            ->toArray();
    }


    public function create(User $user, array $data): array
    {
        $project = $this->repository->create(array_merge($data, ['user_id' => $user->id]));
        return $this->format($project);
    }


    public function show(Project $project): array
    {
        return $this->format($project);
    }


    public function update(Project $project, array $data): array
    {
        $this->repository->update(project: $project, data:  $data);
        return $this->format($project->fresh());
    }


    public function delete(Project $project): void
    {
        $this->repository->delete($project);
    }

    private function format(Project $project): array
    {
        return [
            'id'          => $project->id,
            'name'        => $project->name,
            'description' => $project->description,
            'user_id'     => $project->user_id,
            'created_at'  => $project->created_at?->toISOString(),
            'updated_at'  => $project->updated_at?->toISOString(),
        ];
    }
}
