<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Contracts\View\View;


class ShowController extends Controller
{
    public function show(Task $task): View
    {
        return view('task.show', compact('task'));
    }
}


