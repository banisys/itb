@extends('layouts.amp')

@section('content')

    <h1>{{ $page->name }}</h1>

    @php
        $description_top = $meta && $meta->description_top ? $meta->description_top :
            __('MSG-category-prices-description-page :category :category_price_list :category_link :category_price_list_link',
            ['category' => $category->name, 'category_price_list' => 'لیست قیمت ' . $category->name,
            'category_link' => '<a href="' . $category->amp_link . '">' . $category->name . '</a>',
            'category_price_list_link' => '<a href="' . route('site.category.prices.amp',
            ['category_id' => $category->id, 'category_alias' => $category->alias]) . '">' . 'لیست قیمت ' . $category->name . '</a>']);
    @endphp


    {{-- description-top --}}
    <div id="description-top">
        <div class="box text-sm-1">
            <div class="hide-more" [class]="moreState">
                <div class="blur"></div>
                {!! $description_top !!}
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
    {{-- description-top --}}


    {{-- price-list --}}
    @if ($products->count())
        <div class="box">
            @component('site.category.brand.amp.prices', ['products' => $products])
            @endcomponent
        </div>
    @endif
    {{-- price-list --}}

    {{-- pagination --}}
    @if ($products->lastPage() > 1)
        <div class="box num-fa">
            {{ $products->onEachSide(2)->links('pagination::bootstrap-4') }}
        </div>
    @endif
    {{-- pagination --}}


    {{-- description-bottom --}}
    @if ($meta && $meta->description_bottom)
        <div id="description-bottom">
            <div class="box text-sm-1">
                {!! $meta->description_bottom !!}
            </div>
        </div>
    @endif
    {{-- description-bottom --}}


    {{-- bottom-buttons --}}
    <div id="bottom-buttons">
        <select class="form-control ml-1 bg-it bg-it-filter" on="change:AMP.navigateTo(url=event.value)">
            <option value="{{ route('site.category.prices.amp', ['category_id' => $category->id, 'category_alias' => $category->alias]) }}">
                @lang('Brand Select')
            </option>

            @foreach($brands as $temp_brand)
                <option
                    value="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $temp_brand->id, 'categorybrand_aliases' => $category->alias . $temp_brand->alias]) }}"
                    {{ $temp_brand->id === $brand->id ? 'selected="selected"' : ''}}>
                    {{ $temp_brand->page_title }}
                </option>
            @endforeach
        </select>

        <a href="{{ route('site.category.brand.prices.pdf', ['category_id' => $category->id, 'brand_id' => $brand->id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
           style="max-width: 45px;">
            <i class="it it-printer"></i>
            <span>@lang('Print')</span>
        </a>
    </div>
    {{-- bottom-buttons --}}

@endsection
