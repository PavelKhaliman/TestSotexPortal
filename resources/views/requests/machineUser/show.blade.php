@extends('layouts.app')

@section('content')
<section class="card card-wide">
    <div class="header-row">
        <h1 class="heading">Пользователь</h1>
        <a href="{{ route('edit.machineUser', $machineUser->id) }}" class="btn-primary">Редактировать</a>
    </div>
    <dl class="details">
        <dt class="text-blue-700">Пользователь</dt>
        <dd>{{ $machineUser->name ?? '—' }}</dd>

        <dt class="text-blue-700">Должность</dt>
        <dd>{{ $machineUser->position ?? '—' }}</dd>

        <dt class="text-blue-700">Оборудование и доступ</dt>
        <dd>
            @if($machineUser->machines->isEmpty())
                —
            @else
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Участок</th>
                                <th>Оборудование</th>
                                <th>Категории доступа</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php($grouped = $machineUser->machines->groupBy('id'))
                            @foreach($grouped as $machineId => $instances)
                                @php($m = $instances->first())
                                @php($selectedIds = $instances->pluck('pivot.access_category_id')->filter()->unique())
                                @php($catNames = $m->accessCategories->whereIn('id', $selectedIds)->pluck('name')->implode(', '))
                                <tr>
                                    <td>{{ $m->name_location }}</td>
                                    <td>{{ $m->name_machine }}</td>
                                    <td>{{ $catNames ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </dd>

      
    </dl>
</section>
@endsection




