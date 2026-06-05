@extends('layouts.front')

@section('content')
    {{-- breadcrumb --}}
    @component('layouts.components.breadcrumb', ['modules' => $modules])
    @endcomponent

    <div class="container">
        <div class="row">
            {{-- image --}}
            <div class="mb-4 col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-4 col-sm-12 col-tm-12 col-12">
                <div class="bg-white shadow-sm rounded g-i">
                    @if($image = $guaranty->image)
                        <picture>
                            <source type="image/jpg" srcset="{{ $image->url['small'] }}">
                            <img src="{{ $image->url['small'] }}" title="{{ $guaranty->name }}"
                                 alt="{{ $guaranty->name }}">
                        </picture>
                    @endif
                    <div class="g-n">{{ $guaranty->name }}</div>
                </div>
            </div>

            {{-- info --}}
            <div class="mb-4 col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-8 col-sm-12 col-tm-12 col-12">
                <div class="bg-white shadow-sm rounded g-info">
                    <div class="pt-2 pl-3 pr-3 border-bottom">
                        <h1 class="page-title m-0">{{ $page->title }}</h1>
                    </div>

                    <div class="pb-3 pl-3 pr-3 pt-3">
                        <div class="row">
                            <div class="col-xx-2 col-el-3 col-xl-3 col-lg-3 col-md-3 col-sm-3 col-tm-4 col-4">
                                <i class="it it-store font-weight-bold"></i>
                                نام شرکت:
                            </div>
                            <div class="col-xx-10 col-el-9 col-xl-9 col-lg-9 col-md-9 col-sm-9 col-tm-8 col-8">
                                <span class="text-secondary font-weight-bold">{{ $guaranty->company_name }}</span>
                            </div>
                            <div class="col-xx-2 col-el-3 col-xl-3 col-lg-3 col-md-3 col-sm-3 col-tm-4 col-4">
                                <i class="it it-phone font-weight-bold"></i>
                                تلفن:
                            </div>
                            <div class="col-xx-10 col-el-9 col-xl-9 col-lg-9 col-md-9 col-sm-9 col-tm-8 col-8">
                                <a href="tel:{{ $guaranty->tel }}" rel="nofollow" dir="ltr"
                                   class="en num-fa text-secondary">
                                    {{ $guaranty->tel }}
                                </a>
                            </div>
                            <div class="col-xx-2 col-el-3 col-xl-3 col-lg-3 col-md-3 col-sm-3 col-tm-4 col-4">
                                <i class="it it-fax font-weight-bold"></i>
                                فکس:
                            </div>
                            <div class="col-xx-10 col-el-9 col-xl-9 col-lg-9 col-md-9 col-sm-9 col-tm-8 col-8">
                                <span class="en num-fa text-secondary" dir="ltr">{{ $guaranty->fax }}</span>
                            </div>
                            <div class="col-xx-2 col-el-3 col-xl-3 col-lg-3 col-md-3 col-sm-3 col-tm-4 col-4">
                                <i class="it it-website font-weight-bold"></i>
                                وب سایت:
                            </div>
                            <div class="col-xx-10 col-el-9 col-xl-9 col-lg-9 col-md-9 col-sm-9 col-tm-8 col-8">
                                <a href="{{ $guaranty->website }}" dir="ltr" rel="nofollow noopener" target="_blank"
                                   class="en text-secondary">
                                    {{ $guaranty->website }}
                                </a>
                            </div>
                            <div class="col-xx-2 col-el-3 col-xl-3 col-lg-3 col-md-3 col-sm-3 col-tm-4 col-4">
                                <i class="it it-email font-weight-bold"></i>
                                ایمیل:
                            </div>
                            <div class="col-xx-10 col-el-9 col-xl-9 col-lg-9 col-md-9 col-sm-9 col-tm-8 col-8">
                                <span class="en text-secondary" dir="ltr">{{ $guaranty->email }}</span>
                            </div>
                            <div class="col-xx-2 col-el-3 col-xl-3 col-lg-3 col-md-3 col-sm-3 col-tm-4 col-4">
                                <i class="it it-location font-weight-bold"></i>
                                آدرس:
                            </div>
                            <div class="col-xx-10 col-el-9 col-xl-9 col-lg-9 col-md-9 col-sm-9 col-tm-8 col-8">
                                <div class="g-address text-secondary" title="{{ $guaranty->address }}">
                                    {{ $guaranty->address }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- score --}}
            <score
                    :title="' به گارانتی {{ $guaranty->name }} امتیاز دهید'"
                    :score="{{$guaranty->users_score_average ?: round($guaranty->score, 1) }}"
                    :count="{{$guaranty->users_score_count ?: 1 }}"
                    :percents="{{json_encode($percents)}}"
                    :api-url="'{{$guaranty->link}}'"
                    class="mb-4 col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-12 col-sm-12 col-tm-12 col-12"
            ></score>
        </div>

        {{-- -description --}}
        <div class="dsc">
            <h2 class="box-title">درباره گارانتی {{ $guaranty->name }}</h2>
            <div class="shadow-sm bg-white rounded mb-4 p-3">
                {!! $guaranty->description !!}
            </div>
        </div>


        {{-- prices-list --}}
        @if (count($category_brands))
            <div class="description">
                <h2 class="box-title">
                    کالاهای گارانتی شده توسط {{ $guaranty->name }}
                </h2>

                @component('layouts.components.guaranty-category-brands', ['items' => $category_brands, 'css_class' => 'mb-4'])
                @endcomponent

            </div>
        @endif

        <div class="text-center mb-4">
            <a href="{{ route('site.guaranty.prices',['guaranty_alias' => $guaranty->alias]) }}"
               class="btn btn-primary btn-lg text-truncate" target="_blank" style="max-width: 100%;">
                <i class="it it-list"></i> کالاهای با گارانتی {{ $guaranty->name }}
            </a>
        </div>


        @if ($products->count())
            {{-- products --}}
            @component('layouts.components.simple-products', ['products' => $products,
                'title' => 'جدیدترین کالاهای با گارانتی' . ' ' . $guaranty->name, 'class' => 'mb-4'])
            @endcomponent
        @endif
    </div>
@endsection
{{--
@section('content')
    <div class="container-fluid">
        <h1 class="page-title">@lang('Guaranty') {{ $guaranty->name }}</h1>

        <div class="row">
            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <img src="{{ $guaranty->image->url['small'] }}" width="164" height="150" title="{{ $guaranty->image->title }}" alt="{{ $guaranty->image->alt }}" />
                    </div>
                </div>
            </div>
            <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
                <div class="row">
                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                class="fa fa-fw fa-user text-info"></i>
                        @lang('Name of guaranty company'): </label>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                        {{ $guaranty->company_name }}
                    </div>
                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                class="fa fa-fw fa-phone text-info"></i>
                        @lang('TEL'): </label>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                        <a href="tel:{{ $guaranty->tel }}" rel="nofollow">{{ $guaranty->tel }}</a>
                    </div>
                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                class="fa fa-fw fa-fax text-info"></i>
                        @lang('Fax'): </label>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                        {{ $guaranty->fax }}
                    </div>
                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                class="fa fa-fw fa-globe text-info"></i>
                        @lang('Website'): </label>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                        <a href="{{ $guaranty->website }}" rel="nofollow noopener" target="_blank">{{ $guaranty->website }}</a>
                    </div>
                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                class="fa fa-fw fa-envelope text-info"></i>
                        @lang('Email'): </label>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                        @if (Auth::check())
                            {{ $guaranty->email }}
                        @else
                            <a title="@lang('For viewing email, first login.')" href="{{ route('login') }}">******</a>
                        @endif
                    </div>
                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                class="fa fa-fw fa-map-marker text-info"></i>
                        @lang('Address'): </label>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                        {{ $guaranty->address }}
                    </div>

                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                class="fa fa-fw fa-star text-info"></i>
                        @lang('ITBazar Score'): </label>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                        <div class="score" title="@lang('ITBazar Score'): {{ $guaranty->score }}">
                            @for ($i = 0; $i < (int) $guaranty->score; $i++)
                                <i class="fa fa-star text-warning"></i>
                            @endfor
                            @for ($i = 0; $i < 5 - ((int) $guaranty->score); $i++)
                                <i class="fa fa-star-o text-secondary"></i>
                            @endfor
                        </div>
                    </div>
                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                class="fa fa-fw fa-star text-info"></i>
                        @lang('Users Score'): </label>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                        <my-object-score
                                :vote-state="{{ $voteState }}"
                                :object="{{ json_encode($guaranty) }}"
                                api-url="{{ $guaranty->link }}">
                        </my-object-score>
                    </div>

                </div>
            </div>
        </div>

        <h3 class="part-title">@lang('Full description of :name guaranty', ['name' => $guaranty->name])</h3>
        <div>
            {!! $guaranty->description !!}
        </div>

        <p class="text-center text-truncate"><a href="{{ route('site.guaranty.prices',
            ['guaranty_alias' => $guaranty->alias]) }}"
                                                class="btn btn-lg btn-info text-white" target="_blank"><i
                        class="fa fa-th-list"></i>
                @lang('Price list of products of') {{ $guaranty->name }}</a></p>
    </div>
@endsection
--}}

