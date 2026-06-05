@extends('layouts.back')

@section('content')
    <h1>@lang('User Actions')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\UserAction')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.user-actions.create') }}">@lang('Add new user action')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-user-action-list
                    :data="{{ json_encode($useractions) }}"
                    :user="{{ $user }}"
                    :users="{{ json_encode($users) }}">
            </admin-user-action-list>
        </div>
    </div>
@endsection