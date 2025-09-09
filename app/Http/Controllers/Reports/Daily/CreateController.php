<?php

namespace App\Http\Controllers\Reports\Daily;

use App\Http\Controllers\Controller;
use App\Services\DailyReportService;
use Illuminate\Contracts\View\View;


class CreateController extends Controller
{
    public function create(DailyReportService $service): View
    {
        $machines = $service->getMachinesList();
        return view('reports.daily.create', compact('machines'));
    }
}


