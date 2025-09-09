@extends('layouts.app')

@section('content')
<section class="card">
    <div class="header-row">
        <h1 class="heading">Годовые отчёты ТО-2</h1>
        <div class="toolbar">
          
            <a href="{{ route('create.yearly.report') }}" class="btn-primary">Добавить отчёт</a>
        </div>
    </div>

    @if($yearlyReports->isEmpty())
        <p class="text-blue-900/80">Отчётов пока нет.</p>
    @else
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Участок</th>
                        <th>Оборудование</th>
                        <th>Дата/время</th>
                        <th>Выполненные работы</th>
                        <th>Исполнители</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($yearlyReports as $report)
                        <tr class="row-hover" onclick="window.location='{{ route('show.yearly.report', $report->id) }}'">
                            <td>{{ optional($report->machine)->name_location ?? '—' }}</td>
                            <td>{{ optional($report->machine)->name_machine ?? '—' }}</td>
                            <td>{{ optional($report->data_time)->format('d.m.Y H:i') ?? '—' }}</td>
                            <td><a href="{{ route('show.yearly.report', $report->id) }}" class="link">{{ \Illuminate\Support\Str::limit($report->complited_works, 60) }}</a></td>
                            <td>{{ $report->machineUsers->pluck('name')->implode(', ') ?: '—' }}</td>
                            <td>
                                <div class="actions">
                                    
                                    <form action="{{ route('delete.yearly.report', $report->id) }}" method="post" onclick="event.stopPropagation();" onsubmit="return confirm('Удалить задачу?');">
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
            {{ $yearlyReports->links() }}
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


