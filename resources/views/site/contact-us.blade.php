@extends('layouts.front')

@section('content')
    <div class="contact-us-main-div">
        {{--         breadcrumb--}}
        @component('layouts.components.breadcrumb', ['modules' => $modules])@endcomponent
        {{--         breadcrumb--}}
        <div class="container bg-white col-12 contact-us-main">
            <div class="contact-content1">
                <div class="row contact-us-header">
                    <span class="contact-bullet"></span>
                    <h5 class="contact-bullet-title">تماس با آی تی بازار</h5>
                </div>
                <div class="contact-image-div">
                    <img src="{{asset('images/contact-us.jpg')}}">
                </div>
                <div class="mt-5 mb-2 mr-2" style="color: #212529">
                    <p>
                        طبق قوانین سازمان ثبت شرکت ها و موسسه های غیر تجاری، در ITBazar هیچگونه عملیات فروشی انجام نمی شود، فروش محصولات فقط در پورتال
                        فروشگاه ها و شرکت هایی که پورتال آی تی بازار ایشان را معرفی می کند صورت می پذیرد.
                    </p>
                </div>
                <div class="mt-3 mb-3 text-center">
                    <span class="contact-btn-danger ">سایت آی تی بازار صرفاً منابع اصلی فروش و قیمت روز کالا های دیجیتال را معرفی می نماید</span>
                </div>
            </div>
            <div class="contact-content2">
                <div class="row">
                    <span class="contact-bullet contact-bullet-sm"></span>
                    <span class="contact-bullet-title-sm">لطفا قبل از تماس توجه فرمائید: </span>
                </div>
                <div class="mb-5 mt-3 d-block num-fa">
                    <p class="mb-1">برای ارتباط با فروشندگان کافیست بر روی نام شرکت ها و یا علامت گوشی تلفن در صفحه کالا کلیک کنید.</p>
                    <p>برای خرید کالا ها، دریافت قیمت و اطلاعات، لطفاً فقط با فروشندگان معرفی شده در صفحه محصول تماس بگیرید.</p>
                    <table>
                        <tr>
                            <td>واحد پشتیبانی فنی فروشگاه ها</td>
                            <td class="text-right"><a href="tel:+982188951214">021-88951214</a></td>
                        </tr>
                        <tr>
                            <td>واحد تبلیغات و امور پنل فروشگاه ها</td>
                            <td class="text-right"><a href="tel:+982188951215">021-88951215</a></td>
                        </tr>
                        <tr>
                            <td>امور اداری و قراردادها</td>
                            <td class="text-right"><a href="tel:+982186126377">021-86126377</a></td>
                        </tr>
                        <tr>
                            <td>واحد حسابداری</td>
                            <td class="text-right"><a href="tel:+982188951338">021-88951338</a></td>
                        </tr>
                        <tr>
                            <td>انتقادات و ارتباط مستقیم با مدیریت</td>
                            <td class="text-right"><a href="tel:+989123930091">09123930091</a></td>
                        </tr>
                    </table>
                </div>
                <div class="contact-map-div">
                    <div class="contact-us-map">
                        <iframe style="border: 0;"
                                src="https://maps.google.com/maps?q=itbazar&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                name="آدرس آی تی بازار روی نقشه گوگل"
                                width="100%"
                                height="400">
                        </iframe>
                    </div>
                    <div class="contact-me row">
                        <div class="contact-me-head">ارتباط با آی تی بازار</div>
                        <div class="contact-me-child num-fa">
                            <i class="it it-location"></i>
                            تهران، یوسف آباد، خیابان بیستون، خیابان 2/1، پلاک 49، طبقه اول
                        </div>
                        <div class="contact-divider"></div>
                        <div class="contact-me-child num-fa">
                            <i class="it it-clock"></i>
                            شنبه تا چهارشنبه از 8:30 تا 17:30
                        </div>
                        <div class="contact-divider"></div>
                        <div class="contact-me-child num-fa">
                            <i class="it it-phone-3 pr-1 pl-0"></i>
                            <a href="tel:+982188951215">021-88951215</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-content3">
                <div class="d-flex">
                    <span class="contact-bullet contact-bullet-sm"></span>
                    <span class="contact-bullet-title-sm" style="width: calc(100% - 10px);">لطفاً پیش از ارسال ایمیل یا تماس تلفنی، ابتدا
                        <a href="{{route('site.faqs')}}" style="color: #1a73e8">پرسش ‌های متداول</a>
                        را مشاهده کنید.
                    </span>
                </div>
                <contact-us-form mobile="{{isset($user) ? $user->mobile : ''}}" email="{{isset($user) ? $user->email : ''}}" ></contact-us-form>
            </div>

        </div>
    </div>
    {{--    <div class="container p-0 bg-white">--}}
    {{--        <div class="contact-us-footer"></div>--}}
    {{--    </div>--}}
@endsection
