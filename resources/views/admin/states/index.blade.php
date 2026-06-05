@extends('layouts.back')

@section('content')
    <h1>@lang('States')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\State')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.states.create') }}">@lang('Add new state')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-state-list
                    :init-data="{{ json_encode($states) }}"
                    :user="{{ $user }}">
            </admin-state-list>
        </div>
    </div>
@endsection
