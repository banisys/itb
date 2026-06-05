@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Role')</h1>

    {{ Form::model($role, ['method' => 'PATCH', 'route' => ['admin.roles.update', $role->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ $role->name }}</h5>
        <div class="card-body">
            @include('admin.roles.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Role'])
                {{ route('admin.roles.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection