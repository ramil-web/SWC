<?php

namespace App\Services;

use App\Jobs\SendTaskAssignedEmail;
use App\Models\Project;
use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Http\UploadedFile;

class TaskService
{
    public function __construct(protected TaskRepositoryInterface $taskRepository) {}

    public function list(Project $project, array $filters = []): array
    {
        $tasks = $this->taskRepository->allByProject(projectId: $project->id, filters: $filters);
        return $tasks->map(fn($t) => $this->format($t))->toArray();
    }

    public function create(Project $project, array $data, ?UploadedFile $file = null): array
    {
        $task = $this->taskRepository->create([
            ...$data,
            'project_id' => $project->id
        ]);

        if ($file) {
            $task->addMedia($file)->toMediaCollection('attachments');
        }

        SendTaskAssignedEmail::dispatch($task)->onQueue('emails')->delay(now()->addSeconds(5));

        return $this->format($task->fresh());
    }

    public function show(Task $task): array
    {
        return $this->format($task);
    }

    public function update(Task $task, array $data, ?UploadedFile $file = null): array
    {
        $this->taskRepository->update(task: $task, data: $data);

        if ($file) {
            $task->clearMediaCollection('attachments');
            $task->addMedia($file)->toMediaCollection('attachments');
        }

        return $this->format($task->fresh());
    }

    public function delete(Task $task): void
    {
        $this->taskRepository->delete($task);
    }

    private function format(Task $task): array
    {
        $media = $task->getFirstMedia('attachments');

        return [
            'id'             => $task->id,
            'project_id'     => $task->project_id,
            'title'          => $task->title,
            'description'    => $task->description,
            'status'         => $task->status,
            'due_date'       => $task->due_date?->format('Y-m-d'),
            'assignee'       => $task->assignee ? [
                'id'    => $task->assignee->id,
                'name'  => $task->assignee->name,
                'email' => $task->assignee->email,
            ] : null,
            'attachment_url' => $media?->getFullUrl(),
            'created_at'     => $task->created_at->toISOString(),
            'updated_at'     => $task->updated_at->toISOString(),
        ];
    }
}
