
@extends('layouts.app')

@section('title', 'Create Project')

@section('content')

<div class="page-header">
    <div>
        <h2>Create Project</h2>
        <p>Create and manage your project information.</p>
    </div>

    <a href="{{ route('projects.index') }}" class="btn btn-light">
        <i class="fas fa-arrow-left"></i>
        Back to Projects
    </a>
</div>

<div class="content-card">

    <div class="section-header">
        <div>
            <h3>Project Information</h3>
            <p>Please fill in the information below to create a new project.</p>
        </div>
    </div>

    <form action="{{ route('projects.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            {{-- Project Name --}}
            <div class="form-group full-width">
                <label for="name">
                    Project Name <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    placeholder="Enter project name"
                    value="{{ old('name') }}"
                    required
                >

                @error('name')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Description --}}
            <div class="form-group full-width">
                <label for="description">Description</label>

                <textarea
                    name="description"
                    id="description"
                    class="form-control"
                    rows="5"
                    placeholder="Enter project description"
                >{{ old('description') }}</textarea>

                @error('description')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Status --}}
            <div class="form-group">
                <label for="status">Project Status</label>

                <select name="status" id="status" class="form-control">
                    <option value="active"
                        @selected(old('status', 'active') === 'active')>
                        Active
                    </option>

                    <option value="on_hold"
                        @selected(old('status') === 'on_hold')>
                        On Hold
                    </option>

                    <option value="completed"
                        @selected(old('status') === 'completed')>
                        Completed
                    </option>
                </select>

                @error('status')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Start Date --}}
            <div class="form-group">
                <label for="start_date">Start Date</label>

                <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    class="form-control"
                    value="{{ old('start_date') }}"
                >

                @error('start_date')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Due Date --}}
            <div class="form-group">
                <label for="due_date">Due Date</label>

                <input
                    type="date"
                    name="due_date"
                    id="due_date"
                    class="form-control"
                    value="{{ old('due_date') }}"
                    min="{{ old('start_date') }}"
                >

                @error('due_date')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

        </div>

        {{-- Form Actions --}}
        <div class="form-actions">

            <a href="{{ route('projects.index') }}"
               class="btn btn-light">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Create Project
            </button>

        </div>

    </form>

</div>

@endsection
