@extends('layouts.app')

@section('content')
<section class="card card-narrow">
    <h1 class="heading mb-4">Редактирование отклонения</h1>

    <form action="{{ route('update.deviation.report', $deviationReport->id) }}" method="post" class="space-y-4">
        @csrf
        @method('patch')
        <div>
            <label class="label">Оборудование (участок — машина)</label>
            <select name="machine_id" class="form-control" required>
                @foreach($machines as $machine)
                    <option value="{{ $machine->id }}" @selected(old('machine_id', $deviationReport->machine_id) == $machine->id)>
                        {{ $machine->name_location }} — {{ $machine->name_machine }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Дата/время отклонения</label>
            <input type="datetime-local" name="time_deviation" value="{{ optional($deviationReport->time_deviation)->format('Y-m-d\TH:i') }}">
        </div>
        <div>
            <label class="label">Отклонение</label>
            <input type="text" name="deviation" value="{{ old('deviation', $deviationReport->deviation) }}" class="form-control" required>
        </div>
        <div>
            <label class="label">Запланированные мероприятия</label>
            <input type="text" name="scheduled_events" value="{{ old('scheduled_events', $deviationReport->scheduled_events) }}" class="form-control" required>
        </div>

        <div>
            <label class="label">Причины</label>
            <input type="text" name="reasons" value="{{ old('reasons', $deviationReport->reasons) }}" class="form-control" required>
        </div>

        <div>
            <label class="label">Устранения</label>
            <input type="text" name="eliminations" value="{{ old('eliminations', $deviationReport->eliminations) }}" class="form-control" required>
        </div>

        <div>
            <label class="label">Корректирующие мероприятия</label>
            <input type="text" name="corrective_events" value="{{ old('corrective_events', $deviationReport->corrective_events) }}" class="form-control" required>
        </div>
        <div>
            <label class="label">Ответственные сотрудники</label>
            <select name="machine_user_ids[]" class="form-control" multiple size="6">
                @php($selected = $deviationReport->machineUsers->pluck('id')->all())
                @foreach($employees ?? [] as $employee)
                    <option value="{{ $employee->id }}" @selected(in_array($employee->id, old('machine_user_ids', $selected)))>{{ $employee->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label class="label">Срок исполнения</label>
            <input type="date" name="due_at" value="{{ old('due_at', optional($deviationReport->due_at)->format('Y-m-d')) }}" class="form-control">
        </div>
        <div>
            <label class="label">Примечание</label>
            <input type="text" name="note" value="{{ old('note', $deviationReport->note) }}" class="form-control">
        </div>
        <button class="btn-primary">Обновить</button>
    </form>
</section>
@endsection




