@extends('layouts.back')

@section('content')
    <h1>@lang('Add new guaranty')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.guaranties.store']) }}
    <div class="card">
        <div class="card-body">
            @include('admin.guaranties.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Guaranty'])
                {{ route('admin.guaranties.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection
