@extends('layouts.front')

@section('content')
    <h1>@lang('Membership Services')</h1>

    <div class="card user-content">
        <div class="card-header">
            <a href="{{ route('seller.index') }}" class="btn btn-primary btn-back"><i class="fa fa-arrow-left"></i></a>
        </div>
        <div class="card-body">
            <seller-order-list
                    :data="{{ json_encode($membershipservices) }}"
                    :message="'@lang(Session::get('success'))'">
            </seller-order-list>
        </div>
    </div>
@endsection
