<?php

namespace App\Interfaces;

interface ReportServiceInterface
{
    public function getReportData(
        int $userId,
        array $filters = []
    ): array;
}
