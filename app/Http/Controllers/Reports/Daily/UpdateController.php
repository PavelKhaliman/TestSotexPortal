<?php

namespace App\Http\Controllers\Reports\Daily;

use App\Http\Controllers\Controller;
use App\Http\Requests\DailyReport\UpdateRequest;
use App\Models\Reports\DailyReport;
use App\Services\DailyReportService;
use Illuminate\Http\RedirectResponse;


class UpdateController extends Controller
{
    public function update(UpdateRequest $request, DailyReport $dailyReport, DailyReportService $service): RedirectResponse
    {
        $data = $request->validated();
        $service->update($dailyReport, $data);
        return redirect()->route('show.daily.report', $dailyReport->id);
    }
}


