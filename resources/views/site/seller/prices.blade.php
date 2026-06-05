@extends('layouts.front')

@section('content')
    <div class="container-fluid">
        <h1 class="page-title">
            {{ $page->title }}
            <a href="{{ route('site.seller.prices.pdf', [$seller->alias]) }}" title="{{ $page->title }}"
               target="_blank" class="btn btn-info float-right">
                <i class="fa fa-print"></i>
                @lang('Print price list')
            </a>
        </h1>


        <div class="row">
            <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
                <div class="row">
                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                class="fa fa-lg fa-globe text-secondary"></i>
                        @lang('Website'): </label>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                        <a href="{{ $seller->website }}" rel="nofollow noopener"
                           target="_blank">{{ $seller->website }}</a>
                    </div>
                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                class="fa fa-lg fa-phone text-secondary"></i>
                        @lang('TEL'): </label>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                        <a href="tel:{{ $seller->pre_tel . $seller->tel }}"
                           rel="nofollow">{{ $seller->pre_tel . $seller->tel }}</a>
                    </div>

                </div>


                @if (!$activeMembershipService && !$activeBannerService)
                    <div class="alert alert-danger">@lang('Dear user, ":store" does not have any contract with itbazar!', ['store' => $seller->store_name])</div>
                @endif


            </div>

            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-3 text-center">
                        @if ($seller->logo)
                            <img src="{{ $seller->logo->url['small'] }}" alt="{{ $seller->logo->title }}"
                                 title="{{ $seller->logo->alt }}"
                                 width="164" height="150"/>
                        @endif
                    </div>
                </div>
            </div>
        </div>


        @foreach($seller_prices_categories as $cat)
            @foreach ($cat->brands as $brand)
                <h2>
                    <a href="{{ route('site.category.brand.products', ['category_id' => $cat->id, 'brand_id' => $brand->id]) }}">
                        {{ $cat->name }} {{ $brand->page_title }}
                    </a>
                </h2>

                <table class="table table-bordered table-sm text-center table-responsive-sm table-prices">
                    <thead>
                    <tr>
                        <th>@lang('Product Name')</th>
                        <th class="d-xl-table-cell d-none">@lang('Updated At')</th>
                        <th>@lang('Price (Rial)')</th>
                        <th>@lang('Guaranty')</th>
                        <th>@lang('Duration (Month)')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($brand->products as $product)
                        <tr>
                            <td class="text-left">
                                <a href="{{ $product->link }}"
                                   target="_blank"
                                   rel="{{ $product->minPriceNewOld->robots === 'noindex, follow' ? 'nofollow' : '' }}">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td class="d-xl-table-cell d-none">
                                {{ \App\Helpers\Helper::diffForHumans($product->minPriceNewOld->updated_at) }}
                            </td>
                            <td>{{ number_format($product->minPriceNewOld->amount) }}</td>
                            <td>
                                @if ($product->minPriceNewOld->guaranty_id)
                                    <a href="{{ route('site.guaranty', ['guaranty_alias' => $product->minPriceNewOld->guaranty->alias]) }}"
                                       target="_blank">{{ $product->minPriceNewOld->guaranty->name  }}</a>
                                @endif
                            </td>
                            <td>{{ $product->minPriceNewOld->guaranty_duration > 0 ? $product->minPriceNewOld->guaranty_duration : '' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            @endforeach

        @endforeach



        {{-- Products carousel --}}
        @component('layouts.components.carousel.products', ['products' => $last_products,
            'id' => 'product-news', 'class' => 'part', 'title' => __('Last products of :name store', ['name' => $seller->store_name])])
        @endcomponent


        {{--Articles carousel
        @component('layouts.components.carousel.articles', [
            'id' => 'guaranty-articles',
            'class' => 'part long-caption',
            'title' => __('New Articles'),
            'articles' => isset($articles) ? $articles : [],
            'url' => route('site.json.articles.new')])
        @endcomponent
        --}}

        {{--Products carousel
        @component('layouts.components.carousel.products', ['products' => $news,
            'id' => 'product-news', 'class' => 'part', 'title' => __('Newest Products')])
        @endcomponent
        --}}

    </div>
@endsection
