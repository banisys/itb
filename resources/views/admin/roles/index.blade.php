@extends('layouts.back')

@section('content')
    <h1>@lang('Roles')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Models\Role')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.roles.create') }}">@lang('Add New Role')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-role-list
                    :user="{{ $user }}">
            </admin-role-list>
        </div>
    </div>
@endsection
