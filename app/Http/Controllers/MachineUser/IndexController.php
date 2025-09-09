<?php

namespace App\Http\Controllers\MachineUser;

use App\Http\Controllers\Controller;
use App\Models\MachineUser;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class IndexController extends Controller
{
    public function index(Request $request): View
    {
        $query = MachineUser::query();

        if ($request->filled('employee')) {
            $employee = (string) $request->input('employee');
            $query->where('name', 'like', '%'.$employee.'%');
        }

        $machineUser = $query->orderByDesc('id')->paginate(15)->withQueryString();

        return view('requests.MachineUser.index', compact('machineUser'));
    }
}


