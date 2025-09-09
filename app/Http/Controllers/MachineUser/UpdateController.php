<?php

namespace App\Http\Controllers\MachineUser;

use App\Http\Controllers\Controller;
use App\Http\Requests\MachineUser\UpdateRequest;
use App\Models\MachineUser;
use App\Services\MachineUserService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function update(UpdateRequest $request, MachineUser $machineUser, MachineUserService $service): RedirectResponse
    {
        $validated = $request->validated();
        $service->update($machineUser, $validated);
        return redirect()->route('show.machineUser', $machineUser->id);
    }
}


