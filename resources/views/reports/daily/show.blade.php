@extends('layouts.app')

@section('content')
<section class="card card-wide">
    <div class="header-row">
        <h1 class="heading">Отклонение</h1>
        <a href="{{ route('edit.daily.report', $dailyReport->id) }}" class="btn-primary">Редактировать</a>
    </div>
    <dl class="details">
        <dt class="text-blue-700">Участок</dt>
        <dd>{{ optional($dailyReport->machine)->name_location ?? '—' }}</dd>

        <dt class="text-blue-700">Оборудование</dt>
        <dd>{{ optional($dailyReport->machine)->name_machine ?? '—' }}</dd>

        <dt class="text-blue-700">Отклонение</dt>
        <dd>{{ $dailyReport->diviation }}</dd>

        <dt class="text-blue-700">Дата</dt>
        <dd>{{ optional($dailyReport->date)->format('d.m.Y') ?? '—' }}</dd>

        <dt class="text-blue-700">Описание устранения</dt>
        <dd>{{ $dailyReport->elimination}}</dd>

        <dt class="text-blue-700">Время ремонта</dt>
        <dd>{{ $dailyReport->repair_duration ?? '—' }}</dd>

        <dt class="text-blue-700">Простой в производстве</dt>
        <dd>{{ $dailyReport->downtime_duration ?? '—' }}</dd>
    </dl>
</section>
@endsection




