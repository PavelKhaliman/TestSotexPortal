<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\View\View;

class EditController extends Controller
{
    public function edit(Task $task): View
    {
        $users = User::query()->select('id','name')->orderBy('name')->get();
        return view('task.update', compact('task','users'));
    }
}


