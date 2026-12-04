<?php

namespace App\Interfaces;

use Carbon\Carbon;
use Illuminate\Support\Collection;

interface ReportRepositoryInterface
{
    public function getSummary(
        int $userId,
        ?Carbon $from,
        ?Carbon $to
    ): array;

    public function getTaskStatusReport(
        int $userId,
        ?Carbon $from,
        ?Carbon $to
    ): array;

    public function getPriorityReport(
        int $userId,
        ?Carbon $from,
        ?Carbon $to
    ): array;

    public function getProjectProgress(
        int $userId
    ): Collection;

    public function getOverdueTasks(
        int $userId
    ): Collection;

    
    


}
