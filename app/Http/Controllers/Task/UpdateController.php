<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\UpdateRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Contracts\View\View;


class UpdateController extends Controller
{
    public function update(UpdateRequest $request, Task $task, TaskService $service): View
    {
        $data = $request->validated();
        $service->updateTask($task, $data);
        return view('task.show', compact('task'));
    }
}


