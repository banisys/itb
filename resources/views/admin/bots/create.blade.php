@extends('layouts.back')

@section('content')
    <h1>@lang('Add New Bot')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.bots.store']) }}
        <div class="card">
            <div class="card-body">
                @include('admin.bots.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Bot'])
                    {{ route('admin.bots.index') }}
                @endcomponent
            </div>
        </div>
    {{ Form::close() }}
@endsection