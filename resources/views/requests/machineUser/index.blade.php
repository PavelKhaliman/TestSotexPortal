@extends('layouts.app')

@section('content')
<section class="card">
    <div class="header-row">
        <h1 class="heading">Список пользователей</h1>
        <div class="toolbar">
            <form method="get" class="form-row form-row--nowrap">
                <input type="text" name="employee" value="{{ request('employee') }}" placeholder="Поиск" class="form-control" style="max-width: 240px;">
                <button class="btn-primary">Искать</button>
            </form>
            <a href="{{ route('create.machineUser') }}" class="btn-primary">Добавить пользователя</a>
        </div>
    </div>

    @if($machineUser->total() === 0)
        <p class="text-blue-900/80">Пользователи отсутствуют.</p>
    @else
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>ФИО</th>
                        <th>Подразделение</th>
                        <th>Должность</th>                        
                    </tr>
                </thead>
                <tbody>
                    @foreach($machineUser as $user)
                        <tr class="row-hover" onclick="window.location='{{ route('show.machineUser', $user->id) }}'">
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name ?? '-' }}</td>
                            <td>{{ $user->department ?? '-'}}</td>
                            <td>{{ $user->position ?? '-'}}</td>
                            <td>
                                <div class="actions">
                                    
                                    <form action="{{ route('delete.machineUser', $user->id) }}" method="post" onclick="event.stopPropagation();" onsubmit="return confirm('Удалить задачу?');">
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
            {{ $machineUser->links() }}
        </div>
    @endif
</section>
@endsection


