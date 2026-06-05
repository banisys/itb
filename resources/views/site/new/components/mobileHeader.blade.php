@php use Illuminate\Support\Facades\Auth; @endphp
<div style="min-height: 67px">
    <div class="top-main shadow-sm">
        <div class="container p-0">
            {{-- tablet-mobile-top --}}

            <div class="row w-100 m-0 position-relative">
                <div class="col-4">
                    @include('html.mobile.categories')
                </div>
                <div class="col-4">
                    <div class="header-logo-tablet-2 text-center">
                        <a href="{{ route('site.index') }}">
                            <picture>
                                <source srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37.webp') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37-2x.webp') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37-1-5x.webp') }} 1.5x"
                                        type="image/webp">
                                <source srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37.png') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37-2x.png') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37-1-5x.png') }} 1.5x"
                                        type="image/png">

                                <img src="{{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37.png') }}"
                                     srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37.png') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37-2x.png') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37-1-5x.png') }} 1.5x"
                                     loading="lazy"
                                     width="79" height="37"
                                     alt="آی تی بازار" title="آی تی بازار"/>
                            </picture>
                        </a>
                    </div>
                </div>
                <div class="col-4">
                    <mobile-menu
                            group="{{Auth::user() ? Auth::user()->group : null}}"
                            logout="{{Auth::user() ? route(Auth::user()->group . '.logout') : null}}"
                            cache="{{Auth::user() && Auth::user()->group === 'admin' ? route('admin.cachekeys.delete-current') : null}}"
                            dashboard="{{Auth::user() ? route(Auth::user()->group . '.index') : null}}"
                            name="{{Auth::user() ? Auth::user()->name : null}}"
                            login="{{ route('login') }}"
                            register="{{ route('register') }}"
                            reset="{{ route('password.request') }}"
                    />
                </div>
            </div>

            {{--            <div class="row no-gutters">--}}
            {{--                <div class="col-8 col-tm-12" style="min-height: 46px">--}}
            {{--                    <search-header-box :placeholder="'جستجوی محصول'"/>--}}
            {{--                </div>--}}
            {{--                <div class="col-4  col-tm-5 text-right">--}}
            {{--                    @if (!\Illuminate\Support\Facades\Auth::check())--}}
            {{--                        <a href="{{ route('site.seller.create') }}" class="btn mr-1 btn-primary btn-sm">--}}
            {{--                            <i class="it it-store"></i>--}}
            {{--                        </a>--}}
            {{--                        @component('layouts.components.guest-menu', ['layout' => 'mobile'])--}}
            {{--                        @endcomponent--}}
            {{--                    @else--}}
            {{--                        @component('layouts.components.user-menu', ['layout' => 'mobile'])--}}
            {{--                        @endcomponent--}}
            {{--                    @endif--}}
            {{--                </div>--}}
            {{--            </div>--}}
        </div>
    </div>
</div>

