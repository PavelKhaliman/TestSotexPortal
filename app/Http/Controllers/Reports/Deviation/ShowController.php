<?php

namespace App\Http\Controllers\Reports\Deviation;

use App\Http\Controllers\Controller;
use App\Models\Reports\DeviationReport;
use App\Services\DeviationReportService;
use Illuminate\Contracts\View\View;


class ShowController extends Controller
{
    public function show(DeviationReport $deviationReport, DeviationReportService $service): View
    {
        $service->loadWithRelations($deviationReport);
        return view('reports.deviation.show', compact('deviationReport'));
    }
}


