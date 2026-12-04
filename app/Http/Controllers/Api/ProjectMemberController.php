<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Interfaces\ProjectServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Api\Project\StoreProjectMemberRequest;
use App\Http\Requests\Api\Project\UpdateProjectMemberRequest;

class ProjectMemberController extends Controller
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

    // GET: Project Members
    public function index(Request $request, int $id): JsonResponse
    {
        $project = $this->projectService->getProject(
            $id,
            $request->user()->id
        );

        $members = $this->projectService->getProjectMembers($project);

        // $members = $project->users()
        //     ->select('users.id', 'users.name', 'users.email')
        //     ->withPivot('role')
        //     ->get();

        return response()->json([
            'success' => true,
            'message' => 'Project members retrieved successfully.',
            'data' => $members
        ], 200);
    }

    public function store(StoreProjectMemberRequest $request, int $id): JsonResponse
    {
        $project = $this->projectService->getProject(
            $id,
            $request->user()->id
        );

        $project = $this->projectService->addMember(
            $project,
            $request->user()->id,
            $request->validated('user_id'),
            $request->validated('role') ?? 'member'
        );

        return response()->json([
            'success' => true,
            'message' => 'Project member added successfully.',
            'data' => $project->users,
        ], 200);
    }

    public function destroy(Request $request, int $id, int $user): JsonResponse
    {
        $this->projectService->removeMember(
            $id,
            $user,
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Project member removed successfully.',
        ], 200);
    }

    public function update(UpdateProjectMemberRequest $request, int $id, int $user): JsonResponse
    {
        $project = $this->projectService->updateMemberRole(
            $id,
            $user,
            $request->validated('role'),
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Project member role updated successfully.',
            'data' => $this->projectService->getProjectMembers($project),
        ]);
    }

    public function updateRole(
        UpdateProjectMemberRequest $request,
        int $id,
        int $user
    ): JsonResponse {
        $project = $this->projectService->updateMemberRole(
            $id,
            $user,
            $request->validated('role'),
            (int) $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Project member role updated successfully.',
            'data' => $this->projectService->getProjectMembers($project),
        ], 200);
    }
}
