<!DOCTYPE html>
<html lang="fa">
<head>
    {{-- utf-8 --}}
    <meta charset="utf-8">
    {{-- utf-8 --}}

    {{-- edge --}}
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    {{-- edge --}}

    {{-- base --}}
    <base href="{{ route('site.index') }}">
    {{-- base --}}

    {{-- title --}}
    <title>TITLE</title>
    {{-- title --}}

    {{-- csrf_token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- csrf_token --}}

    {{-- viewport --}}
    <meta name="viewport" content="width=device-width, minimum-scale=1, initial-scale=1, shrink-to-fit=no">
    {{-- viewport --}}

    {{-- icon --
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/filecadeh-favicons/favicon-192x192.png') }}">
    {{-- icon --}}

    {{-- style --}}
    <link href="{{ asset('css/nadmin.css') . '?' . App\Models\Setting::get('version') }}" rel="stylesheet">
    {{-- style --}}

    {{-- theme-color --}}
    <meta name="theme-color" content="#a70303">
    {{-- theme-color --}}
</head>
<body dir="rtl">

<div id="app">

    {{-- header --}}
    <div class="admin-navbar">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-3 col-sm-6 col-6">
                    <a class="navbar-brand en" href="{{ url('/') }}" target="_blank">
                        {{ config('app.name', 'Laravel') . ' (' . \App\Models\Setting::get('version') . ')' }}
                    </a>
                </div>
                <div class="col-xx-1 col-el-1 col-xl-1 col-lg-1 col-md-1 col-sm-6 col-6">

                </div>
                <div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-8 col-sm-12 col-12">
                    <div class="nav-item dropdown text-left">
                        <a href="#" id="navbarDropdownMenuLink" data-toggle="dropdown"
                           aria-haspopup="true"
                           aria-expanded="false" class="nav-link dropdown-toggle">
                            <i class="fa fa-user-circle ml-1"></i><span>{{ $user->name }}</span>
                        </a>
                        <div aria-labelledby="navbarDropdownMenuLink" class="dropdown-menu shadow">
                            <a href="{{ route('nadmin.nindex') }}" class="dropdown-item">
                                <i class="fa fa-dashboard ml-1"></i>
                                داشبورد
                            </a>
                            <div class="dropdown-divider"></div>

                            <a href="{{ route('admin.logout') }}" class="dropdown-item">
                                <i class="fa fa-power-off ml-1"></i>
                                خروج
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- header --}}

    {{-- main --}}
    <main id="main">
        <div class="container-fluid">
            <div class="row">
                @if (!isset($tmpl))
                    <div class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-3 col-sm-12 col-12 admin-sidebar">
                        @include('admin.sidebar')
                    </div>
                @endif
                <div class="{{ !isset($tmpl) ? 'col-xx-10 col-el-10 col-xl-10 col-lg-10 col-md-9' : 'col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12' }} col-sm-12 col-12 admin-content">
                    <div class="container-fluid">
                        <main>
                            @yield('content')
                        </main>
                    </div>
                </div>
            </div>
        </div>
    </main>
    {{-- main --}}


    {{-- footer }}
    footer
    {{-- footer --}}

    {{-- go2Top }}
    <button id="go2Top" class="scrollToTop" @click.prevent="go2Top">
        <i class="fa fa-chevron-up"></i>
    </button>
    {{-- go2Top --}}
</div>

{{-- scripts --}}
<script src="{{ asset('js/main-admin.js') . '?' . App\Models\Setting::get('version') }}"></script>
{{-- scripts --}}
</body>
</html>

