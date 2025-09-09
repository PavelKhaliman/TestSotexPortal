<?php

namespace App\Http\Controllers\Reports\Yearly;

use App\Http\Controllers\Controller;
use App\Models\Reports\YearlyReport;
use App\Services\YearlyReportService;


class DeleteController extends Controller
{
    public function delete(YearlyReport $yearlyReport, YearlyReportService $service)
    {
        $service->delete($yearlyReport);
        return redirect()->route('index.yearly.report');
    }
}


