<?php

namespace App\Services;

use App\Exports\DailyReportsExport;
use App\Models\Reports\DailyReport;
use App\Models\Machine;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DailyReportService
{
    public function paginateForIndex(Request $request): LengthAwarePaginator
    {
        return DailyReport::query()
            ->with('machine')
            ->latest('date')
            ->paginate(10)
            ->appends($request->query());
    }

    public function loadWithRelations(DailyReport $dailyReport): DailyReport
    {
        return $dailyReport->load('machine');
    }

    public function getMachinesList(): \Illuminate\Support\Collection
    {
        return Machine::query()
            ->select('id','name_location','name_machine')
            ->orderBy('name_location')
            ->get();
    }

    public function create(array $data): DailyReport
    {
        return DailyReport::create($data);
    }

    public function update(DailyReport $dailyReport, array $data): DailyReport
    {
        $dailyReport->update($data);
        return $dailyReport;
    }

    public function delete(DailyReport $dailyReport): void
    {
        $dailyReport->delete();
    }

    public function export(?string $from, ?string $to, string $filename = 'daily_reports.xlsx'): BinaryFileResponse
    {
        return Excel::download(new DailyReportsExport($from, $to), $filename);
    }
}


