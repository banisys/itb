@extends('layouts.front')

@section('content')
    {{-- breadcrumb --}}
    @component('layouts.components.breadcrumb', ['modules' => $modules])
    @endcomponent


    <div class="container">
        <h1 class="page-title">
            {{ $page->title }}
        </h1>

        {{-- description --}}
        <div class="mb-5 dsc">
            @if ($page->description)
                {!! $page->description !!}
            @else
                <p class="box-title font-weight-bold">اولین و بزرگترین بانک اطلاعاتی خدمات پس از فروش و گارانتی های معتبر کالاهای دیجیتال ایران</p>

                <p class="text-justify">کاربرگرامی، در بخش گارانتی های معتبر ایران تلاش می گردد که با معرفی گارانتی های برتر بازار آی تی ایران،
                    شما را در انتخاب کالای مورد نیاز خود با گارانتی یاری نمائیم.
                     شما می توانید برای شفاف سازی هر چه بهتر خدمات پس
                    از فروش به شرکت گارانتی مورد علاقه خود امتیاز دهید.
                </p>
            @endif
        </div>

        {{-- guaranties-list --}}
        <div id="guaranties-list">
            <h3 class="box-title">گارانتی های معتبر بازار آی تی و کالاهای دیجیتال</h3>

            {{-- search --}}
            <div class="mb-2">
                <form method="get" action="{{ route('site.guaranties') }}" class="">
                    <div class="row">
                        <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-im-12 col-12 mb-2">
                            <div class="form-group-search">
                                <input type="text" name="q" class="form-control shadow-sm num-fa"
                                       style="font-size: 16px" autocomplete="off"
                                       value="{{ $q }}" placeholder=" جستجو در بین {{ $guaranties->total() }} گارانتی" />
                                <a href="{{ route('site.guaranties') }}" title="پاک سازی">
                                    <i class="btn it it-cancel text-lg text-secondary"></i>
                                </a>
                                <button type="submit">
                                    <i class="btn it it-search text-lg text-primary" title="جستجو"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-im-12 col-12 text-right mb-2">
                            <label class="mr-1">مرتب سازی بر اساس:</label>
                            <a href="{{ route('site.guaranties') }}?sort=1&q={{ $q }}"
                               class="btn {{ $sort === 1 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm mr-1">حروف الفبا</a>
                            <a href="{{ route('site.guaranties') }}?sort=-2&q={{ $q }}"
                               class="btn {{ $sort === -2 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm">امتیاز آی تی بازار</a>
                        </div>
                    </div>
                </form>

                @if ($q)
                    <p class="alert alert-info">نتیجه ی جستجو برای عبارت
                        <span>"{{ $q }}"</span>:
                        <span class="en num-fa" dir="ltr">{{ $guaranties->total() }}</span>
                    گارانتی</p>
                @endif
            </div>

            <div class="row">
                @foreach ($guaranties as $guaranty)
                    <div class="col-xx-6 col-el-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-im-12 col-12 mb-4">
                        <div class="bg-white rounded shadow-sm">
                            <div class="g-i">
                                <a href="{{ $guaranty->link }}" title="گارانتی {{ $guaranty->name }}">
                                    <picture>
                                        @if ($guaranty->image)
                                            <source srcset="{{ $guaranty->image->url['small'] }}" />
                                            <img src="{{ $guaranty->image->url['small'] }}" height="120" width="131"
                                                 alt="گارانتی {{ $guaranty->name }}" title="گارانتی {{ $guaranty->name }}" />
                                        @else
                                            <img src="{{ asset('images/no-image.png') }}" height="120" width="131" />
                                        @endif
                                    </picture>
                                </a>
                            </div>
                            <div class="g-d">
                                <h4>
                                    <a href="{{ $guaranty->link }}" class="text-black" title="گارانتی {{ $guaranty->name }}">
                                        {{ $guaranty->name }}
                                    </a>
                                </h4>
                                <div class="">
                                    <div>
                                        <i class="it it-website mr-1"></i>
                                        <a href="{{ $guaranty->website }}" target="_blank" rel="nofollow noopener" class="text-secondary">
                                            {{ $guaranty->host_name }}
                                        </a>
                                    </div>
                                    <div class="row no-gutters">
                                        <div>
                                            <span class="text-sm mr-1 g-s-l">امتیاز کاربران:</span>
                                            @component('layouts.components.stars', ['value' => $guaranty->users_score_average, 'total' => $guaranty->users_score_count])
                                            @endcomponent
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- pagination --}}
            <div class="mb-4 num-fa bg-white rounded shadow-sm pagin">
                <div class="row">
                    <div class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-2 col-sm-none col-tm-none col-none">
                        <div class="pagin-total">
                            <span class="font-weight-bold text-primary mr-1">{{ $guaranties->total() }}</span>
                            <span>گارانتی</span>
                        </div>
                    </div>
                    <div class="col-xx-8 col-el-8 col-xl-8 col-lg-7 col-md-7 col-sm-12 col-tm-12 col-12">
                        <div class="pagin-nav">
                            {{ $guaranties->onEachSide(1)->appends(['sort' => $sort, 'q' => $q])->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                    <div class="col-xx-2 col-el-2 col-xl-2 col-lg-3 col-md-3 col-sm-none col-tm-none col-none">
                        @if ($guaranties->lastPage() > 1)
                            <form method="get" action="{{ route('site.guaranties') }}" class="pagin-goto form-inline">
                                @if ($q)
                                    <input type="hidden" name="q" value="{{ $q }}" />
                                @endif
                                <input type="hidden" name="sort" value="{{ $sort }}" />
                                <input type="text" name="page" class="form-control" value="{{ $guaranties->currentPage() }}" />
                                <button type="submit" class="btn btn-primary btn-sm">برو به صفحه</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <h3 class="box-title mt-5">
            اتحادیه های صنف مرتبط با محصولات بازار آی تی جهت استعلام مجوز خدمات پس از فروش
        </h3>

        <div class="row senf dsc">

            <div class="mb-4 col-xx-4 col-el-4 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-im-12 col-12">
                <a href="https://www.itunion.ir/" target="_blank" rel="nofollow noopener">
                    <div class="shadow-sm bg-white rounded p-3">
                        <div class="senf-img float-left p-2 shadow-sm mr-2 rounded">
                            <picture>
                                <img src="{{ asset('images/logo-itunion.png') }}" alt="اتحادیه صنف فناوران و رایانه"
                                     width="61" height="61"/>
                            </picture>
                        </div>
                        <div class="senf-desc font-weight-bold">
                            <h6>اتحادیه صنف فناوران رایانه تهران</h6>
                            <div class="num-fa"><i class="it it-phone mr-1"></i>41015</div>
                            <div><i class="it it-website mr-1"></i>itunion.ir</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="mb-4 col-xx-4 col-el-4 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-im-12 col-12">
                <a href="http://ttu.ir/" target="_blank" rel="nofollow noopener">
                    <div class="shadow-sm bg-white rounded p-3">
                        <div class="senf-img float-left p-2 shadow-sm mr-2 rounded">
                            <picture>
                                <img src="{{ asset('images/logo-ttu.png') }}" alt="اتحادیه صنف موبایل لوازم مخابراتی و ارتباطی"
                                     width="61" height="61"/>
                            </picture>
                        </div>
                        <div class="senf-desc font-weight-bold">
                            <h6>اتحادیه صنف دستگاه های مخابراتی و ارتباطی</h6>
                            <div class="num-fa"><i class="it it-phone mr-1"></i>66763035</div>
                            <div><i class="it it-website mr-1"></i>ttu.ir</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="mb-4 col-xx-4 col-el-4 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-im-12 col-12">
                <a href="https://irangs.ir/Home/licenseConfirmation" target="_blank" rel="nofollow noopener">
                    <div class="shadow-sm bg-white rounded p-3">
                        <div class="senf-img float-left p-2 shadow-sm mr-2 rounded">
                            <picture>
                                <img src="{{ asset('images/logo-guaranty-query.png') }}" alt="سامانه جامع گارانتی"
                                     width="61" height="61"/>
                            </picture>
                        </div>
                        <div class="senf-desc font-weight-bold">
                            <h6>سامانه جامع گارانتی</h6>
                            <div class="num-fa"><i class="it it-phone mr-1"></i>654654654</div>
                            <div><i class="it it-website mr-1"></i>irangs.ir</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

    </div>


@endsection
{{--
@section('content')
    <div class="container-fluid">
        <h1 class="page-title">{{ $page->name }}</h1>

        <div>
            {!! $page->description !!}
        </div>

        <hr />

        <site-guaranty-list
            :init-data="{{ json_encode($guaranties) }}">
        </site-guaranty-list>
    </div>
@endsection
--}}
