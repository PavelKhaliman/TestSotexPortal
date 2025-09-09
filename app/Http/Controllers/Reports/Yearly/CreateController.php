<?php

namespace App\Http\Controllers\Reports\Yearly;

use App\Http\Controllers\Controller;
use App\Services\YearlyReportService;
use Illuminate\Contracts\View\View;


class CreateController extends Controller
{
    public function create(YearlyReportService $service): View
    {
        $machines = $service->getMachinesList();
        $employees = app(\App\Services\DeviationReportService::class)->getEmployeesList();
        return view('reports.yearly.create', compact('machines','employees'));
    }
}


