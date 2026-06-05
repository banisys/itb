@extends('layouts.back')
@section('content')
    <h1>تنظیمات api</h1>
    @component('layouts.components.messages') @endcomponent
    <div class="card">
        <widget-settings-management
                :data="{{ json_encode($data) }}"
                :allcategories="{{ json_encode($allcategories) }}"
        ></widget-settings-management>
    </div>
@endsection
