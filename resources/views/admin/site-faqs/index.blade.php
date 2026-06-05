@extends('layouts.back')

@section('content')
    <h1>@lang('Site Faqs')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <site-faq-list :subjects="{{$subjects}}" :user="{{$user}}"></site-faq-list>
        </div>
    </div>
@endsection
