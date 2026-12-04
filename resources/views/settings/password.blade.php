
@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Change Password</h1>
        <p>Update your account password.</p>
    </div>
</div>

<div class="content-card">

    <form action="{{ route('settings.password.update') }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group full-width">
                <label>Current Password</label>
                <input
                    type="password"
                    name="current_password"
                    class="form-control"
                    required
                >
                @error('current_password')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>New Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >
                @error('password')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Confirm New Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    required
                >
            </div>

            <div class="form-actions full-width">
                <button type="submit" class="btn btn-primary">
                    Update Password
                </button>

                <a href="{{ route('settings.index') }}"
                   class="btn btn-light">
                    Cancel
                </a>
            </div>

        </div>
    </form>

</div>

@endsection
