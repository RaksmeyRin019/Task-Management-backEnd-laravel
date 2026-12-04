
<div class="form-grid">

    {{-- Project Name --}}
    <div class="form-group full-width">
        <label for="name">
            Project Name <span class="required">*</span>
        </label>

        <input
            type="text"
            id="name"
            name="name"
            class="form-control"
            value="{{ old('name', $project->name ?? '') }}"
            placeholder="Enter project name"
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
            id="description"
            name="description"
            class="form-control"
            rows="5"
            placeholder="Enter project description"
        >{{ old('description', $project->description ?? '') }}</textarea>

        @error('description')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Status --}}
    <div class="form-group">
        <label for="status">Status</label>

        <select
            id="status"
            name="status"
            class="form-control"
            required
        >
            @foreach(['active', 'on_hold', 'completed'] as $status)
                <option
                    value="{{ $status }}"
                    @selected(old('status', $project->status ?? 'active') === $status)
                >
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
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
            id="start_date"
            name="start_date"
            class="form-control"
            value="{{ old('start_date', isset($project) ? $project->start_date?->format('Y-m-d') : '') }}"
        >

        @error('start_date')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>

    {{-- End Date --}}
    <div class="form-group">
        <label for="end_date">End Date</label>

        <input
            type="date"
            id="end_date"
            name="end_date"
            class="form-control"
            value="{{ old('end_date', isset($project) ? $project->end_date?->format('Y-m-d') : '') }}"
            min="{{ old('start_date', isset($project) ? $project->start_date?->format('Y-m-d') : '') }}"
        >

        @error('end_date')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>

</div>

{{-- <div class="form-actions">
    <a href="{{ route('projects.index') }}" class="btn btn-light">
        Cancel
    </a>

    <button type="submit" class="btn btn-primary">
        {{ isset($project) ? 'Update Project' : 'Create Project' }}
    </button>
</div> --}}
