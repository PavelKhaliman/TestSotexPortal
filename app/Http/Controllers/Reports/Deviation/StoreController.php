<?php

namespace App\Http\Controllers\Reports\Deviation;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeviationReport\StoreRequest;
use App\Services\DeviationReportService;
use Illuminate\Http\RedirectResponse;


class StoreController extends Controller
{
    public function store(StoreRequest $request, DeviationReportService $service): RedirectResponse
    {
        $data = $request->validated();
        $deviationReport = $service->create($data);
        return redirect()->route('show.deviation.report', $deviationReport->id);
    }
}


