@extends('layouts.app')

@section('content')
<section class="card card-wide">
    <div class="header-row">
        <h1 class="heading">Отклонение</h1>
        <a href="{{ route('edit.deviation.report', $deviationReport->id) }}" class="btn-primary">Редактировать</a>
    </div>
    <dl class="details">
        <dt class="text-blue-700">Участок</dt>
        <dd>{{ optional($deviationReport->machine)->name_location ?? '—' }}</dd>

        <dt class="text-blue-700">Оборудование</dt>
        <dd>{{ optional($deviationReport->machine)->name_machine ?? '—' }}</dd>

        <dt class="text-blue-700">Дата/время отклонения</dt>
        <dd>{{ optional($deviationReport->time_deviation)->format('d.m.Y H:i') ?? '—' }}</dd>

        <dt class="text-blue-700">Отклонение</dt>
        <dd>{{ $deviationReport->deviation }}</dd>

        <dt class="text-blue-700">Запланированые мероприятия</dt>
        <dd>{{ $deviationReport->scheduled_events }}</dd>

        <dt class="text-blue-700">Причины</dt>
        <dd>{{ $deviationReport->reasons }}</dd>

        <dt class="text-blue-700">Устранения</dt>
        <dd>{{ $deviationReport->eliminations ?? '—' }}</dd>

        <dt class="text-blue-700">Корректирующие мероприятия</dt>
        <dd>{{ $deviationReport->corrective_events ?? '—' }}</dd>

        <dt class="text-blue-700">Ответственные</dt>
        <dd>
            @php($names = $deviationReport->machineUsers->pluck('name')->implode(', '))
            {{ $names ?: '—' }}
        </dd>

        <dt class="text-blue-700">Срок исполнения</dt>
        <dd>{{ optional($deviationReport->due_at)->format('d.m.Y') ?? '—' }}</dd>

        <dt class="text-blue-700">Примечание</dt>
        <dd>{{ $deviationReport->note ?? '—' }}</dd>
    </dl>
</section>
@endsection




