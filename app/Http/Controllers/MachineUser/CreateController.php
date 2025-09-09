<?php

namespace App\Http\Controllers\MachineUser;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use Illuminate\Contracts\View\View;

class CreateController extends Controller
{
    public function create(): View
    {
        $machines = Machine::with('accessCategories')
            ->orderBy('name_location')
            ->orderBy('name_machine')
            ->get();
        return view('requests.machineUser.create', compact('machines'));
    }
}


