@php use App\Models\Setting; @endphp
@extends('layouts.front')

@section('content')
    <div class="container">
        @component('layouts.components.messages') @endcomponent
        <seller-ad-create upload-image-url="{{ route('seller.ads.upload-image') }}"
                          delete-image-url="{{ substr(route('seller.ads.delete-image', ['id' => 0]), 0, -2) }}"
                          submit-ad-url="{{ route('seller.ads.store') }}"
                          submit-temp-ad-url="{{ route('seller.ads.temp-store') }}"
                          :current-ad="{{ isset($draftAd) ? json_encode($draftAd) : json_encode([]) }}"
                          :categories="{{ json_encode($adCategories) }}"
                          :states="{{ json_encode($states) }}"
                          :all-tags="{{ json_encode($tags) }}"
                          ads-cost="{!! number_format((int) Setting::get('ads.cost'), 0, ',', ',') !!}"
                          ads-cost-liftup="{!! number_format((int) Setting::get('ads.cost-liftup'), 0, ',', ',') !!}"
                          :user="{{ $adUser }}">
        </seller-ad-create>
    </div>
@endsection
