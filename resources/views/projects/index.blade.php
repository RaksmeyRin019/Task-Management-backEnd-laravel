
@extends('layouts.app')

@section('title', 'Projects')

@section('content')

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Projects</h2>
            <p>Manage your projects and team members.</p>
        </div>

        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            + Create Project
        </a>
    </div>

    {{-- Project Table --}}
    <div class="content-card">
        <form action="{{ route('projects.index') }}"
              method="GET"
              class="filter-grid">

            <div class="form-group">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search project..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="form-group">
                <select name="status" class="form-control">
                    <option value="">All Status</option>

                    <option value="active"
                        @selected(request('status') === 'active')>
                        Active
                    </option>

                    <option value="on_hold"
                        @selected(request('status') === 'on_hold')>
                        On Hold
                    </option>

                    <option value="completed"
                        @selected(request('status') === 'completed')>
                        Completed
                    </option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    Search
                </button>

                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    Reset
                </a>
            </div>

        </form>

        <div class="section-header">
            <div>
                <h3>All Projects</h3>
                <p>Overview of your projects and their progress.</p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">

                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Owner</th>
                        <th>Status</th>
                        <th>Tasks</th>
                        <th>Progress</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($projects as $project)

                        @php
                            $progress = min(100, max(0, (float) ($project->progress ?? 0)));
                        @endphp

                        <tr>
                            {{-- Project --}}
                            <td>
                                <strong>{{ $project->name }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ Str::limit($project->description, 45) }}
                                </small>
                            </td>

                            {{-- Owner --}}
                            <td>
                                {{ $project->owner?->name ?? 'N/A' }}
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="status-badge status-{{ $project->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                </span>
                            </td>

                            {{-- Tasks Count --}}
                            <td>
                                {{ $project->tasks_count ?? $project->tasks->count() }}
                            </td>

                            {{-- Progress --}}
                            <td>
                                <div class="project-progress">
                                    <div class="progress-track">
                                        <div
                                            class="progress-fill"
                                            style="width: {{ $progress }}%">
                                        </div>
                                    </div>

                                    <small>{{ number_format($progress, 0) }}%</small>
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="action-links">
                                    <a class="btn btn-primary" href="{{ route('projects.show', $project->id) }}">
                                        View
                                    </a>

                                    @can('update', $project)
                                        <a class="btn btn-secondary" href="{{ route('projects.edit', $project->id) }}">
                                            Edit
                                        </a>
                                    @endcan

                                    @can('delete', $project)
                                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" type="submit">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <h3>No Projects Found</h3>
                                    <p>You haven't created any projects yet.</p>

                                    @can('create', App\Models\Project::class)
                                        <a href="{{ route('projects.create') }}"
                                           class="btn btn-primary">
                                            Create Your First Project
                                        </a>
                                    @endcan
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($projects->hasPages())
            <div class="pagination-wrapper">
                {{ $projects->withQueryString()->links() }}
            </div>
        @endif

    </div>

@endsection
