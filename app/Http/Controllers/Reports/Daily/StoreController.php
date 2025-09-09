<?php

namespace App\Http\Controllers\Reports\Daily;

use App\Http\Controllers\Controller;
use App\Http\Requests\DailyReport\StoreRequest;
use App\Services\DailyReportService;
use Illuminate\Http\RedirectResponse;


class StoreController extends Controller
{
    public function store(StoreRequest $request, DailyReportService $service): RedirectResponse
    {
        $data = $request->validated();
        $dailyReport = $service->create($data);
        return redirect()->route('show.daily.report', $dailyReport->id);
    }
}


