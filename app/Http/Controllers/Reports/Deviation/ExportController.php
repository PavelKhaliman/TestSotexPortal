<?php

namespace App\Http\Controllers\Reports\Deviation;
use App\Exports\DeviationReportsExport;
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

        $filename = 'deviation_reports'.($from ? "_{$from}" : '').($to ? "_{$to}" : '').'.xlsx';

        return Excel::download(new DeviationReportsExport($from, $to), $filename);
    }
}