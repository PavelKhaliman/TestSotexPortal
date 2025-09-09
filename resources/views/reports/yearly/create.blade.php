@extends('layouts.app')

@section('content')
<section class="card card-narrow">
    <h1 class="heading mb-4">Добавить отчёт ТО-2</h1>

    <form action="{{ route('store.yearly.report')}}" method="post" class="space-y-4">
        @csrf
       
        <div>
            <label class="label">Оборудование (участок — машина)</label>
            <select name="machine_id" class="form-control" required>
                @foreach($machines as $machine)
                    <option value="{{ $machine->id }}">{{ $machine->name_location }} — {{ $machine->name_machine }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Дата/время</label>
            <input type="datetime-local" name="data_time" class="form-control" required>
        </div>

        <div>
            <label class="label">Выполненные работы</label>
            <textarea name="complited_works" class="form-control" rows="4" required></textarea>
        </div>

        <div>
            <label class="label">Исполнители</label>
            <select name="machine_user_ids[]" class="form-control" multiple size="6">
                @foreach(($employees ?? []) as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn-primary">Сохранить</button>
    </form>
</section>
@endsection




