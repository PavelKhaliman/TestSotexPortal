<?php

namespace App\Http\Controllers\MachineUser;

use App\Http\Controllers\Controller;
use App\Models\MachineUser;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function delete(MachineUser $machineUser): RedirectResponse
    {
        $machineUser->machines()->detach();
        $machineUser->delete();
        return redirect()->route('index.machineUser');
    }
}


