@extends('layouts.front')

@section('content')
	<seller-ad-list :ads="{{ json_encode($adsArray) }}"
                    user-type="seller"
                    :cost-special="{!! \App\Models\Setting::get('ads.cost') !!}"
                    :cost-liftup="{!! \App\Models\Setting::get('ads.cost-liftup') !!}"></seller-ad-list>
@endsection
