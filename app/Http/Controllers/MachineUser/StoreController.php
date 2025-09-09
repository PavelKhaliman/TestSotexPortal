<?php

namespace App\Http\Controllers\MachineUser;

use App\Http\Controllers\Controller;
use App\Models\MachineUser;
use App\Services\MachineUserService;
use App\Http\Requests\MachineUser\StoreRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function store(StoreRequest $request, MachineUserService $service): RedirectResponse
    {
        $validated = $request->validated();

        $machineUser = $service->create($validated);

        return redirect()->route('show.machineUser', $machineUser->id);
    }
}


