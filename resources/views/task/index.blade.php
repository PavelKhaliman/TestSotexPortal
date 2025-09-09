@extends('layouts.app')

@section('content')
<section class="card">
    <div class="header-row">
        <h1 class="heading">Задачи</h1>
        <div style="display:flex; gap:.5rem; align-items:center; margin-left:auto;">
            <form method="get" style="display:flex; gap:.5rem; align-items:center;">
                <input type="text" name="employee" value="{{ request('employee') }}" placeholder="Поиск по сотруднику" class="form-control" style="max-width: 240px;">
                <button class="btn-primary">Искать</button>
            </form>
            <a href="{{ route('create.task') }}" class="btn-primary">Создать задачу</a>
        </div>
    </div>

    @if($tasks->isEmpty())
        <p class="text-blue-900/80">Задач пока нет.</p>
    @else
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Задача</th>
                        <th>Описание</th>
                        <th>
                            <a class="link" href="{{ request()->fullUrlWithQuery(['sort' => 'employee', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}">Сотрудник</a>
                        </th>
                        <th>Поставлена</th>
                        <th>Срок</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                        <tr class="row-hover" onclick="window.location='{{ route('show.task', $task->id) }}'">
                            <td>
                                <a href="{{ route('show.task', $task->id) }}" class="link">{{ $task->title }}</a>
                            </td>
                            <td>{{ Str::limit($task->description, 120) }}</td>
                            <td>{{ optional($task->user)->name ?? '—' }}</td>
                            <td>{{ optional($task->created_at)->format('d.m.Y H:i') ?? '—' }}</td>
                            <td>{{ optional($task->due_at)->format('d.m.Y H:i') ?? '—' }}</td>
                            <td>
                                <div class="actions">
                                    
                                    <form action="{{ route('delete.task', $task->id) }}" method="post" onclick="event.stopPropagation();" onsubmit="return confirm('Удалить задачу?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="link link-danger" onclick="event.stopPropagation();">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $tasks->links() }}
        </div>
    @endif
</section>
@endsection




