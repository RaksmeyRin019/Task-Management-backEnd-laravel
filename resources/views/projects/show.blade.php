
@extends('layouts.app')

@section('title', 'Project Details')

@section('content')
@php
    $isOwner = (int) $project->owner_id === (int) auth()->id();

    $totalTasks = $project->tasks->count();

    $completedTasks = $project->tasks->filter(function ($task) {
        $status = $task->status instanceof \BackedEnum
            ? $task->status->value
            : $task->status;

        return $status === 'completed';
    })->count();

    $progress = min(100, max(0, (int) ($project->progress ?? 0)));

    $projectStatus = $project->status instanceof \BackedEnum
        ? $project->status->value
        : $project->status;
@endphp

{{-- Page Header --}}
<div class="page-header">
    <div>
        <h2>{{ $project->name }}</h2>
        <p>{{ $project->description ?: 'No project description available.' }}</p>
    </div>

    <div class="action-links">
        <a href="{{ route('projects.index') }}" class="btn btn-light">
            Back
        </a>

        @if($isOwner)
            <a href="{{ route('projects.edit', $project->id) }}"
               class="btn btn-primary">
                Edit Project
            </a>
        @endif
    </div>
</div>

{{-- Statistics --}}
<div class="stats-grid">

    <div class="stat-card">
        <div>
            <span>Total Tasks</span>
            <h2>{{ $totalTasks }}</h2>
        </div>
        <div class="stat-icon blue">
            <i class="fas fa-list-check"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <span>Completed Tasks</span>
            <h2>{{ $completedTasks }}</h2>
        </div>
        <div class="stat-icon green">
            <i class="fas fa-check-circle"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <span>Team Members</span>
            <h2>{{ $project->users->count() }}</h2>
        </div>
        <div class="stat-icon purple">
            <i class="fas fa-users"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <span>Progress</span>
            <h2>{{ $progress }}%</h2>
        </div>
        <div class="stat-icon orange">
            <i class="fas fa-chart-line"></i>
        </div>
    </div>

</div>

{{-- Project Information --}}
<div class="content-card">

    <div class="section-header">
        <div>
            <h3>Project Information</h3>
            <p>Overview and details about this project.</p>
        </div>

        <span class="status-badge status-{{ $projectStatus }}">
            {{ ucfirst(str_replace('_', ' ', $projectStatus)) }}
        </span>
    </div>

    <div class="detail-grid">

        <div class="detail-item">
            <span>Project Name</span>
            <strong>{{ $project->name }}</strong>
        </div>

        <div class="detail-item">
            <span>Project Owner</span>
            <strong>{{ $project->owner?->name ?? 'N/A' }}</strong>
        </div>

        <div class="detail-item">
            <span>Start Date</span>
            <strong>
                {{ $project->start_date?->format('d M Y') ?? 'N/A' }}
            </strong>
        </div>

        <div class="detail-item">
            <span>End Date</span>
            <strong>
                {{ $project->end_date?->format('d M Y') ?? 'N/A' }}
            </strong>
        </div>

    </div>

    <div class="project-progress">
        <div class="progress-heading">
            <strong>Project Progress</strong>
            <span>{{ $progress }}%</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill"
                 style="width: {{ $progress }}%">
            </div>
        </div>
    </div>

</div>


{{-- Team Members --}}
<div class="content-card">

    <div class="section-header">
        <div>
            <h3>Team Members</h3>
            <p>Manage people working on this project.</p>
        </div>

        <span class="member-count">
            {{ $members->count() }} Members
        </span>
    </div>

    {{-- Add Member Form --}}
    @if($availableUsers->isNotEmpty())
        <div class="add-members-section">
            <form
                action="{{ route('projects.members.store', $project->id) }}"
                method="POST"
                class="form-grid"
            >
                @csrf

                <div class="form-group">
                    <label for="user_id">Select User</label>

                    <select
                        name="user_id"
                        id="user_id"
                        class="form-control"
                        required
                    >
                        <option value="">Choose a user</option>

                        @foreach($availableUsers as $user)
                            <option
                                value="{{ $user->id }}"
                                @selected(old('user_id') == $user->id)
                            >
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>

                    @error('user_id')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="role">Role</label>

                    <select
                        name="role"
                        id="role"
                        class="form-control"
                        required
                    >
                        <option value="member"
                            @selected(old('role', 'member') === 'member')>
                            Member
                        </option>

                        <option value="manager"
                            @selected(old('role') === 'manager')>
                            Manager
                        </option>
                    </select>

                    @error('role')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>&nbsp;</label>

                    <button type="submit" class="btn btn-primary">
                        + Add Member
                    </button>
                </div>
            </form>
        </div>
    @else
        <p class="text-muted">All available users are already members.</p>
    @endif

    {{-- Members Table --}}
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($members as $member)
                    <tr>
                        <td>
                            <strong>{{ $member->name }}</strong>
                        </td>

                        <td>{{ $member->email }}</td>

                        <td>
                            <span class="role-badge role-{{ $member->pivot->role }}">
                                {{ ucfirst($member->pivot->role) }}
                            </span>
                        </td>

                        <td>
                            @if((int) $project->owner_id !== (int) $member->id)
                                <form
                                    action="{{ route('projects.members.destroy', [$project->id, $member->id]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to remove this member?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Remove
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">Project Owner</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            No team members found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>


{{-- Project Members --}}
<div class="content-card">

    <div class="section-header">
        <div>
            <h3>Project Members</h3>
            <p>Manage people working on this project.</p>
        </div>

        <span class="member-count">
            {{ $project->users->count() }} Members
        </span>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($project->users as $member)
                    <tr>
                        <td>
                            <div class="member-profile">
                                <div class="member-avatar">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                </div>

                                <strong>{{ $member->name }}</strong>
                            </div>
                        </td>

                        <td>{{ $member->email }}</td>

                        <td>
                            <span class="role-badge role-{{ $member->pivot->role }}">
                                {{ ucfirst($member->pivot->role) }}
                            </span>
                        </td>

                        <td>
                            @if($isOwner && (int) $member->id !== (int) $project->owner_id)
                                <form method="POST"
                                      action="{{ route('projects.members.remove', [$project->id, $member->id]) }}"
                                      onsubmit="return confirm('Remove this member?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="link-danger">
                                        Remove
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <p>No members found.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Add Members --}}
    @if($isOwner)
        <div class="add-members-section">

            <h3>Add Members</h3>

            @if($availableUsers->isNotEmpty())
                <form method="POST"
                      action="{{ route('projects.members.add', $project->id) }}">
                    @csrf

                    <div class="form-group">
                        <label for="members">Select Users</label>

                        <select name="members[]"
                                id="members"
                                class="form-control"
                                multiple
                                required>
                            @foreach($availableUsers as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>

                        <small>Hold Ctrl to select multiple users.</small>

                        @error('members')
                            <small class="error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            Add Members
                        </button>
                    </div>
                </form>
            @else
                <p class="empty-message">
                    All users are already members of this project.
                </p>
            @endif

        </div>
    @endif

</div>

{{-- Project Tasks --}}
<div class="content-card">

    <div class="section-header">
        <div>
            <h3>Project Tasks</h3>
            <p>Tasks assigned to this project.</p>
        </div>

        <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}"
           class="btn btn-light">
            View All Tasks
        </a>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Assignee</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($project->tasks as $task)
                    @php
                        $taskStatus = $task->status instanceof \BackedEnum
                            ? $task->status->value
                            : $task->status;

                        $taskPriority = $task->priority instanceof \BackedEnum
                            ? $task->priority->value
                            : $task->priority;
                    @endphp

                    <tr>
                        <td>
                            <a href="{{ route('tasks.show', $task->id) }}">
                                {{ $task->title }}
                            </a>
                        </td>

                        <td>
                            {{ $task->assignee?->name ?? 'Unassigned' }}
                        </td>

                        <td>
                            <span class="status-badge status-{{ $taskStatus }}">
                                {{ ucfirst(str_replace('_', ' ', $taskStatus)) }}
                            </span>
                        </td>

                        <td>
                            <span class="priority-badge priority-{{ $taskPriority }}">
                                {{ ucfirst($taskPriority) }}
                            </span>
                        </td>

                        <td>
                            {{ $task->due_date?->format('d M Y') ?? 'N/A' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <p>No tasks in this project.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
