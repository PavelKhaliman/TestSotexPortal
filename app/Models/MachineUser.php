<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MachineUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'machine_id',
        'name',
        'position',
        'department'      
    ];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function machines(): BelongsToMany
    {
        return $this->belongsToMany(Machine::class)
            ->withPivot('access_category_id')
            ->withTimestamps();
    }
}
