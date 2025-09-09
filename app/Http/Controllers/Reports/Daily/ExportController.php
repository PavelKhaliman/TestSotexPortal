<?php

namespace App\Http\Controllers\Reports\Daily;
use App\Exports\DailyReportsExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function export(Request $request)
    {
        $data = $request->validate([
            'from' => ['nullable','date'],
            'to'   => ['nullable','date'],
        ]);

        $from = $data['from'] ?? null;
        $to   = $data['to'] ?? null;

        $filename = 'daily_reports'.($from ? "_{$from}" : '').($to ? "_{$to}" : '').'.xlsx';

        return Excel::download(new DailyReportsExport($from, $to), $filename);
    }
}