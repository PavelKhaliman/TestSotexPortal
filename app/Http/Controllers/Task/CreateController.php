<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;

class CreateController extends Controller
{
    public function create(): View
    {
        $users = User::query()->select('id','name')->orderBy('name')->get();
        return view('task.store', compact('users'));
    }
}


