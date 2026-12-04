
@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Reports & Analytics</h1>
        <p>Monitor project progress and task performance.</p>
    </div>
</div>

{{-- Date Filter --}}
<div class="content-card">
    <form method="GET"
          action="{{ route('reports.index') }}"
          class="filter-grid">

        <div class="form-group">
            <label>From Date</label>
            <input
                type="date"
                name="from"
                class="form-control"
                value="{{ $filters['from'] ?? '' }}"
            >
        </div>

        <div class="form-group">
            <label>To Date</label>
            <input
                type="date"
                name="to"
                class="form-control"
                value="{{ $filters['to'] ?? '' }}"
            >
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                Apply Filter
            </button>

            <a href="{{ route('reports.index') }}"
               class="btn btn-light">
                Reset
            </a>
        </div>
    </form>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif
</div>

{{-- Summary Cards --}}
<div class="stats-grid">

    <div class="stat-card">
        <span>Total Projects</span>
        <h2>{{ $summary['total_projects'] }}</h2>
    </div>

    <div class="stat-card">
        <span>Total Tasks</span>
        <h2>{{ $summary['total_tasks'] }}</h2>
    </div>

    <div class="stat-card">
        <span>Completed Tasks</span>
        <h2>{{ $summary['completed_tasks'] }}</h2>
    </div>

    <div class="stat-card">
        <span>Overdue Tasks</span>
        <h2>{{ $summary['overdue_tasks'] }}</h2>
    </div>

</div>

{{-- Task Status Report --}}
<div class="content-card">

    <div class="section-header">
        <h3>Task Status Report</h3>
    </div>

    @php
        $maxStatus = max(1, ...array_values($taskStatus));
    @endphp

    @foreach($taskStatus as $status => $total)
        <div class="report-item">
            <div class="progress-heading">
                <span>{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                <strong>{{ $total }}</strong>
            </div>

            <div class="progress-track">
                <div class="progress-fill"
                     style="width: {{ ($total / $maxStatus) * 100 }}%">
                </div>
            </div>
        </div>
    @endforeach

</div>

{{-- Priority Report --}}
<div class="content-card">

    <div class="section-header">
        <h3>Task Priority Report</h3>
    </div>

    @php
        $maxPriority = max(1, ...array_values($priority));
    @endphp

    @foreach($priority as $level => $total)
        <div class="report-item">
            <div class="progress-heading">
                <span>{{ ucfirst($level) }}</span>
                <strong>{{ $total }}</strong>
            </div>

            <div class="progress-track">
                <div class="progress-fill"
                     style="width: {{ ($total / $maxPriority) * 100 }}%">
                </div>
            </div>
        </div>
    @endforeach

</div>

{{-- Project Progress --}}
<div class="content-card">

    <div class="section-header">
        <h3>Project Progress</h3>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Project</th>
                    <th>Status</th>
                    <th>Total Tasks</th>
                    <th>Completed</th>
                    <th>Progress</th>
                </tr>
            </thead>

            <tbody>
                @forelse($projects as $project)
                    @php
                        $progress = $project->tasks_count > 0
                            ? round(
                                ($project->completed_tasks_count / $project->tasks_count) * 100
                            )
                            : 0;
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $project->name }}</strong>
                        </td>

                        <td>
                            <span class="status-badge status-{{ $project->status }}">
                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                            </span>
                        </td>

                        <td>{{ $project->tasks_count }}</td>

                        <td>{{ $project->completed_tasks_count }}</td>

                        <td>
                            <div class="project-progress">
                                <strong>{{ $progress }}%</strong>

                                <div class="progress-track">
                                    <div class="progress-fill"
                                         style="width: {{ $progress }}%">
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <h3>No projects found</h3>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- Overdue Tasks --}}
<div class="content-card">

    <div class="section-header">
        <h3>Overdue Tasks</h3>

        <span class="member-count">
            {{ $overdueTasks->count() }} Tasks
        </span>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Project</th>
                    <th>Assignee</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($overdueTasks as $task)
                    <tr>
                        <td>
                            <strong>{{ $task->title }}</strong>
                        </td>

                        <td>{{ $task->project?->name ?? '-' }}</td>

                        <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>

                        <td>
                            {{ $task->due_date?->format('d M Y') }}
                        </td>

                        <td>
                            <span class="status-badge status-{{ $task->status->value ?? $task->status }}">
                                {{ ucfirst(str_replace('_', ' ', $task->status->value ?? $task->status)) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <h3>No overdue tasks</h3>
                                <p>All tasks are on schedule.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
    
@endsection
