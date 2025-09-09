@extends('layouts.app')

@section('content')
<section class="card card-narrow">
    <h1 class="heading mb-4">Добавить отклонение</h1>

    <form action="{{ route('store.daily.report')}}" method="post" class="space-y-4">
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
            <label class="label">Отклонение</label>
            <input type="text" name="diviation" class="form-control" required>
        </div>
        <div>
            <label class="label">Номер</label>
            <input type="number" name="number" class="form-control">
        </div>
        <div>
            <label class="label">Дата</label>
            <input type="date" name="date" class="form-control">
        </div>

        <div>
            <label class="label">Описание устранения</label>
            <input type="text" name="elimination"  class="form-control" required>
        </div>

        <div>
            <label class="label">Время ремонта (как вводится, любая строка)</label>
            <input type="text" name="repair_duration" class="form-control" placeholder="например: 30 ч 15 м">
        </div>

        <div>
            <label class="label">Простой в производстве (как вводится, любая строка)</label>
            <input type="text" name="downtime_duration" class="form-control" placeholder="например: 12 ч">
        </div>
        <button class="btn-primary">Сохранить</button>
    </form>
</section>
@endsection




