<form method="POST" action="{{ $action }}">

    @csrf

    @if($method !== 'POST')
        @method($method)
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="form-grid">

        <div class="form-group">
            <label>Project *</label>

            <select name="project_id" class="form-control" required>
                <option value="">Select Project</option>

                @foreach($projects as $project)
                    <option
                        value="{{ $project->id }}"
                        @selected(old('project_id', $task?->project_id) == $project->id)
                    >
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Assign To</label>

            <select name="assigned_to" class="form-control">
                <option value="">Unassigned</option>

                @foreach($members as $member)
                    <option
                        value="{{ $member->id }}"
                        @selected(old('assigned_to', $task?->assigned_to) == $member->id)
                    >
                        {{ $member->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group full-width">
            <label>Task Title *</label>

            <input
                type="text"
                name="title"
                class="form-control"
                value="{{ old('title', $task?->title) }}"
                required
            >
        </div>

        <div class="form-group full-width">
            <label>Description</label>

            <textarea
                name="description"
                class="form-control"
                rows="5"
            >{{ old('description', $task?->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Status</label>

            <select name="status" class="form-control" required>
                @foreach(\App\Enums\TaskStatus::cases() as $status)
                    <option
                        value="{{ $status->value }}"
                        @selected(old('status', $task?->status?->value ?? 'pending') === $status->value)
                    >
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Priority</label>

            <select name="priority" class="form-control" required>
                @foreach(\App\Enums\TaskPriority::cases() as $priority)
                    <option
                        value="{{ $priority->value }}"
                        @selected(old('priority', $task?->priority?->value ?? 'medium') === $priority->value)
                    >
                        {{ $priority->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Start Date</label>

            <input
                type="date"
                name="start_date"
                class="form-control"
                value="{{ old('start_date', $task?->start_date?->format('Y-m-d')) }}"
            >
        </div>

        <div class="form-group">
            <label>Due Date</label>

            <input
                type="date"
                name="due_date"
                class="form-control"
                value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}"
            >
        </div>

    </div>

    <div class="form-actions">

        <a href="{{ route('tasks.index') }}" class="btn btn-light">
            Cancel
        </a>

        <button type="submit" class="btn btn-primary">
            {{ $method === 'POST' ? 'Create Task' : 'Update Task' }}
        </button>

    </div>

</form>