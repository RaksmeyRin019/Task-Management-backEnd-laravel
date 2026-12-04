@extends('layouts.app')

@section('title', 'Create Task')
@section('page-title', 'Create Task')

@section('content')

<div class="page-header">
    <div>
        <h1>Create Task</h1>
        <p>Add a new task to your project.</p>
    </div>
</div>

<div class="content-card">

    @include('tasks.form', [
        'task' => null,
        'action' => route('tasks.store'),
        'method' => 'POST'
    ])

</div>

@endsection