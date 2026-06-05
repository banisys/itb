@extends('layouts.front')

@section('content')
    <h1>@lang('Order Detail')</h1>

    <div class="card">
        <h5 class="card-header">{{ $order->order_number }}</h5>
        <div class="card-body">
            @include('seller.orders.form')
        </div>
        <div class="card-footer">
            <div class="row no-gutters form-buttons">
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                    <a class="btn btn-danger" href="{{ route('seller.orders.index') }}"><i class="fa fa-close"></i> @lang('Close')</a>
                </div>
            </div>
        </div>
    </div>
@endsection
