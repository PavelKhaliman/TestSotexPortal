@extends('layouts.app')

@section('content')
<section class="card card-wide">
    <div class="header-row">
        <h1 class="heading">Задача</h1>
        <a href="{{ route('edit.task', $task->id) }}" class="btn-primary">Редактировать</a>
    </div>
    <dl class="details">
        <dt class="text-blue-700">Заголовок</dt>
        <dd>{{ $task->title }}</dd>

        <dt class="text-blue-700">Описание</dt>
        <dd>{{ $task->description }}</dd>

        <dt class="text-blue-700">Пользователь</dt>
        <dd>{{ optional($task->user)->name ?? '—' }}</dd>

        <dt class="text-blue-700">Поставлена</dt>
        <dd>{{ optional($task->created_at)->format('d.m.Y H:i') ?? '—' }}</dd>

        <dt class="text-blue-700">Срок</dt>
        <dd>{{ optional($task->due_at)->format('d.m.Y H:i') ?? '—' }}</dd>
    </dl>
</section>
@endsection




