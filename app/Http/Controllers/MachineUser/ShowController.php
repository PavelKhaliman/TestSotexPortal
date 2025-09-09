<?php

namespace App\Http\Controllers\MachineUser;

use App\Http\Controllers\Controller;
use App\Models\MachineUser;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class ShowController extends Controller
{
    public function show(MachineUser $machineUser): View
    {
        

        $machineUser->load(['machines.accessCategories']);

        return view('requests.machineUser.show', compact('machineUser'));
    }
}


