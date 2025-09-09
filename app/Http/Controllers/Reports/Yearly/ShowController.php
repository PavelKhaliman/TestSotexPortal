<?php

namespace App\Http\Controllers\Reports\Yearly;

use App\Http\Controllers\Controller;
use App\Models\Reports\YearlyReport;
use App\Services\YearlyReportService;
use Illuminate\Contracts\View\View;


class ShowController extends Controller
{
    public function show(YearlyReport $yearlyReport, YearlyReportService $service): View
    {
        $service->loadWithRelations($yearlyReport);
        return view('reports.yearly.show', compact('yearlyReport'));
    }
}


