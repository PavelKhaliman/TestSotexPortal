<?php

namespace App\Http\Controllers\Reports\Yearly;

use App\Http\Controllers\Controller;
use App\Http\Requests\YearlyReport\UpdateRequest;
use App\Models\Reports\YearlyReport;
use App\Services\YearlyReportService;
use Illuminate\Http\RedirectResponse;


class UpdateController extends Controller
{
    public function update(UpdateRequest $request, YearlyReport $yearlyReport, YearlyReportService $service): RedirectResponse
    {
        $data = $request->validated();
        $service->update($yearlyReport, $data);
        return redirect()->route('show.yearly.report', $yearlyReport->id);
    }
}


