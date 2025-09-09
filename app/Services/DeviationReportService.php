<?php

namespace App\Services;

use App\Exports\DeviationReportsExport;
use App\Models\Reports\DeviationReport;
use App\Models\Machine;
use App\Models\MachineUser;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DeviationReportService
{
    public function paginateForIndex(Request $request): LengthAwarePaginator
    {
        return DeviationReport::query()
            ->with(['machine','machineUsers'])
            ->latest('date')
            ->paginate(10)
            ->appends($request->query());
    }

    public function loadWithRelations(DeviationReport $deviationReport): DeviationReport
    {
        return $deviationReport->load(['machine','machineUsers']);
    }

    public function getMachinesList(): \Illuminate\Support\Collection
    {
        return Machine::query()
            ->select('id','name_location','name_machine')
            ->orderBy('name_location')
            ->get();
    }

    public function getEmployeesList(): \Illuminate\Support\Collection
    {
        return MachineUser::query()
            ->select('id','name')
            ->orderBy('name')
            ->get();
    }

    public function create(array $data): DeviationReport
    {
        $report = DeviationReport::create($data);
        if (!empty($data['machine_user_ids']) && is_array($data['machine_user_ids'])) {
            $report->machineUsers()->sync($data['machine_user_ids']);
        }
        return $report;
    }

    public function update(DeviationReport $deviationReport, array $data): DeviationReport
    {
        $deviationReport->update($data);
        if (isset($data['machine_user_ids'])) {
            $deviationReport->machineUsers()->sync($data['machine_user_ids'] ?? []);
        }
        return $deviationReport;
    }

    public function delete(DeviationReport $deviationReport): void
    {
        $deviationReport->delete();
    }

    public function export(?string $from, ?string $to, string $filename = 'deviation_reports.xlsx'): BinaryFileResponse
    {
        return Excel::download(new DeviationReportsExport($from, $to), $filename);
    }
}


