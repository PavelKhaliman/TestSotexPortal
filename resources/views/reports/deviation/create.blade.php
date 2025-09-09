@extends('layouts.app')

@section('content')
<section class="card card-narrow">
    <h1 class="heading mb-4">Добавить отклонение</h1>

    <form action="{{ route('store.deviation.report')}}" method="post" class="space-y-4">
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
            <label class="label">Дата/время отклонения</label>
            <input type="datetime-local" name="time_deviation" class="form-control" required>
        </div>
        <div>
            <label class="label">Отклонение</label>
            <input type="text" name="deviation" class="form-control" required>
        </div>
        <div>
            <label class="label">Запланированные мероприятия</label>
            <input type="text" name="scheduled_events" class="form-control" required>
        </div>

        <div>
            <label class="label">Причины</label>
            <input type="text" name="reasons"  class="form-control" required>
        </div>

        <div>
            <label class="label">Устранения</label>
            <input type="text" name="eliminations" class="form-control" placeholder="кратко" required>
        </div>

        <div>
            <label class="label">Корректирующие мероприятия</label>
            <input type="text" name="corrective_events" class="form-control" placeholder="кратко" required>
        </div>

        <div>
            <label class="label">Ответственные сотрудники</label>
            <select name="machine_user_ids[]" class="form-control" multiple size="6">
                @foreach($employees ?? [] as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="label">Срок исполнения</label>
            <input type="date" name="due_at" class="form-control">
        </div>

        <div>
            <label class="label">Примечание</label>
            <input type="text" name="note" class="form-control" placeholder="необязательно">
        </div>
        <button class="btn-primary">Сохранить</button>
    </form>
</section>
@endsection




