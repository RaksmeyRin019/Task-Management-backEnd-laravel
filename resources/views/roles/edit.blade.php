
@extends('layouts.app')

@section('title', 'Manage Role Permissions')

@section('content')

<div class="page-header">
    <div>
        <h1>Manage Permissions</h1>
        <p>
            Configure permissions for
            <strong>{{ ucfirst($role->name) }}</strong>
        </p>
    </div>

    <a href="{{ route('roles.index') }}" class="btn btn-light">
        Back
    </a>
</div>

<form action="{{ route('roles.update-permissions', $role) }}"
      method="POST">

    @csrf
    @method('PUT')

    @php
        $permissionGroups = [
            'User Management' => [
                'view users',
                'manage users',
            ],
            'Project Management' => [
                'view projects',
                'create projects',
                'edit projects',
                'delete projects',
                'manage project members',
            ],
            'Task Management' => [
                'view tasks',
                'create tasks',
                'edit tasks',
                'delete tasks',
                'assign tasks',
            ],
            'Reports & Settings' => [
                'view reports',
                'manage settings',
            ],
        ];
    @endphp

    <div class="content-card">

        <div class="section-header">
            <div>
                <h2>{{ ucfirst($role->name) }} Permissions</h2>
                <p class="text-muted">
                    Select the permissions this role can access.
                </p>
            </div>
        </div>

        @foreach($permissionGroups as $group => $groupPermissions)

            <div class="permission-group">

                <div class="permission-group-header">
                    <h3>{{ $group }}</h3>
                </div>

                <div class="permission-grid">

                    @foreach($groupPermissions as $permissionName)

                        @php
                            $permission = $permissions->firstWhere(
                                'name',
                                $permissionName
                            );
                        @endphp

                        @if($permission)

                            <label class="permission-item">

                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->name }}"
                                    {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                >

                                <span>
                                    {{ ucfirst($permission->name) }}
                                </span>

                            </label>

                        @endif

                    @endforeach

                </div>

            </div>

        @endforeach

        <div class="form-actions">
            <a href="{{ route('roles.index') }}"
               class="btn btn-light">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Save Permissions
            </button>
        </div>

    </div>

</form>

@endsection
