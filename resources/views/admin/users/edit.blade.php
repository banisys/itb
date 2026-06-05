@extends('layouts.back')

@section('content')
    <h1>@lang('Edit User')</h1>

    {{ Form::model($user, ['method' => 'PATCH', 'route' => ['admin.users.update', $user->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ $user->name }}</h5>
        <div class="card-body">
            @include('admin.users.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\User'])
                {{ route('admin.users.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection
