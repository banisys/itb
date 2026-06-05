@extends('layouts.front')

@section('content')
    {{-- breadcrumb --}}
    <div class="container">
        @component('layouts.components.breadcrumb', ['items_202110' => $breadcrumb])@endcomponent
    </div>
    {{-- breadcrumb --}}

    {{-- description_top --}}
    <div class="container">


        <div class="dsc">
            @if ($meta && !request()->query('page'))
                {!! $meta->description_top !!}
            @endif
        </div>

    </div>
    {{-- description_top --}}



    {{-- top banners - BT710 (A) --}}
    @if ($modules['position-14']->count())
        <div class="container">
            <div id="banners-position-14" class="mt-4">
                <banner api-url="{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}"
                        position="position-14"></banner>
            </div>

            {{--
            @component('layouts.components.banners', ['modules' => $modules, 'position' => 'position-14', 'css_class' => 'mb-4'])
            @endcomponent
            --}}
        </div>
    @endif
    {{-- top banners - BT710 (A) --}}

    {{-- it-takhfif --}}
    @component('layouts.components.it-takhfif', ['items' => $it_takhfif_banners, 'css_class' => 'mt-4 mb-4'])
    @endcomponent
    {{-- it-takhfif --}}

    {{-- brands --}}
    @component('layouts.components.brands', $brands_component_data)
    @endcomponent
    {{-- brands --}}


    {{-- products-list --}}
    <div class="container mt-5">


        <h1 class="page-title d-inline-block">{{ $page->title }}</h1>
        <div class="span-date-box d-inline-block">
            <i class="it it-time text-secondary"></i>
            <span class="text-secondary ml-1"> {{ $page->jalaliDate }} </span>
        </div>


        <div id="products-list">
            {{-- search && sort --}}
            <div class="my-2">
                <form method="get"
                      action="{{ $current_url }}"
                      class="">
                    <div class="row">

                        <div class="{{ isset($category->parent_id) ? 'col-xx-4 col-el-5 col-xl-5' : 'col-xx-3 col-el-5 col-xl-5' }} col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12 mb-2">
                            <label class="mr-1" style="margin-top: 6px">مرتب سازی:</label>
                            @if (isset($category->parent_id))
                                <a href="{{ $current_url }}?sort=1&q={{ $q }}"
                                   class="btn {{ $sort === 1 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm mr-1"
                                   rel="noopener nofollow"
                                >ارزان ترین</a>
                                <a href="{{ $current_url }}?sort=-1&q={{ $q }}"
                                   class="btn {{ $sort === -1 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm mr-1"
                                   rel="noopener nofollow"
                                >گران ترین</a>
                            @endif
                            <a href="{{ $current_url }}?sort=-2&q={{ $q }}"
                               class="btn {{ $sort === -2 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm mr-1"
                               rel="noopener nofollow"
                            >آخرین بروز رسانی</a>
                            <a href="{{ $current_url }}?sort=-3&q={{ $q }}"
                               rel="noopener nofollow"
                               class="btn {{ $sort === -3 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm">تعداد
                                فروشگاه</a>
                        </div>
{{--                        <div class="{{ isset($category->parent_id) ? 'col-xx-8 col-el-7 col-xl-7 col-lg-12 col-md-12 col-sm-12' : 'col-xx-9 col-el-4 col-xl-5 col-lg-9 col-md-8 col-sm-7' }} col-tm-12 col-12 mb-2">--}}
{{--                            <div class="form-group-search">--}}
{{--                                <input type="text" name="q" class="form-control shadow-sm num-fa" value="{{ $q }}"--}}
{{--                                       autocomplete="off" style="font-size: 16px"--}}
{{--                                       placeholder=" جستجو در بین {{ $products->total() }} {{ isset($category->parent_id) ? $category->name . (isset($brand) ? ' ' . $brand->page_title : '') : ' کالا' }}"/>--}}
{{--                                <button type="submit">--}}
{{--                                    <i class="btn it it-search text-lg text-primary" title="جستجو"></i>--}}
{{--                                </button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        {{--
                        <div class="{{ isset($category->parent_id) ? 'col-xx-3 col-el-3 col-xl-2 col-lg-3 col-md-4 col-sm-5 col-tm-12 col-12 mb-2' : 'col-none' }}">
                             @if ($category->parent_id)
                                @if (isset($brand))
                                    <a href="{{ route('site.category.brand.prices', ['category_id' => $category->id, 'brand_id' => $brand->id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
                                       target="_blank" class="btn btn-primary btn-block text-truncate"
                                       title="@lang('Price List') {{ $category->name }} {{ $brand->name }}">
                                        <i class="fa fa-th-list"></i>
                                        @lang('Price List') {{ $category->name }} {{ $brand->name }}
                                    </a>
                                @else
                                    <a href="{{ route('site.category.prices', ['category_id' => $category->id, 'category_alias' => $category->alias]) }}"
                                       target="_blank" class="btn btn-primary btn-block text-truncate"
                                       title="@lang('Price List') {{ $category->name }}">
                                        <i class="fa fa-th-list"></i>
                                        @lang('Price List') {{ $category->name }}
                                    </a>
                                @endif
                            @endif
                        </div>
                        --}}
                    </div>
                </form>

                @if ($q)
                    <p class="alert alert-info">نتیجه ی جستجو برای عبارت
                        <span>"{{ $q }}"</span>:
                        <span class="en num-fa" dir="ltr">{{ $products->total() }}</span>
                        {{ isset($category->parent_id) ? $category->name . (isset($brand) ? ' ' . $brand->page_title : '') : ' کالا' }}
                    </p>
                @endif
            </div>
            {{-- search && sort --}}


            @php
                $modules_position_12_count = $modules['position-12']->count();
                $index = 4;
            @endphp

            {{-- list --}}
            @if ($modules_position_12_count > 0)
                <div class="row no-gutters mb-3 row-with-banner">
                    <div class="col">
                        <div class="bg-white shadow-sm bordered">
                            <div class="row no-gutters product-list">
                                @foreach($products as $product)
                                    @if ($loop->index < 4)
                                        @component('layouts.components.product.thumb', ['product' => $product])
                                        @endcomponent
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col col-product-banner-box">
                        {{-- banners --}}
                        <div id="banners-position-12">
                            <banner api-url="{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}"
                                    position="position-12"></banner>
                        </div>
                        {{-- banners --}}
                    </div>
                </div>
                @if ($modules_position_12_count > 2)
                    <div class="row no-gutters mb-3 row-with-banner">
                        <div class="col">
                            <div class="bg-white shadow-sm bordered">
                                <div class="row no-gutters product-list">
                                    @foreach($products as $product)
                                        @if ($loop->index > 5 && $loop->index < 10)
                                            @component('layouts.components.product.thumb', ['product' => $product])
                                            @endcomponent
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col col-product-banner-box">
                            {{-- banners --}}
                            <div id="banners-position-12-1">
                                <banner api-url="{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}"
                                        position="position-12"></banner>
                            </div>
                            {{-- banners --}}
                        </div>
                    </div>
                    @php
                        $index = 10;
                    @endphp
                @endif
                <div class="mb-4 bg-white shadow-sm bordered row-3">
                    <div class="row no-gutters product-list">
                        @foreach($products as $product)
                            @if ($loop->index > $index)
                                @component('layouts.components.product.thumb', ['product' => $product])
                                @endcomponent
                            @endif
                        @endforeach
                    </div>
                </div>
            @else
                <div class="bg-white shadow-sm bordered row-3 mb-4">
                    <div class="row no-gutters product-list">
                        @foreach($products as $product)
                            @component('layouts.components.product.thumb', ['product' => $product])
                            @endcomponent
                        @endforeach
                    </div>
                </div>
            @endif






            {{--
            <div class="bg-white shadow-sm bordered row-2">
                <div class="row no-gutters product-list">
                    @foreach($products as $product)
                        @if ($loop->index >= 5 && $loop->index < 10)
                            @component('layouts.components.product.thumb', ['product' => $product])
                            @endcomponent
                        @endif
                    @endforeach
                </div>
            </div>
            --}}
            {{--


            <div class="mb-4 bg-white shadow-sm bordered row-3">
                <div class="row no-gutters product-list">
                    @foreach($products as $product)
                        @if ($loop->index >= 5)
                            @component('layouts.components.product.thumb', ['product' => $product])
                            @endcomponent
                        @endif
                    @endforeach
                </div>
            </div>
            {{-- list --}}


            {{-- pagination --}}
            @if ($products->count())
                <div class="mb-4 num-fa bg-white rounded shadow-sm pagin justify-content-between">
                    <div class="row justify-content-between">
                        <div class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-2 col-sm-none col-tm-none col-none">
                            <div class="pagin-total">
                                <span class="font-weight-bold text-primary mr-1">{{ $products->total() }}</span>
                                <span>{{ isset($category->parent_id) ? $category->name . (isset($brand) ? ' ' . $brand->page_title : '') : ' کالا' }}</span>
                            </div>
                        </div>
                        <div class="col-xx-8 col-el-8 col-xl-8 col-lg-7 col-md-7 col-sm-12 col-tm-12 col-12">
                            <div class="pagin-nav">
                                {{ $products->onEachSide(1)->appends(['sort' => $sort, 'q' => $q])->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                        <div class="col-xx-2 col-el-2 col-xl-2 col-lg-3 col-md-3 col-sm-none col-tm-none col-none">
                            @if ($products->lastPage() > 1)
                                <form method="get"
                                      action="{{ $current_url }}"
                                      class="pagin-goto form-inline">
                                    @if ($q)
                                        <input type="hidden" name="q" value="{{ $q }}"/>
                                    @endif
                                    <input type="hidden" name="sort" value="{{ $sort }}"/>
                                    <input type="text" name="page" class="form-control"
                                           value="{{ $products->currentPage() }}"/>
                                    <button type="submit" class="btn btn-primary btn-sm">برو به صفحه</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
            {{-- pagination --}}
        </div>
    </div>
    {{-- products-list --}}


    {{-- faqs --}}
    @if (count($category->faqs))
        <div class="container mt-5">
            <div class="bg-white shadow-sm rounded p-4 mb-3">
                <h3 class="product-box-title text-danger">
                    <i class="it it-cart-2 mr-1"></i>پرسش های متداول
                    <span class="text-secondary">{{ $category->name }}</span>
                </h3>
                <category-faqs :faqs="{{ json_encode($category->faqs) }}"></category-faqs>
            </div>
        </div>
    @endif
    {{-- faqs --}}

    {{-- description_bottom --}}
    @if ($meta && $meta->description_bottom && !request()->query('page'))
        <div class="container mt-5">
            <div class="dsc">
                {!! $meta->description_bottom !!}
            </div>
        </div>
    @endif
    {{-- description_bottom --}}

    {{-- bottom banners - BB710 (F) --}}
    @if ($modules['position-19']->count())
        <div class="container">
            <div id="banners-position-19" class="mt-5">
                <banner api-url="{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}"
                        position="position-19"></banner>
            </div>

            {{--
            @component('layouts.components.banners', ['modules' => $modules, 'position' => 'position-14', 'css_class' => 'mb-4'])
            @endcomponent
            --}}
        </div>
    @endif
    {{-- bottom banners - BB710 (F) --}}


    {{-- new_products --}}
    {{--top_products['id' => 'top', 'label' => 'پر فروش ترین های' . ' ' . $category->name . (isset($brand) ? ' ' . $brand->page_title : ''),
    'products' => $top_products, 'heading' => 'h3']--}}
    <div class="container">
        @if (isset($new_products))
            @component('layouts.components.top-new-products', [
                'css_class' => 'mt-5',
                'tabsData' => [
                    [
                        'id' => 'new',
                        'label' => (isset($brand) ? 'جدید ترین ' . $category->name . ' های ' . $brand->page_title : ' جدید ترین ' . $category->name . ' های ') . ' ' .\Carbon\Carbon::now()->format('Y'),
                        'products' => $new_products,
                    ],
                ],
            ])
            @endcomponent
        @endif
    </div>
    {{-- top_products && new_products --}}

    {{-- related-ads --
    @if(isset($related_ads['ads']) && count($related_ads['ads']))
        <div class="container">
            @component('layouts.components.related-ads', [
                'relatedAds' => $related_ads['ads'],
                'relatedAdsCount' => $related_ads['relatedAdsCount'],
                'relatedAdsLink' => $related_ads['relatedAdsLink'],
                'linkTitle' => $related_ads['linkTitle'],
            ])@endcomponent
        </div>
    @endif
    {{-- related-ads --}}

    {{--related-articles
    @if ($category->parent)
        <div class="container">
            <div id="related-articles">
                <related-articles
                        parent-category-name="{{ $category->parent->name }}"
                        category-name="{{ $category->name }}"
                        title="{{ 'مقالات مرتبط با' . ' ' . $category->name . (isset($brand) ? ' ' . $brand->page_title : '') }}">
                </related-articles>
            </div>
        </div>
    @endif
    --}}

@endsection