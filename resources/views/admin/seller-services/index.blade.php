@extends('layouts.back')

@section('content')
    <h1>@lang('Seller Service')</h1>

    @component('layouts.components.messages') @endcomponent
    <div class="card">
        <div class="card-body">
            <admin-seller-service-list
                    :user="{{$user}}"
                    :init="{{ json_encode($sellerServices) }}">
            </admin-seller-service-list>
        </div>
    </div>
@endsection
