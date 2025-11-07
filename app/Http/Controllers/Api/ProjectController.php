<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Responses\DTO\CollectionResponseDto;
use App\Http\Responses\DTO\ResourceResponseDto;
use App\Models\Project;
use App\Services\ProjectService;
use Symfony\Component\HttpFoundation\Response;

class ProjectController extends Controller
{
    public function __construct(protected ProjectService $service)
    {
    }

    public function index(): CollectionResponseDto
    {
        $projects = $this->service->list(auth()->user());

        return new CollectionResponseDto(
            collection: $projects,
            message: "Ok"
        );
    }

    public function store(StoreProjectRequest $request): ResourceResponseDto
    {
        $project = $this->service->create(auth()->user(), $request->validated());

        return new ResourceResponseDto(
            resource: $project,
            message: "Project created successfully",
            statusCode: Response::HTTP_CREATED
        );
    }

    public function show(Project $project): ResourceResponseDto
    {
        $projectData = $this->service->show($project);

        return new ResourceResponseDto(
            resource: $projectData,
            message: "Ok"
        );
    }

    public function update(UpdateProjectRequest $request, Project $project): ResourceResponseDto
    {
        $updated = $this->service->update($project, $request->validated());

        return new ResourceResponseDto(
            resource: $updated,
            message: "Project updated successfully"
        );
    }

    public function destroy(Project $project): ResourceResponseDto
    {
        $this->service->delete($project);

        return new ResourceResponseDto(
            message: "Project deleted successfully"
        );
    }
}
