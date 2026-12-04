
@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Settings</h1>
        <p>Manage your account information.</p>
    </div>
</div>

<div class="content-card">

    <div class="section-header">
        <div>
            <h3>Profile Information</h3>
            <p class="text-muted">Update your personal details.</p>
        </div>
    </div>

    <form action="{{ route('settings.profile.update') }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <label>Full Name</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}"
                    required
                >
                @error('name')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $user->email) }}"
                    required
                >
                @error('email')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-actions full-width">
                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>

                <a href="{{ route('dashboard') }}"
                   class="btn btn-light">
                    Cancel
                </a>
            </div>

        </div>
    </form>

</div>

<div class="content-card">
    <div class="section-header">
        <div>
            <h3>Password & Security</h3>
            <p class="text-muted">
                Keep your account secure by updating your password.
            </p>
        </div>

        <a href="{{ route('settings.password') }}"
           class="btn btn-light">
            Change Password
        </a>
    </div>
</div>

@endsection
