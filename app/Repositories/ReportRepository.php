<?php

namespace App\Repositories;

use App\Interfaces\ReportRepositoryInterface;
use App\Models\Task;
use Carbon\Carbon;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class ReportRepository implements ReportRepositoryInterface
{
    private function taskQuery(
        int $userId,
        ?Carbon $from = null,
        ?Carbon $to = null
    ) {
        return Task::query()
            ->whereHas('project.users', function ($query) use ($userId) {
                $query->where('users.id', $userId);
            })
            ->when($from, function ($query) use ($from) {
                $query->where('tasks.created_at', '>=', $from);
            })
            ->when($to, function ($query) use ($to) {
                $query->where('tasks.created_at', '<=', $to);
            });
    }

    public function getSummary(
    int $userId,
    ?Carbon $from,
    ?Carbon $to
): array {
    $tasks = $this->taskQuery($userId, $from, $to);

    return [
        'total_projects' => Project::query()
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('users.id', $userId);
            })
            ->count(),

        'total_tasks' => (clone $tasks)->count(),

        'completed_tasks' => (clone $tasks)
            ->where('status', 'completed')
            ->count(),

        'overdue_tasks' => (clone $tasks)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->where('status', '!=', 'completed')
            ->count(),
    ];
}

    public function getTaskStatusReport(
        int $userId,
        ?Carbon $from,
        ?Carbon $to
    ): array {
        $statuses = [
            'pending',
            'in_progress',
            'review',
            'completed',
        ];

        $result = $this->taskQuery($userId,$from,$to)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return collect($statuses)
            ->mapWithKeys(fn ($status) => [
                $status => (int) ($result[$status] ?? 0),
            ])->all();
    }

    public function getPriorityReport(
        int $userId,
        ?Carbon $from,
        ?Carbon $to
    ): array {
        $priorities = [
            'low',
            'medium',
            'high',
            'urgent',
        ];

        $result = $this->taskQuery($userId,$from,$to)
            ->select('priority', DB::raw('count(*) as total'))
            ->groupBy('priority')
            ->pluck('total', 'priority');

        return collect($priorities)
            ->mapWithKeys(fn ($priority) => [
                $priority => (int) ($result[$priority] ?? 0),
            ])->all();
    }

    public function getProjectProgress(int $userId): Collection
    {
        return Project::query()
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('users.id', $userId);
            })
            ->withCount('tasks')
            ->withCount([
                'tasks as completed_tasks_count' => function ($query) {
                    $query->where('status', 'completed');
                },
            ])
            ->latest()
            ->get();
    }

    public function getOverdueTasks(int $userId): Collection
    {
        return $this->taskQuery($userId)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->where('status', '!=', 'completed')
            ->with(['project:id,name', 'assignee:id,name'])
            ->orderBy('due_date')
            ->get();
    }
}
