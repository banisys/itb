@extends('layouts.back')

@section('content')
    <h1>@lang('Seller Payments')</h1>

    @component('layouts.components.messages') @endcomponent
    <div class="card">
        <div class="card-body">
            <admin-seller-payment-list
                    :user="{{$user}}"
                    :init="{{ json_encode($payments) }}">
            </admin-seller-payment-list>
        </div>
    </div>
@endsection
