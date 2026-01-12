@extends('layouts.admin.app')

@section('title', translate('Car_Model'))

@section('content')
<div class="content container-fluid">

    <div class="mb-3">
        <h2 class="h1 mb-0 d-flex gap-2 align-items-center">
            <img src="{{ dynamicAsset(path: 'public/assets/new/back-end/img/attribute.png') }}" alt="">
            {{ translate('Car_Model_Setup') }}
        </h2>
    </div>

    {{-- ADD / EDIT FORM --}}
    <div class="card mb-3">
    <div class="card-body">
        <form
            action="{{ isset($editModel)
                ? route('admin.car-model.update', $editModel->id)
                : route('admin.car-model.store') }}"
            method="POST"
            class="text-start non-ajax-form-validate">
            @csrf

            <div class="row">
                {{-- CAR MAKER --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        {{ translate('Car_Maker') }}
                        <span class="text-danger">*</span>
                    </label>

                    <select name="car_maker_id"
                            class="form-select"
                            required>
                        <option value="" disabled selected>
                            {{ translate('Select_Car_Maker') }}
                        </option>

                        @foreach($carMakers as $maker)
                            <option value="{{ $maker->id }}"
                                {{ isset($editModel) && $editModel->car_maker_id == $maker->id ? 'selected' : '' }}>
                                {{ $maker->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- CAR MODEL NAME --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        {{ translate('Car_Model_Name') }}
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ $editModel->name ?? '' }}"
                           placeholder="{{ translate('Enter_Car_Model_Name') }}"
                           required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                @if(isset($editModel))
                    <a href="{{ route('admin.car-model.index') }}"
                       class="btn btn-secondary">
                        {{ translate('cancel') }}
                    </a>
                @endif

                <button type="submit" class="btn btn-primary">
                    {{ isset($editModel) ? translate('update') : translate('submit') }}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- SEARCH --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.car-model.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="{{ translate('Search_Car_Model') }}">
                </div>

                <div class="col-md-3">
                    <select name="car_maker_id" class="form-select">
                        <option value="">
                            {{ translate('All_Car_Makers') }}
                        </option>
                        @foreach($carMakers as $maker)
                            <option value="{{ $maker->id }}"
                                {{ request('car_maker_id') == $maker->id ? 'selected' : '' }}>
                                {{ $maker->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">
                        {{ translate('search') }}
                    </button>
                </div>

                @if(request('search') || request('car_maker_id'))
                    <div class="col-md-2">
                        <a href="{{ route('admin.car-model.index') }}"
                           class="btn btn-secondary w-100">
                            {{ translate('reset') }}
                        </a>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>


    {{-- LIST --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-borderless align-middle">
                    <thead>
                        <tr>
                            <th>{{ translate('SL') }}</th>
                            <th>{{ translate('Car_Maker') }}</th>
                            <th>{{ translate('Car_Model_Name') }}</th>
                            <th class="text-center">{{ translate('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($carModels as $key => $model)
                            <tr>
                                <td>{{ $carModels->firstItem() + $key }}</td>
                                <td>{{ $model->carMaker?->name ?? '-' }}</td>
                                <td>{{ $model->name }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.car-model.edit', $model->id) }}"
                                           class="btn btn-outline-info icon-btn"
                                           title="{{ translate('edit') }}">
                                            <i class="fi fi-sr-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.car-model.delete') }}"
                                              method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $model->id }}">
                                            <button type="submit"
                                                    class="btn btn-outline-danger icon-btn"
                                                    onclick="return confirm('Are you sure?')">
                                                <i class="fi fi-rr-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    @include('layouts.admin.partials._empty-state', [
                                        'text' => 'no_car_model_found'
                                    ])
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {!! $carModels->links() !!}
            </div>
        </div>
    </div>

</div>
@endsection
