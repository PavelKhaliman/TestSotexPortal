@extends('layouts.app')

@section('content')
<section class="card card-narrow">
    <h1 class="heading mb-4">Добавить пользователя</h1>

    <form action="{{ route('store.machineUser')}}" method="post" class="space-y-4">
        @csrf
       
        <div>
            <label class="label">ФИО</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div>
            <label class="label">Подразделение</label>
            <input type="text" name="department" class="form-control" required>
        </div>
        <div>
            <label class="label">Должность</label>
            <input type="text" name="position" class="form-control" required>
        </div>
        <div>
            <label class="label">Оборудование (можно выбрать несколько)</label>
            @php($byLocation = $machines->groupBy('name_location'))
            @foreach($byLocation as $location => $list)
                <div class="mb-2">
                    <div class="text-blue-700 font-semibold" style="margin-bottom:.25rem;">{{ $location }}</div>
                    <div class="space-y-1">
                        @foreach($list as $machine)
                            <div class="flex items-center gap-3">
                                <label class="flex items-center gap-2" style="min-width: 18rem;">
                                    <input type="checkbox" name="machine_ids[]" value="{{ $machine->id }}">
                                    <span>{{ $machine->name_machine }}</span>
                                </label>
                                <div class="space-x-3">
                                    @foreach($machine->accessCategories as $cat)
                                        <label class="inline-flex items-center gap-1">
                                            <input type="checkbox" name="category_ids[{{ $machine->id }}][]" value="{{ $cat->id }}">
                                            <span>{{ $cat->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        <button class="btn-primary">Сохранить</button>
    </form>
</section>
@endsection