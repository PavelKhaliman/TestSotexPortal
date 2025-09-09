<?php

namespace App\Http\Controllers\Reports\Yearly;
use App\Exports\YearlyReportsExport;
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

        $filename = 'yearly_reports'.($from ? "_{$from}" : '').($to ? "_{$to}" : '').'.xlsx';

        return Excel::download(new YearlyReportsExport($from, $to), $filename);
    }
}