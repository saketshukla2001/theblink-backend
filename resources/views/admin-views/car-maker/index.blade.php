@extends('layouts.admin.app')

@section('title', 'Car Maker')

@section('content')
<div class="content container-fluid">

    <h2 class="h1 mb-3">Car Maker Setup</h2>

    {{-- SEARCH --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.car-maker.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="Search car maker...">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">
                        Search
                    </button>
                </div>
                @if(request('search'))
                    <div class="col-md-2">
                        <a href="{{ route('admin.car-maker.index') }}"
                           class="btn btn-secondary w-100">
                            Reset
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
                action="{{ isset($editMaker)
                    ? route('admin.car-maker.update', $editMaker->id)
                    : route('admin.car-maker.store') }}"
                method="POST">
                @csrf

                <label class="form-label">
                    Car Maker Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="name"
                       class="form-control mb-3"
                       value="{{ $editMaker->name ?? '' }}"
                       required>

                <div class="text-end">
                    @if(isset($editMaker))
                        <a href="{{ route('admin.car-maker.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    @endif
                    <button class="btn btn-primary">
                        {{ isset($editMaker) ? 'Update' : 'Submit' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- LIST --}}
    <div class="card">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                <tr>
                    <th width="60">SL</th>
                    <th class="text-center">Name</th>
                    <th class="text-center" width="120">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($carMakers as $key => $maker)
                    <tr>
                        <td>{{ $carMakers->firstItem() + $key }}</td>
                        <td class="text-center">{{ $maker->name }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.car-maker.edit', $maker->id) }}"
                               class="btn btn-sm btn-outline-info">✏️</a>

                            <form action="{{ route('admin.car-maker.delete') }}"
                                  method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="id" value="{{ $maker->id }}">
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

            {!! $carMakers->links() !!}
        </div>
    </div>

</div>
@endsection
