<?php

namespace App\Http\Controllers\Reports\Daily;

use App\Http\Controllers\Controller;
use App\Models\Reports\DailyReport;
use App\Services\DailyReportService;
use Illuminate\Contracts\View\View;


class ShowController extends Controller
{
    public function show(DailyReport $dailyReport, DailyReportService $service): View
    {
        $service->loadWithRelations($dailyReport);
        return view('reports.daily.show', compact('dailyReport'));
    }
}


