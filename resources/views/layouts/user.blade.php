<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="api-token" content="{{ $apiToken }}">
    <title>{{ isset($page) ? $page->browser_title : '' }}</title>

    {{--<link rel="shortcut icon" href="{{ asset('images/filecadeh-favicons/favicon-16x16.png') }}"/>--}}
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/filecadeh-favicons/android-icon-192x192.png') }}">

    <meta name="theme-color" content="#a70303"/>
    <meta data-name="url" data-content="{{ route('site.index') }}"/>
    <link href="{{ asset('css/app.css') . '?' . App\Models\Setting::get('version') }}" rel="stylesheet">
    <link href="{{ asset('css/user.css') . '?' . App\Models\Setting::get('version') }}" rel="stylesheet">
</head>
<body dir="rtl">
<div id="app">

</div>
<script src="{{ asset('js/user.js.bak') . '?' . App\Models\Setting::get('version') }}"></script>
</body>
</html>

