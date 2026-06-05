@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Payment')</h1>

    {{ Form::model($payment, ['method' => 'PATCH', 'route' => ['admin.payments.update', $payment->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ __('Payment of order with number') . ' ' . $payment->order->order_num }}</h5>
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