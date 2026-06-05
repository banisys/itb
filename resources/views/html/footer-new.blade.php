<footer>
    <div class="footer-parts">
        <div class="container">
            <div class="row">
                <div class="col-xx-2 col-el-3 col-xl-3 col-lg-3 col-md-4 col-sm-12 col-tm-12 col-12">
                    <div class="row">
                        <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12 text-center mb-2">
                            <div class="footer-logo">
                                {{-- <a href="{{ route('site.index') }}"> --}}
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
                                {{-- </a> --}}
                            </div>
                        </div>
                        <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12 itbazar-explain text-justify num-fa">
                            <div>
                                آی تی بازار سایتی تخصصی در زمینه آی تی است
                                که از سال 89 تاکنون به ارایه خدمات در خصوص
                                معرفی منابع اصلی فروش محصولات آی تی
                                پرداخته است.
                            </div>
                            <div class="row no-gutters mt-2">
                                <div class="col-6">
                                    <a href="https://play.google.com/store/apps/details?id=com.itbazar.app"
                                       rel="nofollow noopener"
                                       target="_blank"
                                       class="app-download">
                                        <picture>
                                            <img src="{{ asset('images/google-play.svg') }}"
                                                 loading="lazy"
                                                 width="170" height="51"
                                                 alt="دانلود اپلیکیشن آی تی بازار از گوگل پلی"/>
                                        </picture>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="https://cafebazaar.ir/app/com.itbazar.app"
                                       rel="nofollow noopener"
                                       target="_blank"
                                       class="app-download">
                                        <picture>
                                            <img src="{{ asset('images/cafebazaar.svg') }}"
                                                 loading="lazy"
                                                 width="170" height="51"
                                                 alt="دانلود اپلیکیشن آی تی بازار از کافه بازار"/>
                                        </picture>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xx-6 col-el-6 col-xl-5 col-lg-5 col-md-8 col-sm-12 col-tm-12 col-12">
                    <div class="w-100 d-flex justify-content-around m-auto footer-links-container">
                        @php $footerItems = App\Helpers\Helper::getFooterItems(); @endphp
                        @if (isset($footerItems)) 
                            <ul>
                                @php $i1 = 1; @endphp
                                @foreach ($footerItems as $item)
                                @php if ($i1++ > 5 || !$item['title']) continue; @endphp
                                <li>
                                    <a href="{{ $item['link'] }}">
                                    <span class="it it-arrow-left footer-arrow-left-icon"></span>
                                    {{ $item['title'] }}
                                    @if (isset($item['count']))
                                        <span class="num-fa">({{ $item['count'] }})</span>
                                    @endif
                                    </a>
                                </li>
                                @endforeach
                            </ul>

                            <ul>
                                @php $i2 = 1; @endphp
                                @foreach ($footerItems as $item)
                                @php if ($i2++ <= 5 || !$item['title']) continue; @endphp
                                <li>
                                    <a href="{{ $item['link'] }}">
                                    <span class="it it-arrow-left footer-arrow-left-icon"></span>
                                    {{ $item['title'] }}
                                    @if (isset($item['count']))
                                        <span class="num-fa">({{ $item['count'] }})</span>
                                    @endif
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
                <div class="col-xx-4 col-el-3 col-xl-4 col-lg-4 col-md-12 col-sm-12 col-tm-12 col-12">
                    <div class="row">
                        {{--                        col-xx-none col-el-none col-xl-none col-lg-none--}}
                        {{--                        col-md-none col-sm-none col-tm-none col-none--}}
                        <div class="mt-3 p-0 col-xx-12 col-el-12 col-xl-12 col-lg-12 certificates  mb-md-0 mb-sm-0 mb-tm-0">
                            <div class="d-flex justify-content-between mr-auto ml-md-auto ml-sm-auto ml-tm-auto"
                                 style="width: 330px">
                                <div>
                                    <a href="https://ecunion.ir/verify/itbazar.com?token=45383115b9ccea49f0b2"
                                       target="_blank"
                                       rel="nofollow noopener">
                                        <picture>
                                            <source srcset="{{ asset('images/ecunion-logo.webp') }}" type="image/webp">
                                            <source srcset="{{ asset('images/ecunion-logo.png') }}" type="image/png">

                                            <img src="{{ asset('images/ecunion-logo.png') }}"
                                                 alt="اتحادیه کسب و کارهای مجازی"
                                                 loading="lazy"
                                                 width="103" height="103"/>
                                            {{--
                                            onclick="window.open('https://ecunion.ir/verify/itbazar.com?token=45383115b9ccea49f0b2', 'Popup','toolbar=no, location=no, statusbar=no, menubar=no, scrollbars=1, resizable=0, width=580, height=600, top=30')"
                                            --}}
                                        </picture>
                                    </a>
                                </div>
                                <div>
                                    <a href="https://trustseal.enamad.ir/?id=22760&Code=lxxa4wDrjPkWhDiMRvTI"
                                       target="_blank"
                                       rel="nofollow noopener">
                                        <picture>
                                            <source srcset="{{ asset('images/enamad-logo.webp') }}" type="image/webp">
                                            <source srcset="{{ asset('images/enamad-logo.png') }}" type="image/png">
                                            <img src="{{ asset('images/enamad-logo.png') }}"
                                                 alt="نماد اعتماد الکترونیکی آی تی بازار"
                                                 loading="lazy"
                                                 width="103" height="103"/>
                                        </picture>
                                    </a>
                                </div>
                                <div>
                                    <div href="javascript:void" style="cursor: pointer"
                                         onclick="window.open('https://logo.samandehi.ir/Verify.aspx?id=81845&p=mcsirfthmcsiaodsdshw', 'Popup','toolbar=no, scrollbars=no, location=no, statusbar=no, menubar=no, resizable=0, width=450, height=630, top=30')">
                                        <picture>
                                            <source srcset="{{ asset('images/samandehi-logo.webp?v1') }}"
                                                    type="image/webp">
                                            <source srcset="{{ asset('images/samandehi-logo.png?v1') }}"
                                                    type="image/png">
                                            <img src="{{ asset('images/samandehi-logo.png?v1') }}" alt="ساماندهی"
                                                 loading="lazy"
                                                 width="103" height="103"/>
                                            {{--
                                            onclick="window.open('https://logo.samandehi.ir/Verify.aspx?id=81845&p=mcsirfthmcsiaodsdshw', 'Popup','toolbar=no, scrollbars=no, location=no, statusbar=no, menubar=no, resizable=0, width=450, height=630, top=30')"
                                            --}}
                                        </picture>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-column mr-auto ml-md-auto  ml-sm-auto ml-tm-auto"
                                 style="width: 330px">
                                <div class="w-100 mt-3" style="border: 1px solid lightgrey"></div>
                                <div class="social-buttons text-center mt-3">
                                    <div class="d-flex justify-content-between social-buttons-box m-auto">
                                        <div>
                                            <a href="https://t.me/itbazar_ir"
                                               rel="nofollow noopener"
                                               target="_blank"
                                               class="shadow-sm bg-white footer-icon p-2">
                                                <i class="it it-telegram"></i>
                                            </a>
                                        </div>
                                        <div>
                                            <a href="https://www.instagram.com/itbazar_com/" rel="nofollow noopener"
                                               target="_blank"
                                               class="shadow-sm bg-white footer-icon p-2">
                                                <i class="it it-instagram"></i>
                                            </a>
                                        </div>
                                        <div>
                                            <a href="https://www.linkedin.com/company/itbazarcom/" rel="nofollow noopener"
                                               target="_blank"
                                               class="shadow-sm bg-white footer-icon p-2">
                                                <i class="it it-linkedin"></i>
                                            </a>
                                        </div>
                                        <div>
                                            <a href="https://www.aparat.com/itbazar" rel="nofollow noopener"
                                               target="_blank"
                                               class="shadow-sm bg-white footer-icon p-2">
                                                <i class="it it-aparat"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="copyright text-center text-sm">
        <div class="container">
            تمامی حقوق نزد موسسه سروش ارتباطات سورنا محفوظ است <span class="en"
                                                               dir="ltr">Copyright © 2005-{{ now()->format('Y') }}</span>

            <br>
            طراحی سایت توسط تیم توسعه آی تی بازار
        </div>
    </div>
</footer>
