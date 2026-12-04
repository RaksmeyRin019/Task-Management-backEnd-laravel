@extends('layouts.app')

@section('title', 'My Tasks')
@section('page-title', 'My Tasks')

@section('content')

<div class="page-header">
    <div>
        <h1>My Tasks</h1>
        <p>Manage and track your project tasks.</p>
    </div>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        + Create Task
    </a>
</div>

<div class="content-card">

    <form method="GET" action="{{ route('tasks.index') }}">

        <div class="filter-grid">

            <input
                type="text"
                name="search"
                placeholder="Search task..."
                value="{{ request('search') }}"
                class="form-control"
            >

            <select name="project_id" class="form-control">
                <option value="">All Projects</option>

                @foreach($projects as $project)
                    <option
                        value="{{ $project->id }}"
                        @selected(request('project_id') == $project->id)
                    >
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="form-control">
                <option value="">All Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
                <option value="review" @selected(request('status') === 'review')>Review</option>
                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
            </select>

            <select name="priority" class="form-control">
                <option value="">All Priority</option>
                <option value="low" @selected(request('priority') === 'low')>Low</option>
                <option value="medium" @selected(request('priority') === 'medium')>Medium</option>
                <option value="high" @selected(request('priority') === 'high')>High</option>
                <option value="urgent" @selected(request('priority') === 'urgent')>Urgent</option>
            </select>

            <button class="btn btn-primary" type="submit">
                Search / Filter
            </button>

            <a href="{{ route('tasks.index') }}" class="btn btn-light">
                Reset
            </a>

        </div>

    </form>

    <div class="table-wrapper">

        <table class="data-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Task</th>
                    <th>Project</th>
                    <th>Assignee</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($tasks as $task)

                    <tr>
                        <td>{{ $tasks->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>{{ $task->title }}</strong>
                        </td>

                        <td>{{ $task->project->name }}</td>

                        <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>

                        <td>
                            <span class="status-badge status-{{ $task->status->value }}">
                                {{ $task->status->label() }}
                            </span>
                        </td>

                        <td>
                            {{ $task->priority->label() }}
                        </td>

                        <td>
                            {{ $task->due_date?->format('d M Y') ?? '-' }}
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a class="btn btn-primary" href="{{ route('tasks.show', $task->id) }}">
                                    View
                                </a>

                                <a class="btn btn-secondary" href="{{ route('tasks.edit', $task->id) }}">
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('tasks.destroy', $task->id) }}"
                                    onsubmit="return confirm('Delete this task?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty-state">
                            No tasks found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-wrapper">
        {{ $tasks->links() }}
    </div>

</div>

@endsection