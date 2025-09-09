<?php

namespace App\Http\Controllers\Reports\Yearly;

use App\Http\Controllers\Controller;
use App\Models\Reports\YearlyReport;
use App\Services\YearlyReportService;
use Illuminate\Contracts\View\View;


class EditController extends Controller
{
    public function edit(YearlyReport $yearlyReport, YearlyReportService $service): View
    {
        $service->loadWithRelations($yearlyReport);
        $machines = $service->getMachinesList();
        $employees = app(\App\Services\DeviationReportService::class)->getEmployeesList();
        return view('reports.yearly.edit', compact('yearlyReport','machines','employees'));
    }
}


