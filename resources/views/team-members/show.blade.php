
@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Team Member Details</h1>
        <p>View member information and assigned projects.</p>
    </div>

    <a href="{{ route('team-members.index') }}"
       class="btn btn-light">
        Back to Members
    </a>
</div>

<div class="content-card">

    <div class="section-header">
        <h3>Personal Information</h3>
    </div>

    <div class="detail-grid">
        <div class="detail-item">
            <span class="text-muted">Full Name</span>
            <strong>{{ $member->name }}</strong>
        </div>

        <div class="detail-item">
            <span class="text-muted">Email Address</span>
            <strong>{{ $member->email }}</strong>
        </div>

        <div class="detail-item">
            <span class="text-muted">Joined Date</span>
            <strong>
                {{ $member->created_at?->format('d M Y') }}
            </strong>
        </div>

        <div class="detail-item">
            <span class="text-muted">Total Projects</span>
            <strong>{{ $member->projects_count }}</strong>
        </div>
    </div>

</div>

<div class="content-card">

    <div class="section-header">
        <h3>Assigned Projects</h3>
        <span class="member-count">
            {{ $member->projects->count() }} Projects
        </span>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Project Name</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Tasks</th>
                </tr>
            </thead>

            <tbody>
                @forelse($member->projects as $project)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $project->name }}</strong>
                        </td>

                        <td>
                            <span class="role-badge role-{{ $project->pivot->role }}">
                                {{ ucfirst($project->pivot->role) }}
                            </span>
                        </td>

                        <td>
                            <span class="status-badge status-{{ $project->status }}">
                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                            </span>
                        </td>

                        <td>{{ $project->tasks_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <h3>No projects assigned</h3>
                                <p>This member has not joined any project yet.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
