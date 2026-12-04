<?php

namespace App\Http\Controllers;

use App\Interfaces\ReportServiceInterface;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected ReportServiceInterface $reportService
    )
    {
        //
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $reportData = $this->reportService->getReportData(auth()->id(), $validated);

        return view('reports.index', array_merge($reportData, ['filters' => $validated]));
    }
}
