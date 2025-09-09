<?php

namespace App\Http\Controllers\Reports\Deviation;

use App\Http\Controllers\Controller;
use App\Models\Reports\DeviationReport;
use App\Services\DeviationReportService;
use Illuminate\Contracts\View\View;


class EditController extends Controller
{
    public function edit(DeviationReport $deviationReport, DeviationReportService $service): View
    {
        $service->loadWithRelations($deviationReport);
        $machines = $service->getMachinesList();
        $employees = $service->getEmployeesList();
        return view('reports.deviation.edit', compact('deviationReport','machines','employees'));
    }
}


