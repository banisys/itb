@extends('layouts.front')

@section('content')
    <h1>@lang('Banner Services')</h1>

    <div class="card user-content">
        <div class="card-header">
            <a href="{{ route('seller.index') }}" class="btn btn-primary btn-back"><i class="fa fa-arrow-left"></i></a>
        </div>
        <div class="card-body">
            <seller-banner-service-list
                    :init-data="{{ json_encode($bannerservices) }}">
            </seller-banner-service-list>
        </div>
    </div>
@endsection
