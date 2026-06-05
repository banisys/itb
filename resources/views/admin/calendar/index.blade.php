@extends('layouts.back')

@section('content')
    <h1>
        @lang('Calendar')
    </h1>
{{--    @component('layouts.components.messages') @endcomponent--}}

    <admin-calendar :user="{{ $user }}"></admin-calendar>
@endsection
