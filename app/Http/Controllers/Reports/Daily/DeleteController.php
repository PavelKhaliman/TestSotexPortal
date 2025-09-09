<?php

namespace App\Http\Controllers\Reports\Daily;

use App\Http\Controllers\Controller;
use App\Models\Reports\DailyReport;
use App\Services\DailyReportService;


class DeleteController extends Controller
{
    public function delete(DailyReport $dailyReport, DailyReportService $service)
    {
        $service->delete($dailyReport);
        return redirect()->route('index.daily.report');
    }
}


