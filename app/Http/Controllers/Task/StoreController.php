<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreRequest;
use App\Services\TaskService;
use Illuminate\Contracts\View\View;


class StoreController extends Controller
{
    public function store(StoreRequest $request, TaskService $service): View
    {
        $data = $request->validated();
        $task = $service->createTask($data);
        return view('task.show', compact('task'));
    }
}


