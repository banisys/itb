@extends('layouts.back')

@section('content')
    <h1>@lang('Cities')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Models\City')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.cities.create') }}">@lang('Add new city')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-city-list
                    :init-data="{{ json_encode($cities) }}"
                    :allstates="{{ json_encode($allstates) }}"
                    :user="{{ $user }}">
            </admin-city-list>
        </div>
    </div>
@endsection
