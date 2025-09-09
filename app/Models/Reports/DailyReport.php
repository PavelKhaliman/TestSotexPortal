<?php

namespace App\Models\Reports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Machine;

class DailyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'diviation',
        'elimination',
        'repair_time',
        'date',
        'downtime',
        'machine_id',
        'repair_duration',
        'downtime_duration',
    ];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    protected $casts = [
        'repair_time' => 'datetime',
        'date' => 'datetime',
        'downtime' => 'datetime',
    ];
}
