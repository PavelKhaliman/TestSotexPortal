<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Machine extends Model
{
    use HasFactory;

    protected $fillable = [                
        'line',
        'name_location',
        'name_machine',
        'factory_number',
        'producer',
        'year_of_manufacture',
        'commissioning',
        'technical_data',
        'count',
        'nuber_location',
        'inventory_number',
        'note',
        'access_category'      
    ];

    public function machineUsers(): BelongsToMany
    {
        return $this->belongsToMany(MachineUser::class)->withTimestamps();
    }

    public function accessCategories(): BelongsToMany
    {
        return $this->belongsToMany(AccessCategory::class)->withTimestamps();
    }
}

