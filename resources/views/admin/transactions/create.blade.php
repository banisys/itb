@extends('layouts.back')

@section('content')
    <h1>@lang('Add New Order')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.orders.store']) }}
    <div class="card">
        <div class="card-body">
            @include('admin.orders.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Order'])
                {{ route('admin.orders.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection