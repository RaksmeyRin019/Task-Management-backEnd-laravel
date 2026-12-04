<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Services\ProjectService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProjectMemberController extends Controller
{
    public function __construct(
        protected ProjectService $projectService
    ) {}

    public function store(Request $request, Project $project)
    {
        $this->authorize('managementMembers', $project);

        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'role' => [
                'required',
                Rule::in(['manager', 'member']),
            ],
        ]);

        $this->projectService->addMember(
            $project,
            auth()->id(),
            (int) $validated['user_id'],
            $validated['role']
        );

        return back()->with(
            'success',
            'Team member added successfully.'
        );
    }

    public function destroy(Project $project, User $user)
    {
        $this->authorize('managementMembers', $project);
        
        $this->projectService->removeMember(
            $project->id,
            $user->id,
            auth()->id()
        );

        return back()->with(
            'success',
            'Team member removed successfully.'
        );
    }

    public function show(Project $project)
    {
        $members = $this->projectService->getProjectMembers($project);

        $availableUsers = $this->projectService->getAvailableUsers($project);

        return view('projects.show', compact(
            'project',
            'members',
            'availableUsers'
        ));
    }
}
