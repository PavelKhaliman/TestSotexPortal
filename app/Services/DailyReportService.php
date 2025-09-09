<?php

namespace App\Services;

use App\Exports\DailyReportsExport;
use App\Models\Reports\DailyReport;

class DailyReportService extends BaseReportService
{
    protected function getModelClass(): string
    {
        return DailyReport::class;
    }

    protected function getExportClass(): string
    {
        return DailyReportsExport::class;
    }

    protected function getDefaultExportFilename(): string
    {
        return 'daily_reports.xlsx';
    }

    protected function getSortColumn(): string
    {
        return 'date';
    }

    protected function getRelations(): array
    {
        return ['machine'];
    }
}


