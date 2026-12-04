
@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
    <div class="page-header">
        <div>
            <h2>Edit Project</h2>
            <p>Update your project information and settings.</p>
        </div>

        <a href="{{ route('projects.index') }}" class="btn btn-light">
            Back to Projects
        </a>
    </div>

    <div class="content-card">
        <div class="section-header">
            <div>
                <h3>Project Information</h3>
                <p>Update the details of this project below.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('projects.update', $project->id) }}">
            @csrf
            @method('PUT')

            @include('projects.form')

            <div class="form-actions">
                <a href="{{ route('projects.show', $project->id) }}"
                   class="btn btn-light">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Project
                </button>
            </div>
        </form>
    </div>
@endsection
