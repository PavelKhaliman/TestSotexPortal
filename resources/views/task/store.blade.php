@extends('layouts.app')

@section('content')
<section class="card card-narrow">
    <h1 class="heading mb-4">Создать задачу</h1>

    <form action="{{ route('store.task') }}" method="post" class="space-y-4">
        @csrf
        <div>
            <label class="label">Сотрудник</label>
            <select name="user_id" class="form-control" required>
                <option value="" disabled selected>Выберите сотрудника</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Заголовок</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div>
            <label class="label">Описание</label>
            <textarea name="description" rows="4" class="form-control" required></textarea>
        </div>
        <div>
            <label class="label">Срок (дата и время)</label>
            <input type="datetime-local" name="due_at" class="form-control">
        </div>
        <button class="btn-primary">Сохранить</button>
    </form>
</section>
@endsection




