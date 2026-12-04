

@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Team Members</h1>
        <p>Manage and view all members in the system.</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <span class="text-muted">Total Members</span>
        <h2>{{ $members->total() }}</h2>
    </div>
</div>

<div class="content-card">

    <div class="section-header">
        <div>
            <h3>All Team Members</h3>
            <p class="text-muted">
                Browse and search registered users.
            </p>
        </div>
    </div>

    <form method="GET"
          action="{{ route('team-members.index') }}"
          class="filter-grid">

        <div class="form-group">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search name or email..."
                value="{{ request('search') }}"
            >
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                Search
            </button>

            <a href="{{ route('team-members.index') }}"
               class="btn btn-light">
                Reset
            </a>
        </div>
    </form>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Email</th>
                    <th>Projects</th>
                    <th>Joined Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($members as $member)
                    <tr>
                        <td>{{ $members->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>{{ $member->name }}</strong>
                        </td>

                        <td>{{ $member->email }}</td>

                        <td>
                            <span class="member-count">
                                {{ $member->projects_count }}
                            </span>
                        </td>

                        <td>
                            {{ $member->created_at?->format('d M Y') }}
                        </td>

                        <td>
                            <div class="action-buttons">
                                <a
                                    href="{{ route('team-members.show', $member->id) }}"
                                    class="btn btn-light"
                                >
                                    View
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <h3>No team members found</h3>
                                <p>Try searching with another name or email.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $members->links() }}
    </div>

</div>

@endsection
