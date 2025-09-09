<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;


class IndexController extends Controller
{
    public function index(Request $request, TaskService $service): View
    {
        $tasks = $service->paginateForIndex($request);
        return view('task.index', compact('tasks'));
    }
}


