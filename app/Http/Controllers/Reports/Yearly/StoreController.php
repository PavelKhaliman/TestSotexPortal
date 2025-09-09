<?php

namespace App\Http\Controllers\Reports\Yearly;

use App\Http\Controllers\Controller;
use App\Http\Requests\YearlyReport\StoreRequest;
use App\Services\YearlyReportService;
use Illuminate\Http\RedirectResponse;


class StoreController extends Controller
{
    public function store(StoreRequest $request, YearlyReportService $service): RedirectResponse
    {
        $data = $request->validated();
        $yearlyReport = $service->create($data);
        return redirect()->route('show.yearly.report', $yearlyReport->id);
    }
}


