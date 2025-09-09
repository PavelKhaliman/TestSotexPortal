@extends('layouts.app')

@section('content')
<section class="card card-narrow">
    <h1 class="heading mb-4">Редактирование отчёта ТО-2</h1>

    <form action="{{ route('update.yearly.report', $yearlyReport->id) }}" method="post" class="space-y-4">
        @csrf
        @method('patch')
        <div>
            <label class="label">Оборудование (участок — машина)</label>
            <select name="machine_id" class="form-control" required>
                @foreach($machines as $machine)
                    <option value="{{ $machine->id }}" @selected(old('machine_id', $yearlyReport->machine_id) == $machine->id)>
                        {{ $machine->name_location }} — {{ $machine->name_machine }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Дата/время</label>
            <input type="datetime-local" name="data_time" value="{{ old('data_time', optional($yearlyReport->data_time)->format('Y-m-d\TH:i')) }}" class="form-control" required>
        </div>

        <div>
            <label class="label">Выполненные работы</label>
            <textarea name="complited_works" class="form-control" rows="4" required>{{ old('complited_works', $yearlyReport->complited_works) }}</textarea>
        </div>

        <div>
            <label class="label">Исполнители</label>
            <select name="machine_user_ids[]" class="form-control" multiple size="6">
                @php($selected = $yearlyReport->machineUsers->pluck('id')->all())
                @foreach(($employees ?? []) as $employee)
                    <option value="{{ $employee->id }}" @selected(in_array($employee->id, old('machine_user_ids', $selected)))>{{ $employee->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn-primary">Обновить</button>
    </form>
</section>
@endsection




