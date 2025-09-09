<?php

namespace App\Models\Reports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Machine;
use App\Models\MachineUser;

class DeviationReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'machine_id',
        'time_deviation',
        'deviation',
        'scheduled_events',
        'reasons',
        'eliminations',
        'corrective_events',
        'responsible_user',
        'due_at',
        'note',
    ];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function machineUsers(): BelongsToMany
    {
        return $this->belongsToMany(MachineUser::class, 'deviation_report_machine_user')->withTimestamps();
    }

    protected $casts = [
        'due_at' => 'date',
        'time_deviation' => 'datetime',
    ];
}
