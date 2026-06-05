@extends('layouts.back')

@section('content')
<h1>@lang('Contact Faqs')</h1>

@component('layouts.components.messages') @endcomponent

<div class="card">
    <div class="card-body">
        <contact-faq-list :subjects="{{$subjects}}"  :user="{{$user}}"></contact-faq-list>
    </div>
</div>
@endsection