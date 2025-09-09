<?php

namespace App\Services;

use App\Exports\YearlyReportsExport;
use App\Models\Reports\YearlyReport;
use Illuminate\Database\Eloquent\Model;

class YearlyReportService extends BaseReportService
{
    protected function getModelClass(): string
    {
        return YearlyReport::class;
    }

    protected function getExportClass(): string
    {
        return YearlyReportsExport::class;
    }

    protected function getDefaultExportFilename(): string
    {
        return 'yearly_reports.xlsx';
    }

    protected function getSortColumn(): string
    {
        return 'data_time';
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


