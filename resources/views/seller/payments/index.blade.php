@extends('layouts.front')

@section('content')
    <h1>@lang('Account Charge')</h1>

    <div class="card">
        <div class="card-header">
            <a href="{{ route('seller.index') }}" class="btn btn-primary btn-back"><i class="fa fa-arrow-left"></i></a>
        </div>
        <div class="card-body">
            <seller-payment-list
                    :data="{{ json_encode($payments) }}"
                    :message="'@lang(Session::get('success'))'">
            </seller-payment-list>
        </div>
    </div>
@endsection
