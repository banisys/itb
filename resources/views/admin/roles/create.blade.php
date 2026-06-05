@extends('layouts.back')

@section('content')
    <h1>@lang('Add New Role')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.roles.store']) }}
    <div class="card">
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
