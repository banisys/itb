@php use App\Models\Setting; @endphp
@extends('layouts.front')

@section('content')

    <div class="container">
        @component('layouts.components.messages') @endcomponent
        <seller-ad-edit upload-image-url="{{ route('seller.ads.upload-image') }}"
                        delete-image-url="{{ substr(route('seller.ads.delete-image', ['id' => 0]), 0, -2) }}"
                        submit-ad-url="{{ route('seller.ads.update', ['ad' => $ad['parent_id'] ?? $ad['id']]) }}"
                        :current-ad="{{ isset($ad) ? json_encode($ad) : json_encode([]) }}"
                        :categories="{{ json_encode($adCategories) }}"
                        :states="{{ json_encode($states) }}"
                        :all-tags="{{ json_encode($tags) }}"
                        ads-cost="{!! number_format((int) Setting::get('ads.cost'), 0, ',', ',') !!}"
                        ads-cost-liftup="{!! number_format((int) Setting::get('ads.cost-liftup'), 0, ',', ',') !!}"
                        :user="{{ $adUser }}"
                        :temp-image-uploaded="{{ old('temp_image_uploaded') ? 'true' : 'false' }}"
                        :temp-image="{{ json_encode(Session::get('ad_temp_images', [])) }}">
        </seller-ad-edit>
    </div>
@endsection
