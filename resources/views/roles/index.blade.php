
@extends('layouts.app')

@section('title', 'Role & Permission Management')

@section('content')

<div class="page-header">
    <div>
        <h1>Role & Permission Management</h1>
        <p>Manage system roles and permissions</p>
    </div>
</div>

{{-- Statistics --}}
<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Roles</h3>
        <div class="stat-number">{{ $roles->count() }}</div>
    </div>

    <div class="stat-card">
        <h3>Total Permissions</h3>
        <div class="stat-number">{{ $permissions->count() }}</div>
    </div>

    <div class="stat-card">
        <h3>Total Users</h3>
        <div class="stat-number">{{ $users->count() }}</div>
    </div>
</div>

{{-- Flash Message --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Roles List --}}
<div class="content-card">
    <div class="section-header">
        <div>
            <h2>System Roles</h2>
            <p class="text-muted">
                Manage available roles in your application.
            </p>
        </div>
    </div>

    <div class="roles-grid">
        @foreach($roles as $role)
            <div class="role-card">

                <div class="role-card-header">
                    <div>
                        <h3>{{ ucfirst($role->name) }}</h3>
                        <span class="role-badge">
                            {{ $role->permissions->count() }} Permissions
                        </span>
                    </div>
                </div>

                <p class="text-muted">
                    {{ $role->users_count }} assigned users
                </p>

                <div class="role-permission-preview">
                    @foreach($role->permissions->take(4) as $permission)
                        <span class="permission-tag">
                            {{ $permission->name }}
                        </span>
                    @endforeach

                    @if($role->permissions->count() > 4)
                        <span class="text-muted">
                            +{{ $role->permissions->count() - 4 }} more
                        </span>
                    @endif
                </div>

                <div class="action-buttons">
                    <a href="{{ route('roles.edit', $role) }}"
                       class="btn btn-primary">
                        Manage Permissions
                    </a>
                </div>

            </div>
        @endforeach
    </div>
</div>

{{-- Assign Role to User --}}
<div class="content-card">
    <div class="section-header">
        <div>
            <h2>Assign Role to User</h2>
            <p class="text-muted">
                Assign a system role to an existing user.
            </p>
        </div>
    </div>

    <form action="{{ route('roles.assign-user') }}"
          method="POST">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Select User</label>

                <select name="user_id"
                        class="form-control"
                        required>
                    <option value="">Choose user</option>

                    @foreach($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Select Role</label>

                <select name="role"
                        class="form-control"
                        required>
                    <option value="">Choose role</option>

                    @foreach($roles as $role)
                        <option value="{{ $role->name }}">
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Assign Role
            </button>
        </div>

    </form>
</div>

@endsection
