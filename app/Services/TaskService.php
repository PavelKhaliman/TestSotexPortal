<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class TaskService
{
    /**
     * Paginate tasks for index with optional sorting by employee (user name).
     */
    public function paginateForIndex(Request $request): LengthAwarePaginator
    {
        $sort = $request->get('sort');
        $direction = in_array($request->get('direction'), ['asc', 'desc']) ? $request->get('direction') : 'asc';
        $employee = trim((string) $request->get('employee'));

        $query = Task::query()->with('user')->select('tasks.*');

        $needJoinUsers = ($sort === 'employee') || ($employee !== '');
        if ($needJoinUsers) {
            $query->leftJoin('users', 'users.id', '=', 'tasks.user_id');
        }

        if ($employee !== '') {
            $query->where('users.name', 'like', "%{$employee}%");
        }

        if ($sort === 'employee') {
            $query->orderBy('users.name', $direction)
                  ->orderBy('tasks.created_at', 'desc');
        } else {
            $query->orderBy('tasks.created_at', 'desc');
        }

        return $query->paginate(10)->appends($request->query());
    }

    public function createTask(array $data): Task
    {
        return Task::create($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function deleteTask(Task $task): void
    {
        $task->delete();
    }
}


