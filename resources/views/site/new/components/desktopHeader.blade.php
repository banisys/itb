@php use Illuminate\Support\Facades\Route; @endphp
<div style="min-height: 67px">
    <div class="top-main shadow-sm">
        <div class="container @if(Route::current() && in_array(Route::current()->getName(),['site.index','site.product'])) p-0 @endif">
            <div class="row w-100 m-0">
                <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12  desktop-search-bar pl-0 pr-0">
                    <div class="row">
                        <div class="col-xx-3 col-el-3 col-xl-4 col-lg-4">
                            <div class="row">
                                <div class="col-6">
                                    <div class="header-logo-desktop">
                                        <a href="{{ route('site.index') }}">
                                            <picture>
                                                <source srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-121x57.webp') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-121x57-2x.webp') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-121x57-1-5x.webp') }} 1.5x"
                                                        type="image/webp">
                                                <source srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-121x57.png') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-121x57-2x.png') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-121x57-1-5x.png') }} 1.5x"
                                                        type="image/png">

                                                <img src="{{ asset('images/itbazar-logo/itbazar.com-logo-black-121x57.png') }}"
                                                     srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-121x57.png') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-121x57-2x.png') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-121x57-1-5x.png') }} 1.5x"
                                                     loading="lazy"
                                                     width="121" height="57"
                                                     alt="آی تی بازار" title="آی تی بازار"/>
                                            </picture>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-6">
                                    @include('html.desktop.categories')
                                </div>
                            </div>
                        </div>
                        <div class="col-xx-9 col-el-9 col-xl-8 col-lg-8 d-flex justify-content-center align-items-center">
                            <div class="d-flex w-100">
                                <search-header-box placeholder="جستجو"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="top-red mb-3 shadow-sm">
    <div class="container @if(Route::current() && in_array(Route::current()->getName(),['site.index','site.product'])) p-0 @endif">
        <div class="row">
            <div class="col-xx-6 col-el-6 col-lg-7 ">
                <ul>
                    <li>
                        <a href="{{ route('site.sellers') }}">
                            فروشگاه های عضو
                            @if (isset($active_sellers_count))
                                <span class="text-danger num-fa">
                                        ({{ $active_sellers_count }})
                                    </span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-xx-6 col-el-6 col-lg-5  text-right">
                @if (!Auth::check())
                    <login-or-register/>
                @else
                    @component('layouts.components.user-menu', ['layout' => 'desktop'])
                    @endcomponent
                @endif
            </div>
        </div>
    </div>
</div>
