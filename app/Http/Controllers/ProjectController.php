<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddProjectMembersRequest;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Interfaces\ProjectRepositoryInterface;
use App\Interfaces\ProjectServiceInterface;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectServiceInterface $projectService,
        protected ProjectRepositoryInterface $projectRepository
    ) {}

    public function index(Request $request)
    {

        $projects = $this->projectService->getProjects(
            auth()->id(),
            $request->only(['search', 'status'])
        );

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $this->authorize('create', Project::class);

        return view('projects.create');
    }

    public function store(StoreProjectRequest $request)
    {
        $this->projectService->createProject(
            $request->validated(),
            auth()->id()
        );

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function show(int $id)
    {
        $project = $this->projectService->getProject(
            $id,
            auth()->id()
        );

        $availableUsers = $this->projectRepository
            ->getAvailableUsers($project);

        return view('projects.show', compact(
            'project',
            'availableUsers'
        ));
    }

    public function edit(int $id, Project $project)
    {
        $this->authorize('update', $project);

        $project = $this->projectService->getProject(
            $id,
            auth()->id()
        );

        if ((int) $project->owner_id !== (int) auth()->id()) {
            abort(403);
        }

        return view('projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, int $id)
    {
        $this->projectService->updateProject(
            $id,
            $request->validated(),
            auth()->id()
        );

        return redirect()
            ->route('projects.show', $id)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(int $id, Project $project)
    {
        $this->authorize('delete', $project);

        $this->projectService->deleteProject(
            $id,
            auth()->id()
        );

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    public function addMembers(
        AddProjectMembersRequest $request,
        int $id
    ) {
        $this->projectService->addMembers(
            $id,
            $request->validated('members'),
            auth()->id()
        );

        return back()->with(
            'success',
            'Project members added successfully.'
        );
    }

    public function removeMember(int $id, int $memberId)
    {
        $this->projectService->removeMember(
            $id,
            $memberId,
            auth()->id()
        );

        return back()->with(
            'success',
            'Project member removed successfully.'
        );
    }
}
