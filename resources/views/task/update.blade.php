@extends('layouts.app')

@section('content')
<section class="card card-narrow">
    <h1 class="heading mb-4">Обновить задачу</h1>

    <form action="{{ route('update.task', $task->id) }}" method="post" class="space-y-4">
        @csrf
        @method('patch')
        <div>
            <label class="label">Сотрудник</label>
            <select name="user_id" class="form-control" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected(old('user_id', $task->user_id) == $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Заголовок</label>
            <input type="text" name="title" value="{{ old('title', $task->title) }}" class="form-control" required>
        </div>
        <div>
            <label class="label">Описание</label>
            <textarea name="description" rows="4" class="form-control" required>{{ old('description', $task->description) }}</textarea>
        </div>
        <div>
            <label class="label">Срок (дата и время)</label>
            <input type="datetime-local" name="due_at" value="{{ old('due_at', optional($task->due_at)->format('Y-m-d\TH:i')) }}" class="form-control">
        </div>
        <button class="btn-primary">Обновить</button>
    </form>
</section>
@endsection




