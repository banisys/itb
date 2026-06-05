@extends('layouts.back')

@section('content')
    <h1>مدیریت منابع کراول</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <crawl-resource-list :user="{{ $user }}" :allcategories="{{ $allcategories }}"></crawl-resource-list>
        </div>
    </div>
@endsection
