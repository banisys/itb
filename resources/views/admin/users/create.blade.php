@extends('layouts.back')

@section('content')
    <h1>@lang('Add New User')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.users.store']) }}
    <div class="card">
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
