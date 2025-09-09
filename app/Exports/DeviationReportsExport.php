<?php

namespace App\Exports;

use App\Models\Reports\DeviationReport;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DeviationReportsExport implements FromQuery, WithMapping, WithHeadings
{
    public function __construct(private ?string $from = null, private ?string $to = null) {}

    public function query()
    {
        return DeviationReport::query()
            ->with('machine')
            ->when($this->from, fn($q) => $q->whereDate('date', '>=', $this->from))
            ->when($this->to, fn($q) => $q->whereDate('date', '<=', $this->to))
            ->orderBy('date');
    }

    public function headings(): array
    {
        return ['№', 'Участок', 'Оборудование', 'Отклонение', 'Дата', 'Устранение', 'Время ремонта', 'Простой'];
    }

    public function map($r): array
    {
        return [
            $r->number,
            optional($r->machine)->name_location,
            optional($r->machine)->name_machine,
            $r->diviation,
            optional($r->date)?->format('Y-m-d'),
            $r->elimination,
            $r->repair_duration,
            $r->downtime_duration,
        ];
    }
}
