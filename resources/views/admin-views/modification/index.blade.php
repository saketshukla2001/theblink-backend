@extends('layouts.admin.app')

@section('title', translate('Modification'))

@section('content')
<div class="content container-fluid">

    <h2 class="h1 mb-3">{{ translate('Modification_Setup') }}</h2>


    {{-- SEARCH --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.modification.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="{{ translate('Search_Modification') }}">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">
                        {{ translate('search') }}
                    </button>
                </div>

                @if(request('search'))
                    <div class="col-md-2">
                        <a href="{{ route('admin.modification.index') }}"
                           class="btn btn-secondary w-100">
                            {{ translate('reset') }}
                        </a>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>


    {{-- ADD / EDIT FORM --}}

    <div class="card mb-3">
    <div class="card-body">
        <form
            action="{{ isset($editModification)
                ? route('admin.modification.update', $editModification->id)
                : route('admin.modification.store') }}"
            method="POST">
            @csrf

            <div class="row">
                {{-- CAR MODEL --}}
                <div class="col-md-4">
                    <label class="form-label">
                        {{ translate('Car_Model') }}
                        <span class="text-danger">*</span>
                    </label>

                    <select
                        name="car_model_id"
                        id="car_model_id"
                        class="form-control mb-3"
                        required>
                        <option value="">Select Car Model</option>
                        @foreach(\App\Models\CarModel::all() as $model)
                            <option value="{{ $model->id }}"
                                {{ old('car_model_id', $editModification->car_model_id ?? '') == $model->id ? 'selected' : '' }}>
                                {{ $model->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- MODEL YEAR --}}
                <div class="col-md-4">
                    <label class="form-label">
                        {{ translate('Model_Year') }}
                        <span class="text-danger">*</span>
                    </label>

                    <select
                        name="car_model_year_id"
                        id="car_model_year_id"
                        class="form-control mb-3"
                        required>
                        <option value="">Select Model Year</option>
                    </select>
                </div>

                {{-- MODIFICATION NAME --}}
                <div class="col-md-4">
                    <label class="form-label">
                        {{ translate('Modification_Name') }}
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control mb-3"
                           value="{{ old('name', $editModification->name ?? '') }}"
                           placeholder="{{ translate('Enter_Modification_Name') }}"
                           required>
                </div>
            </div>

            <div class="text-end">
                @if(isset($editModification))
                    <a href="{{ route('admin.modification.index') }}"
                       class="btn btn-secondary">
                        {{ translate('cancel') }}
                    </a>
                @endif
                <button class="btn btn-primary">
                    {{ isset($editModification) ? translate('update') : translate('submit') }}
                </button>
            </div>
        </form>
    </div>
</div>

   


</div>


    {{-- LIST --}}
    <div class="card">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                <tr>
                    <th>SL</th>
                    <th class="text-center">Name</th>
                    <th class="text-center">Car Model</th>
                    <th class="text-center">Model Year</th>
                    <th class="text-center">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($modifications as $key => $mod)
                    <tr>
                        <td>{{ $modifications->firstItem() + $key }}</td>
                        <td class="text-center">{{ $mod->name }}</td>
                        <td class="text-center">{{ $mod->carModel->name ?? '-' }}</td>
                        <td class="text-center">{{ $mod->carModelYear->year ?? '-' }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.modification.edit', $mod->id) }}"
                               class="btn btn-sm btn-outline-info">
                                ✏️
                            </a>

                            <form action="{{ route('admin.modification.delete') }}"
                                  method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="id" value="{{ $mod->id }}">
                                <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete?')">
                                    🗑
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            {!! $modifications->links() !!}
        </div>
    </div>

</div>
@endsection


@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const modelSelect = document.getElementById('car_model_id');
    const yearSelect  = document.getElementById('car_model_year_id');

    function loadYears(modelId, selectedYear = null) {
        yearSelect.innerHTML = '<option value="">Loading...</option>';

        fetch(`{{ route('admin.car-model.get-years') }}?car_model_id=${modelId}`)
            .then(res => res.json())
            .then(data => {
                yearSelect.innerHTML = '<option value="">Select Model Year</option>';

                if (data.length === 0) {
                    yearSelect.innerHTML =
                        '<option value="">No years found</option>';
                }

                data.forEach(item => {
                    let selected = selectedYear == item.id ? 'selected' : '';
                    yearSelect.innerHTML +=
                        `<option value="${item.id}" ${selected}>${item.year}</option>`;
                });
            })
            .catch(() => {
                yearSelect.innerHTML =
                    '<option value="">Error loading years</option>';
            });
    }

    // On change
    modelSelect.addEventListener('change', function () {
        if (this.value) {
            loadYears(this.value);
        } else {
            yearSelect.innerHTML =
                '<option value="">Select Model Year</option>';
        }
    });

    // Edit mode auto load
    @if(isset($editModification))
        loadYears(
            "{{ $editModification->car_model_id }}",
            "{{ $editModification->car_model_year_id }}"
        );
    @endif

});
</script>
@endpush
