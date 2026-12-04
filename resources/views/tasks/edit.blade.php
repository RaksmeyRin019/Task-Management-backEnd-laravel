@extends('layouts.app')

@section('title', 'Edit Task')
@section('page-title', 'Edit Task')

@section('content')

<div class="page-header">
    <div>
        <h1>Edit Task</h1>
        <p>Update task information.</p>
    </div>
</div>

<div class="content-card">

    @include('tasks.form', [
        'task' => $task,
        'action' => route('tasks.update', $task->id),
        'method' => 'PUT'
    ])

</div>

@endsection