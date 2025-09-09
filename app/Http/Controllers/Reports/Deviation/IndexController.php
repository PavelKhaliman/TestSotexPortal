<?php

namespace App\Http\Controllers\Reports\Deviation;

use App\Http\Controllers\Controller;
use App\Services\DeviationReportService;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;


class IndexController extends Controller
{
    public function index(Request $request, DeviationReportService $service): View
    {
        $deviationReports = $service->paginateForIndex($request);
        return view('reports.deviation.index', compact('deviationReports'));
    }
}


