@extends('layouts.amp')

@section('content')

    <h1>{{ $page->name }}</h1>


        <div id="description-top">
            <div class="box text-sm-1">
                <div class="hide-more" [class]="moreState">
                    <div class="blur"></div>
                    @if ($page->description)
                        {!! $page->description !!}
                    @else
                        <h3 class="box-title">اولین و بزرگترین بانک اطلاعاتی خدمات پس از فروش و گارانتی های معتبر کالاهای دیجیتال ایران</h3>

                        <p class="text-justify">کاربرگرامی, در بخش گارانتی های معتبر ایران تلاش می گردد که با معرفی گارانتی های برتر بازار آی تی ایران،
                            شما را در انتخاب کالای مورد نیاز خود با گارانتی یاری نمائیم.
                            کارشناسان سایت آی تی بازار , شرکت های گارانتی کننده معرفی شده را براساس دارا بودن مجوز اتحادیه صنف مربوطه، تعداد شعب ارائه
                            خدمات و سطح رضایتمندی کاربران با ذکر 1 تا 5 ستاره امتیاز دهی کرده اند، شما نیز می توانید برای شفاف سازی هر چه بهتر خدمات پس
                            از فروش به شرکت گارانتی مورد علاقه خود امتیاز دهید.
                        </p>

                        <h3 class="box-title">
                            اتحادیه های صنف مرتبط با محصولات بازار آی تی جهت استعلام مجوز خدمات پس از فروش:
                        </h3>

                        <div class="row senf">

                            <div class="mb-4 col-xx-4 col-el-4 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-im-12 col-12">
                                <a href="http://www.itunion.ir/" target="_blank" rel="nofollow noopener">
                                    <div class="shadow-sm bg-white rounded p-3">
                                        <div class="senf-img float-right p-2 shadow-sm ml-2 rounded">
                                            <amp-img src="{{ asset('images/logo-itunion.png') }}" alt="اتحادیه صنف فناوران و رایانه"
                                                 width="61" height="61"/>
                                        </div>
                                        <div class="senf-desc font-weight-bold">
                                            <h6>اتحادیه صنف فناوران رایانه تهران</h6>
                                            <div class="num-fa"><i class="it it-phone ml-1"></i>41015</div>
                                            <div><i class="it it-website ml-1"></i>itunion.ir</div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="mb-4 col-xx-4 col-el-4 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-im-12 col-12">
                                <a href="http://www.eet.ir/" target="_blank" rel="nofollow noopener">
                                    <div class="shadow-sm bg-white rounded p-3">
                                        <div class="senf-img float-right p-2 shadow-sm ml-2 rounded">
                                            <amp-img src="{{ asset('images/logo-eet.png') }}" alt="اتحادیه لوازم برق و الکترونیک"
                                                     width="61" height="61"/>
                                        </div>
                                        <div class="senf-desc font-weight-bold">
                                            <h6>اتحادیه لوازم الکتریک تهران</h6>
                                            <div class="num-fa"><i class="it it-phone ml-1"></i>88831334-5</div>
                                            <div><i class="it it-website ml-1"></i>eet.ir</div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="mb-4 col-xx-4 col-el-4 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-im-12 col-12">
                                <a href="http://ttu.ir/" target="_blank" rel="nofollow noopener">
                                    <div class="shadow-sm bg-white rounded p-3">
                                        <div class="senf-img float-right p-2 shadow-sm ml-2 rounded">
                                            <amp-img src="{{ asset('images/logo-ttu.png') }}" alt="اتحادیه صنف موبایل لوازم مخابراتی و ارتباطی"
                                                     width="61" height="61"/>
                                        </div>
                                        <div class="senf-desc font-weight-bold">
                                            <h6>اتحادیه صنف دستگاه های مخابراتی و ارتباطی</h6>
                                            <div class="num-fa"><i class="it it-phone ml-1"></i>66763035</div>
                                            <div><i class="it it-website ml-1"></i>ttu.ir</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="text-center">
                    <button [hidden]="moreState == 'show-more'" class="btn" on="tap:AMP.setState({moreState: 'show-more'})">
                        <i class="it it-bottom font-weight-bold"></i>
                    </button>

                    <button hidden [hidden]="moreState != 'show-more'" class="btn" on="tap:AMP.setState({moreState: 'hide-more'})">
                        <i class="it it-top font-weight-bold"></i>
                    </button>
                </div>

            </div>
        </div>



    {{-- list --}}
    <div class="guaranties-list">
        @foreach($guaranties as $guaranty)
            <div class="box guaranties-list-item text-right">
                <a href="{{ $guaranty->amp_link }}">
                    <div class="right">
                        <amp-img src="{{ $guaranty->image->url['small'] }}"
                                 width="164"
                                 height="150"
                                 layout="responsive"
                                 title="{{ $guaranty->image->title }}"
                                 alt="{{ $guaranty->image->alt }}">
                        </amp-img>
                    </div>
                    <div class="left">
                        <div class="guaranty-name">{{ __('Guaranty') . ' ' . $guaranty->name }}</div>
                        <div class="score">
                            <div class="key">@lang('ITBazar Score')</div>
                            <div class="value">
                                @for ($i = 0; $i < (int) $guaranty->score; $i++)
                                    <i class="it it-rate text-warning"></i>
                                @endfor
                                @for ($i = 0; $i < 5 - ((int) $guaranty->score); $i++)
                                    <i class="it it-rate text-gray"></i>
                                @endfor
                            </div>
                            <div class="key">{{ $guaranty->users_score_count ? __('Users Score From :n Vote', ['n' => $guaranty->users_score_count]) : __('Users Score') }}</div>
                            <div class="value">
                                @for ($i = 0; $i < (int) $guaranty->users_score_average; $i++)
                                    <i class="it it-rate text-warning"></i>
                                @endfor
                                @for ($i = 0; $i < 5 - ((int) $guaranty->users_score_average); $i++)
                                    <i class="it it-rate text-gray"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    {{-- list --}}


    {{-- pagination --}}
    @if ($guaranties->lastPage() > 1)
        <div class="box num-fa">
            {{ $guaranties->onEachSide(2)->links('pagination::bootstrap-4') }}
        </div>
    @endif
    {{-- pagination --}}

    {{-- bottom-buttons --}}
    <div id="bottom-buttons">

        <form method="get" action="{{ route('site.guaranties.amp') }}" target="_top" class="search-form ml-1">
            <input type="text" class="form-control bg-it bg-it-search" name="q" value="{{ $q }}" placeholder="جستجوی گارانتی"/>
            <button type="submit" class="btn btn-success"><i class="it it-search"></i></button>
        </form>


        <select class="form-control ml-1 mr-1 bg-it bg-it-sort" on="change:AMP.navigateTo(url=event.value)">
            <option
                value="{{ route('site.guaranties.amp', ['sort' => '1']) }}" {{ $sort == '1' ? 'selected="selected"' : '' }}>
                @lang('Guaranty Name - ASC')
            </option>
            <option
                value="{{ route('site.guaranties.amp', ['sort' => '-1']) }}" {{ $sort == '-1' ? 'selected="selected"' : '' }}>
                @lang('Guaranty Name - DESC')
            </option>
            <option
                value="{{ route('site.guaranties.amp', ['sort' => '2']) }}" {{ $sort == '2' ? 'selected="selected"' : '' }}>
                @lang('ITBazar Score - ASC')
            </option>
            <option
                value="{{ route('site.guaranties.amp', ['sort' => '-2']) }}" {{ $sort == '-2' ? 'selected="selected"' : '' }}>
                @lang('ITBazar Score - DESC')
            </option>
        </select>

    </div>
    {{-- bottom-buttons --}}

@endsection

