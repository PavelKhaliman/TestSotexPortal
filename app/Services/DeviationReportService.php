<?php

namespace App\Services;

use App\Exports\DeviationReportsExport;
use App\Models\Reports\DeviationReport;
use Illuminate\Database\Eloquent\Model;

class DeviationReportService extends BaseReportService
{
    protected function getModelClass(): string
    {
        return DeviationReport::class;
    }

    protected function getExportClass(): string
    {
        return DeviationReportsExport::class;
    }

    protected function getDefaultExportFilename(): string
    {
        return 'deviation_reports.xlsx';
    }

    protected function getSortColumn(): string
    {
        return 'time_deviation';
    }

    protected function getRelations(): array
    {
        return ['machine', 'machineUsers'];
    }

    protected function handleMachineUserRelations(Model $model, array $data): void
    {
        if (isset($data['machine_user_ids'])) {
            $model->machineUsers()->sync($data['machine_user_ids'] ?? []);
        }
    }
}


