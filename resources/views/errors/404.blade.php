@extends('layouts.error')

@section('title')
    404 - صفحه مورد نظر یافت نشد!
@endsection
@section('content')
{{--    <h1>404 - Not Found!</h1>--}}
{{--    <hr />--}}
{{--    <div class="alert alert-danger mt-5 mb-5">@lang('The requested url was not found!')</div>--}}
{{--    <div class="text-center">--}}
{{--        <a href="{{ URL::to('/') }}" class="btn btn-info btn-lg">@lang('Return to home page')</a>--}}
{{--    </div>--}}

<div class="p-0 text-center">
    <div class="page_404_image" style="height: max-content">
        @include('errors.404SVG')

        <div class="text-center" id="not-found-button">
            <span class="d-block page_404_text p-2 mb-4">صفحه مورد نظر یافت نشد!</span>
{{--            <a href="{{ URL::to('/') }}" class="btn">@lang('Return to home page')</a>--}}
        </div>
        SSS
    </div>

</div>
@endsection
{{--        <!DOCTYPE html>--}}
{{--<html lang="{{ app()->getLocale() }}">--}}
{{--<head>--}}
{{--    <meta charset="utf-8">--}}
{{--    <meta http-equiv="X-UA-Compatible" content="IE=edge">--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">--}}
{{--    <base href="{{ URL::to('/') }}/">--}}
{{--    <meta name="csrf-token" content="{{ csrf_token() }}">--}}
{{--    <title>404</title>--}}
{{--    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}"/>--}}

{{--    <link href="{{ asset('css/app.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
{{--    <link href="{{ asset('css/fonts.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
{{--    <link href="{{ asset('css/front.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
{{--    <link rel="preload" href="/fonts/fontawesome-webfont.woff2?v=4.7.0" as="font" type="font/woff2"--}}
{{--          crossorigin/>--}}
{{--    <link rel="preload" href="/fonts/fontawesome-webfont.woff2?v=4.7.0" as="font" type="font/woff2"--}}
{{--          crossorigin/>--}}
{{--    <link rel="preload" href="/fonts/woff2/IRANSansWeb_Bold.woff2" as="font" type="font/woff2"--}}
{{--          crossorigin/>--}}
{{--</head>--}}
{{--<body dir="rtl">--}}
{{--    <section class="page_404">--}}
{{--        <div class="row m-0">--}}
{{--            --}}
{{--        </div>--}}
{{--    </section>--}}
{{--</body>--}}
