@extends('layouts.admin.app')

@section('title', translate('Model_Year'))

@section('content')
<div class="content container-fluid">

    <h2 class="h1 mb-3">{{ translate('Model_Year_Setup') }}</h2>

    {{-- SEARCH --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.model-year.index') }}">
            <div class="row g-2 align-items-center">

                <div class="col-md-4">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="{{ translate('Search_Model_Year') }}">
                </div>

                <div class="col-md-4">
                    <select name="car_model_id" class="form-select">
                        <option value="">
                            {{ translate('All_Car_Models') }}
                        </option>
                        @foreach($carModels as $model)
                            <option value="{{ $model->id }}"
                                {{ request('car_model_id') == $model->id ? 'selected' : '' }}>
                                {{ $model->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">
                        {{ translate('search') }}
                    </button>
                </div>

                @if(request('search') || request('car_model_id'))
                    <div class="col-md-2">
                        <a href="{{ route('admin.model-year.index') }}"
                           class="btn btn-secondary w-100">
                            {{ translate('reset') }}
                        </a>
                    </div>
                @endif

            </div>
        </form>
    </div>
</div>


    {{-- ADD / EDIT --}}
    <div class="card mb-3">
        <div class="card-body">
            <form
                action="{{ isset($editYear)
                    ? route('admin.model-year.update', $editYear->id)
                    : route('admin.model-year.store') }}"
                method="POST">
                @csrf

                <div class="row">
                    {{-- CAR MODEL --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            {{ translate('Car_Model') }}
                            <span class="text-danger">*</span>
                        </label>

                        <select name="car_model_id"
                                class="form-select"
                                required>
                            <option value="" disabled selected>
                                {{ translate('Select_Car_Model') }}
                            </option>

                            @foreach($carModels as $model)
                                <option value="{{ $model->id }}"
                                    {{ isset($editYear) && $editYear->car_model_id == $model->id ? 'selected' : '' }}>
                                    {{ $model->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- MODEL YEAR --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            {{ translate('Model_Year') }}
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="year"
                               class="form-control"
                               value="{{ $editYear->year ?? '' }}"
                               placeholder="e.g. 2024"
                               required>
                    </div>
                </div>

                <div class="text-end">
                    @if(isset($editYear))
                        <a href="{{ route('admin.model-year.index') }}"
                           class="btn btn-secondary">
                            {{ translate('cancel') }}
                        </a>
                    @endif

                    <button class="btn btn-primary">
                        {{ isset($editYear) ? translate('update') : translate('submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- LIST --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th class="text-center">{{ translate('Car_Model') }}</th>
                            <th class="text-center">{{ translate('Year') }}</th>
                            <th class="text-center">{{ translate('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($modelYears as $key => $year)
                            <tr>
                                <td>{{ $modelYears->firstItem() + $key }}</td>
                                <td class="text-center">
                                    {{ $year->carModel->name ?? '-' }}
                                </td>
                                <td class="text-center">{{ $year->year }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.model-year.edit', $year->id) }}"
                                       class="btn btn-sm btn-outline-info">
                                        <i class="fi fi-sr-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.model-year.delete') }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $year->id }}">
                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Delete?')">
                                            <i class="fi fi-rr-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    {{ translate('No_Model_Year_Found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {!! $modelYears->links() !!}
        </div>
    </div>

</div>
@endsection
