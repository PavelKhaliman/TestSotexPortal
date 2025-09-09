@extends('layouts.app')

@section('content')
<section class="bg-white rounded-lg border border-blue-100 p-6">
    
    <a href="{{route('index.daily.report')}}" class="btn-primary">Ежедневный отчет</a>
    <a href="/reports/deviation" class="btn-primary">Отчет по отклонениям</a>
    <a href="/reports/yearly" class="btn-primary">Ежедневный отчет на ТО-2</a>
   
</section>
@endsection


