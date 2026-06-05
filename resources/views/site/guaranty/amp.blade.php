@extends('layouts.amp')

@section('content')
    <div class="title-with-buttons">
        <h1>{{ $page->name }}</h1>

        @if($guaranty->website)
            <a href="{{ $guaranty->website }}" class="btn btn-sm btn-success mt-1"
               title="{{ __('Website') . ' ' . $guaranty->name }}"
               rel="nofollow noopener" data-toggle="tooltip" target="_blank">
                <i class="it it-globe"></i>
            </a>
        @endif
        @if($guaranty->tel)
            <a class="btn btn-sm btn-orange mr-1 mt-1" href="tel:{{ $guaranty->tel }}"
               title="{{ __('Contact with') . ' ' . $guaranty->name }}">
                <i class="it it-call"></i>
            </a>
        @endif
    </div>

    <div class="box">
        <div class="text-center">
            @if($image = $guaranty->image)
                <amp-img src="{{ $image->url['small'] }}"
                         width="164"
                         height="150"
                         layout="fixed"
                         title="{{ $image->title }}"
                         alt="{{ $image->alt }}">
                </amp-img>
            @endif
        </div>

        <hr/>

        <div class="row information">
            <div class="col-5 col-tm-12">
                <i class="it it-account float-right ml-1 text-info"></i>@lang('Name of company')
            </div>
            <div class="col-7 col-tm-12">{{ $guaranty->company_name }}</div>

            <div class="col-5 col-tm-12">
                <i class="it it-call float-right ml-1 text-info"></i>@lang('TEL')
            </div>
            <div class="col-7 col-tm-12">
                <a href="tel:{{ $guaranty->tel }}" rel="nofollow">{{ $guaranty->tel }}</a>
            </div>

            <div class="col-5 col-tm-12">
                <i class="it it-fax float-right ml-1 text-info"></i>@lang('Fax')
            </div>
            <div class="col-7 col-tm-12">{{ $guaranty->fax }}</div>

            <div class="col-5 col-tm-12">
                <i class="it it-globe float-right ml-1 text-info"></i>@lang('Website')
            </div>
            <div class="col-7 col-tm-12 text-truncate">
                <a href="{{ $guaranty->website }}" rel="nofollow noopener" target="_blank" dir="ltr">{{ $guaranty->website }}</a>
            </div>

            <div class="col-5 col-tm-12">
                <i class="it it-email float-right ml-1 text-info"></i>@lang('Email')</div>
            <div class="col-7 col-tm-12">
                @if (\Illuminate\Support\Facades\Auth::check())
                    {{ $guaranty->email }}
                @else
                    <a href="{{ route('login') }}">@lang('For viewing email, first login.')</a>
                @endif
            </div>

            <div class="col-5 col-tm-12">
                <i class="it it-location float-right ml-1 text-info"></i>@lang('Address')</div>
            <div class="col-7 col-tm-12">
                {{ $guaranty->address }}
            </div>

            <div class="col-5 col-tm-12">
                <i class="it it-rate float-right ml-1 text-info"></i>@lang('ITBazar Score')</div>
            <div class="col-7 col-tm-12">
                @for ($i = 0; $i < (int) $guaranty->score; $i++)
                    <i class="it it-rate text-warning"></i>
                @endfor
                @for ($i = 0; $i < 5 - ((int) $guaranty->score); $i++)
                    <i class="it it-rate text-gray"></i>
                @endfor
            </div>

            <div class="col-5 col-tm-12">
                <i class="it it-rate float-right ml-1 text-info"></i>@lang('Users Score From :n Vote', ['n' => $guaranty->users_score_count])
            </div>
            <div class="col-7 col-tm-12">
                @for ($i = 0; $i < (int) $guaranty->users_score_average; $i++)
                    <i class="it it-rate text-warning"></i>
                @endfor
                @for ($i = 0; $i < 5 - ((int) $guaranty->users_score_average); $i++)
                    <i class="it it-rate text-gray"></i>
                @endfor
            </div>

        </div>

    </div>


    <h3>@lang('About :name guaranty', ['name' => $guaranty->name])</h3>
    <div class="box text-justify">
        {!! $guaranty->description !!}
    </div>

    {{--
    @if (count($category_brands))
        <h3 class="box-title">
            محصولات گارانتی شده توسط {{ $guaranty->name }}
        </h3>
        <div class="box">
            @component('layouts.components.guaranty-category-brands', ['items' => $category_brands, 'css_class' => 'mb-4'])
            @endcomponent
        </div>
    @endif
    --}}

    <div class="box text-center">
        <a href="{{ route('site.guaranty.prices.amp', ['guaranty_alias' => $guaranty->alias]) }}"
           class="btn btn-info text-white"><i
                class="it it-categories float-right ml-1"></i>
            @lang('Price list of products of') {{ $guaranty->name }}</a>
    </div>


    {{-- bottom-buttons --}}
    <div id="bottom-buttons">
        <a href="{{ route('site.guaranty.prices.amp', ['guaranty_alias' => $guaranty->alias]) }}">
            <i class="it it-categories"></i>
            <span>@lang('Price List')</span>
        </a>

        @if ($guaranty->website)
            <a href="{{ $guaranty->website }}" rel="nofollow noopener" target="_blank">
                <i class="it it-globe"></i>
                <span>@lang('Website')</span>
            </a>
        @else
            <div>
                <i class="it it-globe text-secondary"></i>
                <span class="text-secondary">@lang('Website')</span>
            </div>
        @endif

        @if ($guaranty->tel)
            <a href="tel:{{ $guaranty->tel }}" rel="nofollow">
                <i class="it it-call"></i>
                <span>@lang('Contact')</span>
            </a>
        @else
            <div>
                <i class="it it-call text-secondary"></i>
                <span class="text-secondary">@lang('Contact')</span>
            </div>
        @endif
    </div>
    {{-- bottom-buttons --}}
@endsection
