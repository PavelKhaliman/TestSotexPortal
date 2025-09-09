<?php

namespace App\Http\Controllers\Reports\Daily;

use App\Http\Controllers\Controller;
use App\Services\DailyReportService;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;


class IndexController extends Controller
{
    public function index(Request $request, DailyReportService $service): View
    {
        $dailyReport = $service->paginateForIndex($request);
        return view('reports.daily.index', compact('dailyReport'));
    }
}


