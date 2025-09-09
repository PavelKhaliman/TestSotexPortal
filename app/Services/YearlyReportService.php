<?php

namespace App\Services;

use App\Exports\YearlyReportsExport;
use App\Models\Reports\YearlyReport;
use App\Models\Machine;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class YearlyReportService
{
    public function paginateForIndex(Request $request): LengthAwarePaginator
    {
        return YearlyReport::query()
            ->with(['machine','machineUsers'])
            ->latest('data_time')
            ->paginate(10)
            ->appends($request->query());
    }

    public function loadWithRelations(YearlyReport $yearlyReport): YearlyReport
    {
        return $yearlyReport->load(['machine','machineUsers']);
    }

    public function getMachinesList(): \Illuminate\Support\Collection
    {
        return Machine::query()
            ->select('id','name_location','name_machine')
            ->orderBy('name_location')
            ->get();
    }

    public function create(array $data): YearlyReport
    {
        $report = YearlyReport::create($data);
        if (!empty($data['machine_user_ids']) && is_array($data['machine_user_ids'])) {
            $report->machineUsers()->sync($data['machine_user_ids']);
        }
        return $report;
    }

    public function update(YearlyReport $yearlyReport, array $data): YearlyReport
    {
        $yearlyReport->update($data);
        if (isset($data['machine_user_ids'])) {
            $yearlyReport->machineUsers()->sync($data['machine_user_ids'] ?? []);
        }
        return $yearlyReport;
    }

    public function delete(YearlyReport $yearlyReport): void
    {
        $yearlyReport->delete();
    }

    public function export(?string $from, ?string $to, string $filename = 'yearly_reports.xlsx'): BinaryFileResponse
    {
        return Excel::download(new YearlyReportsExport($from, $to), $filename);
    }
}


