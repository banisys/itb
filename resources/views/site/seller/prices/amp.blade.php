@extends('layouts.amp')

@section('content')
    @component('layouts.components.breadcrumb', ['modules' => $modules])@endcomponent
    <h3>{{ $page->title }}</h3>
    <div class="box information">
        <div class="text-center">
            <a href="{{ route('site.seller.amp', ['seller_alias' => $seller->alias]) }}">
                @if($seller->logo)

                    <amp-img src="{{ $seller->logo->url['small'] }}"
                             width="164"
                             height="150"
                             layout="fixed"
                             title="{{ $seller->logo->title }}"
                             alt="{{ $seller->logo->alt }}">
                    </amp-img>

                @else

                @endif
            </a>
            <div>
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
        </div>

        <hr/>

        <div class="row">
            <div class="col-5 col-tm-12">
                <i class="it it-globe float-right ml-1 text-info"></i>@lang('Website')
            </div>
            <div class="col-7 col-tm-12">
                <a href="{{ $seller->website }}" rel="nofollow noopener" target="_blank">
                    <span dir="ltr">{{ $seller->website }}</span>
                </a>
            </div>

            <div class="col-5 col-tm-12">
                <i class="it it-call float-right ml-1 text-info"></i>@lang('TEL')</div>
            <div class="col-7 col-tm-12">
                <a href="tel:{{ $seller->pre_tel . $seller->tel }}">
                    {{ $seller->pre_tel . $seller->tel }}
                </a>
            </div>
        </div>
    </div>

    @foreach($seller_prices_categories as $cat)
        @foreach ($cat->brands as $brand)
            <h3>
                <a href="{{ route('site.category.brand.products.amp', ['category_id' => $cat->id, 'brand_id' => $brand->id]) }}">
                    {{ $cat->name }} {{ $brand->page_title }}
                </a>
            </h3>
            <div class="box">
                @component('site.seller.components.amp.prices', ['products' => $brand->products])
                @endcomponent
            </div>
        @endforeach
    @endforeach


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

    {{-- last products carousel --}}
    @if (count($news))
        <div id="last-products" class="products-carousel">
            <h3>@lang(__('Newest Products'))</h3>
            <amp-carousel type="carousel" dir="ltr" layout="fixed-height" height="230">
                @foreach($news as $new_product)
                    <div class="carousel-item-box">
                        <a href="{{ $new_product->link }}">
                            <amp-img src="{{ $new_product->url }}"
                                     width="164"
                                     height="150"
                                     layout="fixed"
                                     title="{{ $new_product->title }}"
                                     alt="{{ $new_product->alt }}">
                            </amp-img>
                        </a>
                        <div class="product-name text-center">
                            <a href="{{ $new_product->link }}" class="text-dark">{{ $new_product->caption }}</a>
                        </div>
                    </div>
                @endforeach
            </amp-carousel>
        </div>
    @endif
    {{-- last products carousel --}}

    {{-- bottom-buttons --}}
    <div id="bottom-buttons">
        <a href="{{ route('site.seller.prices.pdf', ['seller_alias' => $seller->alias]) }}"
           style="max-width: 45px;">
            <i class="it it-printer"></i>
            <span>@lang('Print')</span>
        </a>
    </div>
    {{-- bottom-buttons --}}

@endsection
