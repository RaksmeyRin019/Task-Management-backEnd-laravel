@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')

    <div class="page-header">

        <div>
            <h1>Dashboard</h1>

            <p>
                Welcome back, {{ auth()->user()->name }}.
                Here's your project overview.
            </p>
        </div>

        <a href="#" class="btn btn-primary">
            + Create Project
        </a>

    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <p>Total Projects</p>
            <h2>{{ $totalProjects ?? 0 }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Tasks</p>
            <h2>{{ $totalTasks ?? 0 }}</h2>
        </div>

        <div class="stat-card">
            <p>Pending Tasks</p>
            <h2>{{ $pendingTasks ?? 0 }}</h2>
        </div>

        <div class="stat-card">
            <p>Completed Tasks</p>
            <h2>{{ $completedTasks ?? 0 }}</h2>
        </div>

    </div>

    <div class="content-card">

        <h3>Recent Activities</h3>

        <p style="color:#64748b; margin-top:15px;">
            No recent activities available.
        </p>

    </div>

@endsection