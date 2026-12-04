@extends('layouts.app')

@section('title', 'Task Details')
@section('page-title', 'Task Details')

@section('content')

<div class="page-header">

    <div>
        <h1>{{ $task->title }}</h1>
        <p>Task information and details.</p>
    </div>

    <a href="{{ route('tasks.edit', $task->id) }}"
       class="btn btn-primary">
        Edit Task
    </a>

</div>

<div class="content-card">

    <h3>Task Information</h3>

    <div class="detail-grid">

        <div>
            <label>Project</label>
            <p>{{ $task->project->name }}</p>
        </div>

        <div>
            <label>Created By</label>
            <p>{{ $task->creator->name }}</p>
        </div>

        <div>
            <label>Assigned To</label>
            <p>{{ $task->assignee?->name ?? 'Unassigned' }}</p>
        </div>

        <div>
            <label>Status</label>
            <p>{{ $task->status->label() }}</p>
        </div>

        <div>
            <label>Priority</label>
            <p>{{ $task->priority->label() }}</p>
        </div>

        <div>
            <label>Due Date</label>
            <p>{{ $task->due_date?->format('d M Y') ?? '-' }}</p>
        </div>

    </div>

    <hr>

    <h3>Description</h3>

    <p class="description">
        {{ $task->description ?: 'No description provided.' }}
    </p>

    <a href="{{ route('tasks.index') }}" class="btn btn-light">
        Back to Tasks
    </a>

</div>

@endsection