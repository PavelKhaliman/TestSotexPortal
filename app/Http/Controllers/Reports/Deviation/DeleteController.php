<?php

namespace App\Http\Controllers\Reports\Deviation;

use App\Http\Controllers\Controller;
use App\Models\Reports\DeviationReport;
use App\Services\DeviationReportService;


class DeleteController extends Controller
{
    public function delete(DeviationReport $deviationReport, DeviationReportService $service)
    {
        $service->delete($deviationReport);
        return redirect()->route('index.deviation.report');
    }
}


