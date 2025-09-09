@extends('layouts.app')

@section('content')
<section class="card">
    <div class="header-row">
        <h1 class="heading">Ежедневные отчёты</h1>
        <div class="toolbar">
           
            <button type="button" id="openExportModal" class="btn-primary">Экспорт</button>
            <a href="{{route('create.daily.report')}}" class="btn-primary">Добавить отклонение</a>
        </div>
    </div>

    @if($dailyReport->isEmpty())
        <p class="text-blue-900/80">Задач пока нет.</p>
    @else
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Дата</th>
                        <th>Сотрудник</th>
                        <th>Оборудование</th>
                        <th>Привлеченные сотрудники</th>
                        <th>выполненные работы</th>                        
                    </tr>
                </thead>
                <tbody>
                    @foreach($dailyReport as $report)
                        <tr class="row-hover" onclick="window.location='{{ route('show.daily.report', $report->id) }}'">
                            <td>{{ $report->number }}</td>
                            <td>{{ optional($report->machine)->name_location ?? '—' }}</td>
                            <td>{{ optional($report->machine)->name_machine ?? '—' }}</td>
                            <td>
                                <a href="{{ route('show.daily.report', $report->id) }}" class="link">{{ $report->diviation }}</a>
                            </td>
                            <td>{{ optional($report->date)->format('d.m.Y') ?? '—' }}</td>
                            <td>{{ $report->elimination }}</td>
                            <td>{{ $report->repair_duration ?? '—' }}</td>
                            <td>{{ $report->downtime_duration ?? '—' }}</td>
                            <td>
                                <div class="actions">
                                    
                                    <form action="{{ route('delete.daily.report', $report->id) }}" method="post" onclick="event.stopPropagation();" onsubmit="return confirm('Удалить задачу?');">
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
            {{ $dailyReport->links() }}
        </div>
    @endif
</section>

<div id="exportModal" class="modal">
    <div class="modal__backdrop"></div>
    <div class="modal__panel">
        <div class="header-row" style="margin-bottom:1rem;">
            <h2 class="heading heading-sm" style="margin:0;">Excel</h2>
            <button type="button" id="closeExportModal" class="btn-primary">Закрыть</button>
        </div>
        <form method="get" action="{{ route('export.daily.report') }}" class="form-row">
            <div style="flex:1 0 10rem; min-width: 10rem;">
                <label class="label">С</label>
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div style="flex:1 0 10rem; min-width: 10rem;">
                <label class="label">До</label>
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <div class="row-break">
                <button class="btn-primary">Экспорт</button>
            </div>
        </form>
    </div>
</div>
@endsection


