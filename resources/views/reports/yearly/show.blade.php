@extends('layouts.app')

@section('content')
<section class="card card-wide">
    <div class="header-row">
        <h1 class="heading">Отчёт ТО-2</h1>
        <a href="{{ route('edit.yearly.report', $yearlyReport->id) }}" class="btn-primary">Редактировать</a>
    </div>
    <dl class="details">
        <dt class="text-blue-700">Участок</dt>
        <dd>{{ optional($yearlyReport->machine)->name_location ?? '—' }}</dd>

        <dt class="text-blue-700">Оборудование</dt>
        <dd>{{ optional($yearlyReport->machine)->name_machine ?? '—' }}</dd>

        <dt class="text-blue-700">Дата/время</dt>
        <dd>{{ optional($yearlyReport->data_time)->format('d.m.Y H:i') ?? '—' }}</dd>

        <dt class="text-blue-700">Выполненные работы</dt>
        <dd>{{ $yearlyReport->complited_works }}</dd>

        <dt class="text-blue-700">Исполнители</dt>
        <dd>{{ $yearlyReport->machineUsers->pluck('name')->implode(', ') ?: '—' }}</dd>
    </dl>
</section>
@endsection




