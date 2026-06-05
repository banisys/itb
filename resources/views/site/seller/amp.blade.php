@extends('layouts.amp')

@section('content')
    <div class="title-with-buttons">
        <h1>{{ $page->name }}</h1>

        @if($seller->website)
            <a href="{{ $seller->website }}" class="btn btn-sm btn-success mt-1"
               title="{{ __('Website') . ' ' . $seller->store_name }}"
               rel="nofollow noopener" data-toggle="tooltip" target="_blank">
                <i class="it it-globe"></i>
            </a>
        @endif
        @if($seller->tel)
            <a class="btn btn-sm btn-orange mr-1 mt-1" href="tel:{{ $seller->pre_tel . $seller->tel }}"
               title="{{ __('Contact with') . ' ' . $seller->store_name }}">
                <i class="it it-call"></i>
            </a>
        @endif
    </div>

    @component('site.seller.components.amp.detail', ['seller' => $seller, 'full' => true])
    @endcomponent

    @if ($activeMembershipService)
        <div class="box text-center">
            <a href="{{ route('site.seller.prices.amp', [$seller->alias]) }}" class="btn btn-info text-white"
               target="_blank">
                @lang('Price list of products of') {{ $seller->store_name }}
            </a>
        </div>
    @endif

    {{-- last products carousel --}}
    @if (count($last_products))
        <div id="last-products" class="products-carousel">
            <h3>@lang('Last products of :name store', ['name' => $seller->store_name])</h3>

            <amp-carousel type="carousel" dir="ltr" layout="fixed-height" height="230">
                @foreach($last_products as $last_product)
                    <div class="carousel-item-box">
                        <a href="{{ $last_product->amp_link }}">
                            <amp-img src="{{ $last_product->url }}"
                                     width="164"
                                     height="150"
                                     layout="fixed"
                                     title="{{ $last_product->title }}"
                                     alt="{{ $last_product->alt }}">
                            </amp-img>
                        </a>
                        <div class="product-name text-center">
                            <a href="{{ $last_product->amp_link }}" class="text-dark">{{ $last_product->caption }}</a>
                        </div>
                    </div>
                @endforeach
            </amp-carousel>
        </div>
    @endif
    {{-- last products carousel --}}

    {{-- bottom-buttons --}}
    <div id="bottom-buttons">
        @if ($activeMembershipService)
            <a href="{{ route('site.seller.prices.amp', ['seller_alias' => $seller->alias]) }}">
                <i class="it it-categories"></i>
                <span>@lang('Price List')</span>
            </a>
        @endif

        @if ($seller->website)
            <a href="{{ $seller->website }}" rel="nofollow noopener" target="_blank">
                <i class="it it-globe"></i>
                <span>@lang('Website')</span>
            </a>
        @endif

        @if ($seller->tel)
            <a href="tel:{{ $seller->tel }}" rel="nofollow">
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
