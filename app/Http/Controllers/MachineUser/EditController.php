<?php

namespace App\Http\Controllers\MachineUser;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\MachineUser;
use Illuminate\Contracts\View\View;

class EditController extends Controller
{
    public function edit(MachineUser $machineUser): View
    {
        $machines = Machine::with('accessCategories')
            ->orderBy('name_location')
            ->orderBy('name_machine')
            ->get();
        $machineUser->load('machines');
        return view('requests.machineUser.edit', compact('machines', 'machineUser'));
    }
}


