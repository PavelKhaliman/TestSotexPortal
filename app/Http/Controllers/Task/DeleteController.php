<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Contracts\View\View;


class DeleteController extends Controller
{
    public function delete(Task $task, TaskService $service)
    {
        $service->deleteTask($task);
        return redirect()->route('index.task');
    }
}


