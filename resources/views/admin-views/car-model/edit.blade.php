@extends('layouts.admin.app')

@section('title', translate('Update_Car_Model'))

@section('content')
    <div class="content container-fluid">

        <div class="mb-3">
            <h2 class="h1 mb-0 d-flex gap-2 align-items-center">
                <img src="{{ dynamicAsset(path: 'public/assets/new/back-end/img/attribute.png') }}" alt="">
                {{ translate('Update_Car_Model') }}
            </h2>
        </div>

        <div class="row">
            <div class="col-md-12 mb-10">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('admin.car-model.update', $carModel->id) }}"
                              method="post"
                              class="text-start non-ajax-form-validate">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">
                                    {{ translate('Car_Model_Name') }}
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="name"
                                       value="{{ $carModel->name }}"
                                       class="form-control"
                                       placeholder="{{ translate('Enter_Car_Model_Name') }}"
                                       required>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.car-model.index') }}"
                                   class="btn btn-secondary">
                                    {{ translate('back') }}
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    {{ translate('update') }}
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
