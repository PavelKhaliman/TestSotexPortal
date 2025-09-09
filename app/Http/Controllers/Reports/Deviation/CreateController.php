<?php

namespace App\Http\Controllers\Reports\Deviation;

use App\Http\Controllers\Controller;
use App\Services\DeviationReportService;
use Illuminate\Contracts\View\View;


class CreateController extends Controller
{
    public function create(DeviationReportService $service): View
    {
        $machines = $service->getMachinesList();
        $employees = $service->getEmployeesList();
        return view('reports.deviation.create', compact('machines','employees'));
    }
}


