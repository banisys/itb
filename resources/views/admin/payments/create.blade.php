@extends('layouts.back')

@section('content')
    <h1>@lang('Add New Payment')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.payments.store']) }}
    <div class="card">
        <div class="card-body">
            @include('admin.payments.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Payment'])
                {{ route('admin.payments.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection