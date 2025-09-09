<?php

namespace App\Models\Reports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Machine;
use App\Models\MachineUser;


class YearlyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'machine_id',
        'data_time',
        'complited_works',
    ];

    protected $casts = [
        'data_time' => 'datetime',
    ];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function machineUsers(): BelongsToMany
    {
        return $this->belongsToMany(MachineUser::class, 'yearly_report_machine_user')->withTimestamps();
    }
}
