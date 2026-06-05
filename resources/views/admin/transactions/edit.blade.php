@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Order')</h1>

    {{ Form::model($order, ['method' => 'PATCH', 'route' => ['admin.orders.update', $order->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ __('Order with number') . ' ' . $order->order_num }}</h5>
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


