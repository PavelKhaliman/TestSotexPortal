<?php

namespace App\Http\Controllers\Reports\Yearly;

use App\Http\Controllers\Controller;
use App\Services\YearlyReportService;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;


class IndexController extends Controller
{
    public function index(Request $request, YearlyReportService $service): View
    {
        $yearlyReports = $service->paginateForIndex($request);
        return view('reports.yearly.index', compact('yearlyReports'));
    }
}


