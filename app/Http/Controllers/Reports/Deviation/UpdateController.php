<?php

namespace App\Http\Controllers\Reports\Deviation;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeviationReport\UpdateRequest;
use App\Models\Reports\DeviationReport;
use App\Services\DeviationReportService;
use Illuminate\Http\RedirectResponse;


class UpdateController extends Controller
{
    public function update(UpdateRequest $request, DeviationReport $deviationReport, DeviationReportService $service): RedirectResponse
    {
        $data = $request->validated();
        $service->update($deviationReport, $data);
        return redirect()->route('show.deviation.report', $deviationReport->id);
    }
}


