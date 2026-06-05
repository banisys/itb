@extends('layouts.front')

@section('content')
    <div class="container-fluid">
        <h1 class="page-title">
            {{ $page->title }}

            {{--
            <a href="{{ route('site.guaranty.prices.pdf', ['guaranty_alias' => $guaranty->alias]) }}"
               target="_blank" class="btn btn-info float-right" title="{{ $page->title }}">
                <i class="fa fa-print"></i>
                @lang('Print price list')
            </a>
            --}}
        </h1>

        @if ($meta && $meta->description_top)
            <div class="description-top mb-5">
                {!! $meta->description_top !!}
            </div>
        @endif

        @foreach($guaranty_prices_categories as $cat)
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
                            <th>@lang('Store')</th>
                            <th>@lang('Duration (Month)')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($brand->products as $product)
                            <tr>
                                <td class="text-left">
                                    <a href="{{ $product->link }}"
                                       target="_blank" rel="{{ $product->minPriceNewOld->robots === 'noindex, follow' ? 'nofollow' : '' }}">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td class="d-xl-table-cell d-none">
                                    {{ \App\Helpers\Helper::diffForHumans($product->minPriceNewOld->updated_at) }}
                                </td>
                                <td>{{ number_format($product->minPriceNewOld->amount) }}</td>
                                <td><a href="{{ $product->minPriceNewOld->user->seller->link }}"
                                       target="_blank">{{ $product->minPriceNewOld->user->seller->store_name  }}</a></td>
                                <td>{{ $product->minPriceNewOld->guaranty_duration > 0 ? $product->minPriceNewOld->guaranty_duration : '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @endforeach

        @endforeach

        @if (!count($guaranty_prices_categories))
            {{-- Articles carousel --}}
            @component('layouts.components.carousel.articles', [
                'id' => 'guaranty-articles',
                'class' => 'part long-caption',
                'title' => __('New Articles'),
                'articles' => isset($articles) ? $articles : [],
                'url' => route('site.json.articles.new')])
            @endcomponent


            {{-- Products carousel --}}
            @component('layouts.components.carousel.products', ['products' => $news,
                'id' => 'product-news', 'class' => 'part', 'title' => __('Newest Products')])
            @endcomponent
        @endif


        @if ($meta && $meta->description_bottom)
            <div class="description-bottom mt-5">
                {!! $meta->description_bottom !!}
            </div>
        @endif

    </div>
@endsection

