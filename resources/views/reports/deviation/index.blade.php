@extends('layouts.app')

@section('content')
<section class="card">
    <div class="header-row">
        <h1 class="heading">Отчет по отклонениям</h1>
        <div class="toolbar">
           
            <a href="{{ route('create.deviation.report') }}" class="btn-primary">Добавить отклонение</a>
        </div>
    </div>

    @if($deviationReports->isEmpty())
        <p class="text-blue-900/80">Отклонений пока нет.</p>
    @else
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Участок</th>
                        <th>Оборудование</th>
                        <th>Дата/время</th>
                        <th>Отклонение</th>
                        <th>Ответственные</th>
                        <th>Срок исполнения</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($deviationReports as $report)
                        <tr class="row-hover" onclick="window.location='{{ route('show.deviation.report', $report->id) }}'">
                            <td>{{ optional($report->machine)->name_location ?? '—' }}</td>
                            <td>{{ optional($report->machine)->name_machine ?? '—' }}</td>
                            <td>{{ optional($report->time_deviation)->format('d.m.Y H:i') ?? '—' }}</td>
                            <td><a href="{{ route('show.deviation.report', $report->id) }}" class="link">{{ $report->deviation }}</a></td>
                            <td>{{ $report->machineUsers->pluck('name')->implode(', ') ?: '—' }}</td>
                            <td>{{ optional($report->due_at)->format('d.m.Y') ?? '—' }}</td>
                            <td>
                                <div class="actions">
                                    
                                    <form action="{{ route('delete.deviation.report', $report->id) }}" method="post" onclick="event.stopPropagation();" onsubmit="return confirm('Удалить задачу?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="link link-danger" onclick="event.stopPropagation();">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $deviationReports->links() }}
        </div>
    @endif
</section>
@endsection


