@extends('layouts.app')

@section('content')
<section class="card card-narrow">
    <h1 class="heading mb-4">Редактировать пользователя</h1>

    <form action="{{ route('update.machineUser', $machineUser->id)}}" method="post" class="space-y-4">
        @csrf
        @method('patch')
       
        <div>
            <label class="label">ФИО</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $machineUser->name) }}">
        </div>
        <div>
            <label class="label">Подразделение</label>
            <input type="text" name="department" class="form-control" required value="{{ old('department', $machineUser->department) }}">
        </div>
        <div>
            <label class="label">Должность</label>
            <input type="text" name="position" class="form-control" required value="{{ old('position', $machineUser->position) }}">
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
                                    @php($checkedMachine = $machineUser->machines->contains('id', $machine->id))
                                    <input type="checkbox" name="machine_ids[]" value="{{ $machine->id }}" {{ $checkedMachine ? 'checked' : '' }}>
                                    <span>{{ $machine->name_machine }}</span>
                                </label>
                                <div class="space-x-3">
                                    @foreach($machine->accessCategories as $cat)
                                        @php($checkedCat = $checkedMachine && $machineUser->machines->where('id', $machine->id)->pluck('pivot.access_category_id')->contains($cat->id))
                                        <label class="inline-flex items-center gap-1">
                                            <input type="checkbox" name="category_ids[{{ $machine->id }}][]" value="{{ $cat->id }}" {{ $checkedCat ? 'checked' : '' }}>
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