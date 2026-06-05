<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="{{ URL::to('/') }}/">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="api-token" content="{{ $apiToken }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="shortcut icon" href="{{ asset('images/itbazar-favicons/favicon-16x16.png') }}"/>
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('images/itbazar-favicons/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('images/itbazar-favicons/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('images/itbazar-favicons/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('images/itbazar-favicons/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('images/itbazar-favicons/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('images/itbazar-favicons/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('images/itbazar-favicons/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('images/itbazar-favicons/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/itbazar-favicons/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/itbazar-favicons/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/itbazar-favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/itbazar-favicons/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/itbazar-favicons/favicon-16x16.png') }}">
    <meta name="msapplication-TileImage" content="{{ asset('images/itbazar-favicons/ms-icon-144x144.png') }}">
    {{\Illuminate\Support\Facades\Vite::useBuildDirectory('.')->withEntryPoints([
            'js/spa.js',
            'sass/front.scss',
            'sass/admin.scss',
            'css/main-fonts.css',
            'css/back.css',
            'sass/site.scss'
        ])->useManifestFilename('dist/manifest.json')
    }}
{{--    <link href="{{ asset('css/app.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
{{--    <link href="{{ asset('css/fonts.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
{{--    <link href="{{ asset('css/back.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
</head>
<body dir="rtl">
<div id="app">

</div>

{{--    <script src="{{ asset('js/spa.js') . '?' . \App\Models\Setting::get('version') }}"></script>--}}
</body>
</html>
