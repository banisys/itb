@extends('layouts.amp')

@section('content')

    <h1>{{ $page->name }}</h1>

    @if ($meta && $meta->description_top)
        <div id="description-top">
            <div class="box text-sm-1">
                <div class="hide-more" [class]="moreState">
                    <div class="blur"></div>
                    {!! $meta->description_top !!}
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
    @endif

    <div class="box text-center">
        <a href="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
           class="btn btn-info">
            <i class="it it-categories float-right ml-1"></i>
            @lang('Price List') {{ $category->name }} {{ $brand->name }}
        </a>
    </div>


    @if (count($modules['position-14']))
        @component('site.banner', ['endPoint' => route('site.category.products.json-banners', ['category_id' => $category->id]) . '?pos=position-14', 'width' => 810, 'height' => 120])
        @endcomponent
    @endif


    @if ($products->count())
        <div class="products-list">
            @foreach($products as $product)
                <div class="box products-list-item text-right">
                    <a href="{{ $product->amp_link }}">
                        <div class="right">
                            @if($product->image)
                                <amp-img src="{{ $product->image->url['small'] }}"
                                         width="164"
                                         height="150"
                                         layout="responsive"
                                         title="{{ $product->image->title }}"
                                         alt="{{ $product->image->alt }}">
                                </amp-img>
                            @endif
                        </div>
                        <div class="left">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-title text-secondary">{{ $product->title }}</div>
                            <div class="prices">
                                @if ($product->minPrice)
                                    <div>
                                        <span class="text-secondary">@lang('Price from')</span>
                                        <span
                                            class="text-green num-fa font-weight-bold font-size-120 ml-1 mr-1">{{ number_format((int) ($product->minPrice->amount / 10)) }}</span>
                                        <span class="text-secondary">@lang('Tooman')</span>
                                    </div>
                                    @if ($product->prices_online_count)
                                        <div
                                            class="text-secondary num-fa">{{ __('From :count Stores', ['count' => $product->prices_online_count]) }}</div>
                                    @else
                                        @if ($product->prices_offline_count)
                                            <div
                                                class="text-secondary num-fa">{{ __('From :count Stores', ['count' => $product->prices_offline_count]) }}</div>
                                        @endif
                                    @endif
                                @else
                                    <span class="text-danger">@lang('Not Exists')</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>

                @if ($loop->index === (int) ($products->count() / 4) - 1)
                    @if (count($modules['position-15']))
                        @component('site.banner', ['endPoint' => route('site.category.products.json-banners', ['category_id' => $category->id]) . '?pos=position-15', 'width' => 400, 'height' => 120])
                        @endcomponent
                    @endif
                @endif

                @if($loop->index === (int) ($products->count() / 2) - 1)
                    @if (count($modules['position-12']))
                        @component('site.banner', ['endPoint' => route('site.category.products.json-banners', ['category_id' => $category->id]) . '?pos=position-12', 'width' => 240, 'height' => 120])
                        @endcomponent
                    @endif
                @endif
            @endforeach
        </div>
    @endif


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

        <select class="form-control bg-it bg-it-filter" on="change:AMP.navigateTo(url=event.value)">
            <option value="{{ $category->amp_link }}">@lang('Brand Select')</option>

            @foreach($brands as $temp_brand)
                <option
                    value="{{ $temp_brand->amp_link }}" {{ $temp_brand->id === $brand->id ? 'selected="selected"' : ''}}>{{ $temp_brand->page_title }}</option>
            @endforeach
        </select>

        <select class="form-control ml-1 mr-1 bg-it bg-it-sort" on="change:AMP.navigateTo(url=event.value)">
            <option
                value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-1']) }}" {{ $sort == '-1' ? 'selected="selected"' : '' }}>
                @lang('Updated At')
            </option>
            <option
                value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-2']) }}" {{ $sort == '-2' ? 'selected="selected"' : '' }}>
                @lang('Newest')
            </option>
            <option
                value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '3']) }}" {{ $sort == '3' ? 'selected="selected"' : '' }}>
                @lang('Letters')
            </option>
            <option
                value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-4']) }}" {{ $sort == '-4' ? 'selected="selected"' : '' }}>
                @lang('Favorites')
            </option>
        </select>

        <a href="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
           style="max-width: 45px;">
            <i class="it it-categories"></i>
            <span>@lang('Price')</span>
        </a>
    </div>
    {{-- bottom-buttons --}}


@endsection

