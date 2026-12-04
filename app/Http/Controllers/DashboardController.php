<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = auth()->id();

        $totalProjects = Project::whereHas(
            'members',
            fn ($query) => $query->where('users.id', $userId)
        )->count();

        $totalTasks = Task::where('assigned_to', $userId)
            ->count();

        $pendingTasks = Task::where('assigned_to', $userId)
            ->where('status', 'pending')
            ->count();

        $completedTasks = Task::where('assigned_to', $userId)
            ->where('status', 'completed')
            ->count();

        return view('dashboard.index', compact(
            'totalProjects',
            'totalTasks',
            'pendingTasks',
            'completedTasks'
        ));
    }
}