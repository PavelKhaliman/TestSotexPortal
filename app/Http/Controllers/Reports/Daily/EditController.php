<?php

namespace App\Http\Controllers\Reports\Daily;

use App\Http\Controllers\Controller;
use App\Models\Reports\DailyReport;
use App\Services\DailyReportService;
use Illuminate\Contracts\View\View;


class EditController extends Controller
{
    public function edit(DailyReport $dailyReport, DailyReportService $service): View
    {
        $service->loadWithRelations($dailyReport);
        $machines = $service->getMachinesList();
        return view('reports.daily.edit', compact('dailyReport','machines'));
    }
}


