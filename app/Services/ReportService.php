<?php

namespace App\Services;

use App\Interfaces\ReportServiceInterface;
use App\Interfaces\ReportRepositoryInterface;
use Carbon\Carbon;

class ReportService implements ReportServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected ReportRepositoryInterface $reportRepository
    )
    {
        //
    }

    public function getReportData(int $userId, array $filters = []): array
    {
        $from = !empty($filters['from']) ? Carbon::parse($filters['from'])->startOfDay() : null;
        $to = !empty($filters['to']) ? Carbon::parse($filters['to'])->endOfDay() : null;

        return [
            'summary' => $this->reportRepository->getSummary($userId, $from, $to),
            'taskStatus' => $this->reportRepository->getTaskStatusReport($userId, $from, $to),
            'priority' => $this->reportRepository->getPriorityReport($userId, $from, $to),
            'projects' => $this->reportRepository->getProjectProgress($userId),
            'overdueTasks' => $this->reportRepository->getOverdueTasks($userId),
        ];
    }
}
