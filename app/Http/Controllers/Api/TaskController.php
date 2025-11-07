<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Responses\DTO\CollectionResponseDto;
use App\Http\Responses\DTO\ResourceResponseDto;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TaskController extends Controller
{
    public function __construct(protected TaskService $service)
    {
    }

    public function index(Project $project, Request $request): CollectionResponseDto
    {
        $filters = $request->only(['status', 'assignee_id', 'due_date']);
        $tasks = $this->service->list(project: $project, filters: $filters);

        return new CollectionResponseDto(collection: $tasks, message: "Ok");
    }

    public function store(StoreTaskRequest $request, Project $project): ResourceResponseDto
    {
        $task = $this->service->create(
            project: $project,
            data: $request->validated(),
            file: $request->file('attachment')
        );

        return new ResourceResponseDto(
            resource: $task,
            message: "Task created successfully",
            statusCode: Response::HTTP_CREATED
        );
    }

    public function show(Task $task): ResourceResponseDto
    {
        return new ResourceResponseDto(
            resource: $this->service->show($task),
            message: "Ok"
        );
    }

    public function update(UpdateTaskRequest $request, Task $task): ResourceResponseDto
    {
        $updated = $this->service->update(
            task: $task,
            data: $request->validated(),
            file: $request->file('attachment')
        );

        return new ResourceResponseDto(
            resource: $updated,
            message: "Task updated successfully"
        );
    }

    public function destroy(Task $task): ResourceResponseDto
    {
        $this->service->delete($task);

        return new ResourceResponseDto(
            message: "Task deleted successfully"
        );
    }
}
