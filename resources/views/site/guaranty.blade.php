@extends('layouts.front')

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
