@php
    use \App\Helpers\Helper;

    $request = \Illuminate\Http\Request::capture();
    $tmpl = $request->input('tmpl', null);
    $user = \Illuminate\Support\Facades\Auth::user();
@endphp
        <!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="{{ URL::to('/') }}/">
    <meta name="base" content="{{ URL::to('/') }}/">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(isset($apiToken))
        <meta name="api-token" content="{{ $apiToken }}">
    @endif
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
    <link rel="icon" type="image/png" sizes="192x192"
          href="{{ asset('images/itbazar-favicons/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/itbazar-favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/itbazar-favicons/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/itbazar-favicons/favicon-16x16.png') }}">
    <meta name="msapplication-TileImage" content="{{ asset('images/itbazar-favicons/ms-icon-144x144.png') }}">
    <meta name="permissions" content="{{json_encode(\Illuminate\Support\Facades\Auth::user()->role->permissions)}}">
    {{\Illuminate\Support\Facades\Vite::useBuildDirectory('.')->withEntryPoints([
            'js/admin.js',
            'css/main-fonts.css',
            'sass/site.scss',
            'sass/back.scss',
            'css/back.css',
            'sass/admin.scss'
        ])->useManifestFilename('dist/manifest.json')
    }}
{{--    <link href="{{ asset('css/app.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
    {{--<link href="{{ asset('css/rtl.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
{{--    <link href="{{ asset('css/fonts.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
{{--    <link href="{{ asset('css/back.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}

</head>
<body dir="rtl">
<div id="app">
    @if ($tmpl !== 'component')
        <div class="admin-navbar">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-12 col-12">
                        <a class="navbar-brand en" href="{{ url('/') }}" target="_blank">
                            {{ config('app.name', 'Laravel') . ' (' . \App\Models\Setting::get('version') . ')' }}
                        </a>
                    </div>
                    <div class="col-xl-1 col-lg-1 col-md-1 col-sm-1 col-1">
                        @if ($user->can('_list', 'App\Notify'))
                            <notify :user="{{ $user }}"></notify>
                        @endif
                    </div>
                    <div class="col-xl-7 col-lg-7 col-md-5 col-sm-11 col-11">
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-12 col-12">
                        <div class="nav-item dropdown">
                            <a href="#" id="navbarDropdownMenuLink" data-toggle="dropdown"
                               aria-haspopup="true"
                               aria-expanded="false" class="nav-link dropdown-toggle">
                                <i class="fa fa-user-circle"
                                   style="margin-left:5px;"></i><span>{{ $user->name }}</span></a>
                            <div aria-labelledby="navbarDropdownMenuLink" class="dropdown-menu shadow">
                                <a href="{{ route('admin.index') }}" class="dropdown-item">
                                    <i class="fa fa-dashboard"></i>
                                    @lang('Dashboard')
                                </a>
                                <div class="dropdown-divider"></div>

                                @if ($user->can('dashboard', 'App\Crm') || $user->can('_list', 'App\CrmFile') || $user->can('view', 'App\Calendar'))
                                    @can('dashboard', 'App\Crm')
                                        <a href="{{ route('admin.crm.index') }}/spa/index" class="dropdown-item">
                                            <i class="fa fa-leaf"></i>
                                            @lang('داشبورد CRM')
                                        </a>
                                    @endcan
                                    @can('_list', 'App\CrmFile')
                                        <a href="{{ route('admin.crm-files.index') }}" class="dropdown-item">
                                            <i class="fa fa-leaf"></i>
                                            @lang('CRM Files')
                                        </a>
                                    @endcan
                                    @can('view', 'App\Calendar')
                                        <a href="{{ route('admin.calendar.index') }}" class="dropdown-item">
                                            <i class="fa fa-leaf"></i>
                                            @lang('Calendar')
                                        </a>
                                    @endcan
                                    <div class="dropdown-divider"></div>
                                @endif

                                <a href="{{ route('admin.logout') }}" class="dropdown-item">
                                    <i class="fa fa-power-off"></i>
                                    @lang('Exit')
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="container-fluid">
        <div class="row">

            @if (Helper::isViewsLikeCurrent(['crm']) || (isset($route) && $route->getName() === 'admin.sb-products.index'))
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 admin-content">
                    <div class="container-fluid">
                        <main>
                            @yield('content')
                        </main>
                    </div>
                </div>
            @else
                @if ($tmpl !== 'component')
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-12 col-12 admin-sidebar">
                        @include('admin.sidebar')
                    </div>
                @endif

                <div class="{{ $tmpl !== 'component' ? 'col-xl-10 col-lg-10 col-md-9' : 'col-xl-12 col-lg-12 col-md-12' }} col-sm-12 col-12 admin-content">
                    <div class="container-fluid">
                        <main>
                            @yield('content')
                        </main>
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>
<!-- Scripts -->
{{--
<script src="{{ asset('js/manifest.js') . '?' . \App\Models\Setting::get('version') }}"></script>
<script src="{{ asset('js/vendor.js') . '?' . \App\Models\Setting::get('version') }}"></script>
--}}

{{--<script src="{{ asset('js/app.js') . '?' . \App\Models\Setting::get('version') }}"></script>--}}
{{--@vite--}}

</body>
</html>
