@extends('layouts.front')

@section('content')
    <div class="about-main-div">
    {{--         breadcrumb--}}
        @component('layouts.components.breadcrumb', ['modules' => $modules])@endcomponent
    {{--         breadcrumb--}}

        <div class="bg-white col-12 about-main p-0 container">
            <div class="about-content1">
                <div class="row m-0">
                    <div class="col-lg-7 col-md-12 col-sm-12 col-tm-12 p-0">
                        <div class="row m-0">
                            <span class="about-bullet"></span>
                            <h5 class="about-bullet-title">درباره آی تی بازار</h5>
                        </div>
                        <p class="about-title text-justify num-fa" style="line-height: 2.5">
                            آی تی بازار، تنها سایت %100 تخصصی فارسی در زمینه IT میباشد که از سال 89 تاکنون به ارائه خدمات در خصوص معرفی منابع اصلی فروش محصولات آی تی و اعلام قیمت روز کالاهای دیجیتال به مصرف کنندگان نهایی و مسئولین خرید ارگان های دولتی می پردازد.
                        </p>
                    </div>
                    <div class="col-lg-5 col-md-12 col-sm-12 col-tm-12 mt-3 p-0">
                        <div class="about-image">
                            <img src="{{asset('images/about.jpg')}}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-content2 p-0 mt-5 mb-3">
                <div class="d-flex m-0">
                    <span class="about-bullet"></span>
                    <span class="about-bullet-title">خدمات آی تی بازار برای فروشندگان محترم</span>
                </div>
                <span class="mb-3 mt-3 d-block text-justify num-fa" style="line-height: 2.5">
                 وجود مدیران، با تجربه ی فعالیت بیش از 2 دهه در بازار آی تی ایران و در نتیجه شناخت کامل بازار، موجب گردیده که راهکارهای ویژه و منحصر به فردی برای شرکت های مادر، شرکتهای کوچک در حال توسعه و فروشگاه های برتر در بستر وب و دنیای پرمخاطب اینترنت داشته باشند.
                </span>
                <div class="about-category-div">
                    @php
                        $cats = [
                            ['icon' => 'it-sales-end-user','title' => 'افزایش فروش با قیمت رقابتی و منصفانه به مصرف کنندگان'],
                            ['icon' => 'it-sales-location','title' => 'افزایش فروش به همکاران تهران و شهرستان ها (بیش از 6215 فروشگاه و شرکت در تمامی استان های ایران)'],
                            ['icon' => 'it-sales-government','title' => 'افزایش و ایجاد ارتباط با مسئولین خرید ارگان های دولتی'],
                            ['icon' => 'it-customer-network','title' => 'افزایش شبکه مشتریان بصورت مویرگی در سراسر ایران'],
                            ['icon' => 'it-advertising','title' => 'برند سازی سازمان و محصولات در یک فضای 100% تخصصی در حوزه آی تی'],
                            ['icon' => 'it-sales-cash','title' => 'افزایش فروش نقدی و کمک به کاهش زمان ماندگاری کالا در انبار'],
                            ['icon' => 'it-online-market','title' => 'حضور در یک بازار اینترنتی بزرگ که روزانه میزبان ده هزار نفر خریدار آنلاین می باشد'],
                        ];
                    @endphp
                    <div class="row p-2">
                        @foreach($cats as $cat)
                            <div class="col-lg-3 col-md-6 col-sm-12 col-tm-12 p-2">
                                <div class="col-12 p-3 m-0 about-category">
                                    <i class="it {{$cat['icon']}} text-danger"></i>
                                    <span class="d-block pt-2 pb-2 num-fa">{{$cat['title']}}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="about-content3 p-0">
                <div class="d-flex">
                    <span class="about-bullet"></span>
                    <span class="about-bullet-title" style="width: calc(100% - 10px);">خدمات آی تی بازار برای مصرف کنندگان محترم</span>
                </div>
                <span class="mb-3 mt-3 d-block text-justify">
                آی تی بازار به مصرف کنندگان عزیز کمک میکند که بدون هیچ هزینه ای، کالا و خدمات خود را در ویترین آی تی بازار جستجو کرده و پس از مشاهده تصاویر کالا، مشخصات فنی، نقد و بررسی و همچنین با مطالعه بخش گارانتی های اصلی و معتبر، کالای خود را با خدمات پس از فروش معتبر تهیه نمایند.
            </span>
                <div class="d-flex mb-3 mt-5 about-child-category">
                    <i class="it it-compare text-primary-2"></i>
                    <span>مقایسه قیمت کالا بین صدها شرکت واردکننده و نمایندگی های  فروش قبل از خرید (صدها قیمت رقابتی بجای یک قیمت فروشگاه آنلاین)</span>
                </div>
                <div class="d-flex about-child-category">
                    <i class="it it-direct-selling text-primary-2"></i>
                    <span>
                    خرید بصورت مستقیم و بدون واسطه از واردکننده اصلی، تولیدکننده داخلی و نمایندگی های فروش معتبر و در نتیجه خرید با پایین ترین قیمت ممکنه در بازار (حذف واسطه های کاذب)
                </span>
                </div>
            </div>
        </div>
    </div>
@endsection