<?php

namespace App\Services\Traits;

use App\Models\Machine;
use App\Models\MachineUser;

trait HasMachineRelations
{
    public function getMachinesList(): \Illuminate\Support\Collection
    {
        return Machine::query()
            ->select('id', 'name_location', 'name_machine')
            ->orderBy('name_location')
            ->get();
    }

    public function getEmployeesList(): \Illuminate\Support\Collection
    {
        return MachineUser::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }
}
