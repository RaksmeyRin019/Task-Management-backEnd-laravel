<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Interfaces\ProjectServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Api\Project\StoreProjectRequest;
use App\Http\Requests\Api\Project\UpdateProjectRequest;

class ProjectController extends Controller
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected ProjectServiceInterface $projectService
    )
    {
        //
    }

    // GET: List Projects
    public function index(Request $request): JsonResponse
    {
        $projects = $this->projectService->getProjects(
            $request->user()->id,
            $request->only(['search', 'status']));

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }

    // POST: Create Project
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = $this->projectService->createProject(
            $request->validated(),
            $request->user()->id
        );

        return response()->json([
            'success' =>true,
            'message' => 'Project created successfully.',
            'data' => $project
        ], 201);
    }

    // GET: Project Details
    public function show(Request $request, int $id): JsonResponse
    {
        $project = $this->projectService->getProject(
            $id,
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'data' => $project
        ], 200);
    }

    // PUT: Update Project
    public function update(UpdateProjectRequest $request, int $id): JsonResponse
    {
        $project = $this->projectService->updateProject(
            $id,
            $request->user()->id,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Project updated successfully.',
            'data' => $project
        ], 200);
    }

    // DELETE: Delete Project
    public function destroy(Request $request, int $id): JsonResponse
    {
        $this->projectService->deleteProject(
            $id,
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Project deleted successfully.'
        ], 200);
    }

}
