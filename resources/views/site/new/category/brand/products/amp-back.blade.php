@extends('layouts.amp')


@section('content')
    <div class="container">
        {{-- breadcrumb --}}
        <div class="mt-2">
        @component('layouts.components.breadcrumb', ['modules' => $modules])@endcomponent
        </div>
        {{-- breadcrumb --}}

        <h1 class="pr-2 pl-2">{{ $page->name }}</h1>
        {{-- top banners - BT710 (A) --}}
        @if ($modules['position-14']->count())
            @component('site.banner', ['endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-14'])),
                'width' => 710, 'height' => 140, 'type' => $modules['position-14'][0]->bannerService ? $modules['position-14'][0]->bannerService->data['image']->type : ''])
            @endcomponent
        @endif
        {{-- top banners - BT710 (A) --}}

        {{-- wonder-suggestions --}}
        @component('layouts.components.wonder-suggestions', ['modules' => $modules, 'css_class' => 'mt-4'])
        @endcomponent
        {{-- wonder-suggestions --}}

        {{-- it-takhfif --}}
{{--        @component('layouts.components.it-takhfif', ['items' => $it_takhfif_banners, 'css_class' => 'mt-4 mb-4'])--}}
{{--        @endcomponent--}}
        @if (count($modules['position-12']))
            @component('site.banner', ['endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-12'])),
                'width' => 710, 'height' => 140, 'type' => $modules['position-12'][0]->bannerService ? $modules['position-12'][0]->bannerService->data['image']->type : ''])
            @endcomponent
        @endif
        {{-- it-takhfif --}}

    @if ($brands_component_data['brands']->count() > 0)
        <div class="mb-4">
            @if($category->children()->where('status', 'p')->count())
                <span class="mb-2 h6 d-block">زیر دسته های {{ $category->name }}</span>
                @php
                    foreach($category->children()->where('status', 'p')->get() as $subcategory) {
                        $subcategories[] = [
                            'name' => $subcategory->name,
                            'url' => route('site.category.products', ['category_id' => $subcategory->id]),
                        ];
                    }
                @endphp
                <div>
                    <div class="subcategory-shortcut d-flex mb-3 text-nowrap overflow-auto pb-2">
                        @foreach($subcategories as $sub)
                            <a  href="{{$sub['url']}}" class="px-2 py-1 bg-white rounded">
                                {{ $sub['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
            <h2 class="box-title num-fa pr-2 pl-2">
                {{ $brands_component_data['title'] }}
            </h2>
            <div class="bg-white p-3 rounded shadow-sm">
                <div class="hide-more" [class]="moreBrandState ? moreBrandState : 'hide-more'">
                    <div class="blur"></div>
                    <div class="mb-3 num-fa" style="font-size: 0.9rem">
                        {!! $brands_component_data['description'] !!}
                    </div>
                    <div class="category-brands-list mt-2" id="test">
                        <div class="row no-gutters m-0">
                            @foreach ($brands_component_data['brands'] as $bra)
                                @if ($bra->prices_count)
                                    <div class="col-xx-1 col-el-1 col-xl-1 col-lg-1 col-md-2 col-sm-3 col-tm-4 col-4 mb-1">
                                        @if (isset($type) && $type === 'products')
                                            <a href="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $bra->id]) }}"
                                               class="btn-sm btn btn-{{ $brands_component_data['brand'] ? ($brands_component_data['brand']->id != $bra->id ? 'outline-secondary' : 'primary') : 'outline-secondary' }}
                                                       text-truncate">{{ $bra->page_title }}</a>
                                        @else
                                            <a href="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $bra->id,
                                            'categorybrand_aliases' => $category->alias . $bra->alias]) }}"
                                               class="pr-2 pl-2 btn btn-sm btn-{{ $brands_component_data['brand'] ? ($brands_component_data['brand']->id != $bra->id ? 'outline-secondary' : 'primary') : 'outline-secondary' }}
                                                       text-truncate">{{ $bra->page_title }}</a>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <button [hidden]="moreBrandState == 'show-more'" class="btn" on="tap:AMP.setState({moreBrandState: 'show-more'})">
                        <i class="it it-bottom font-weight-bold"></i>
                    </button>

                    <button hidden [hidden]="moreBrandState != 'show-more'" class="btn" on="tap:AMP.setState({moreBrandState: 'hide-more'})">
                        <i class="it it-top font-weight-bold"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif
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

{{--    @if (count($modules['position-14']))--}}
{{--        @component('site.banner', ['endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-14'])),--}}
{{--            'width' => 710, 'height' => 140, 'type' => $modules['position-14'][0]->bannerService->data['image']->type])--}}
{{--        @endcomponent--}}
{{--    @endif--}}

{{--    @if (count($modules['position-12']))--}}
{{--        @component('site.banner', ['endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-12'])),--}}
{{--            'width' => 710, 'height' => 140, 'type' => $modules['position-12'][0]->bannerService->data['image']->type])--}}
{{--        @endcomponent--}}
{{--    @endif--}}
    @if (isset($category->parent_id))
        <div class="mb-3 text-center">
            @if (isset($brand))
                <a href="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
                   class="btn btn-info">
                    <i class="it it-categories float-right ml-1"></i>
                    @lang('Price List') {{ $category->name }} {{ $brand->name }}
                </a>
            @else
                <a href="{{ route('site.category.prices.amp', ['category_id' => $category->id, 'category_alias' => $category->alias]) }}"
                   class="btn btn-info">
                    <i class="it it-categories float-right ml-1"></i>
                    @lang('Price List') {{ $category->name }}
                </a>
            @endif
        </div>

    @endif
    <form method="get"
          action="{{ $current_url }}"
          class="">
        <div class="row m-0">
            <div class="col-sm-12 col-tm-12 col-im-12 col-12 mb-2">
                <div class="form-group-search">
                    <input type="text" name="q" class="form-control shadow-sm num-fa" value="{{ $q }}"
                           placeholder=" جستجو در بین {{ $products->total() }} {{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}" />
                    <a href="{{ $current_url }}"
                       title="پاک سازی">
                        <i class="btn it it-cancel text-lg text-secondary"></i>
                    </a>
                    <button type="submit">
                        <i class="btn it it-search text-lg text-primary" title="جستجو"></i>
                    </button>
                </div>
            </div>
            <div class="col-xx-4 col-el-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-im-12 col-12 mb-2 col-none col-tm-none col-sm-none">
                <label class="ml-1 sort-label" style="margin-top: 6px">مرتب سازی:</label>
                @if (isset($category->parent_id))
                    <a href="{{ $current_url }}?sort=1&q={{ $q }}"
                       class="btn {{ $sort === 1 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm">ارزان ترین</a>
                    <a href="{{ $current_url }}?sort=-1&q={{ $q }}"
                       class="btn {{ $sort === -1 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm mr-1">گران ترین</a>
                @endif
                <a href="{{ $current_url }}?sort=-2&q={{ $q }}"
                   class="btn {{ $sort === -2 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm mr-1">آخرین بروز رسانی</a>
                <a href="{{ $current_url }}?sort=-3&q={{ $q }}"
                   class="btn {{ $sort === -3 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm mr-1">تعداد فروشگاه</a>
            </div>
        </div>
    </form>
    {{-- description-top --}}
    @if ($products->count() > 0)
        <div class="products-list row mb-3 m-0">
            @foreach($products as $product)
                <div class="box products-list-item col">
                    <a href="{{ $product->amp_link }}">
                            @if($product->image)
                                <amp-img src="{{ $product->image->url['small'] }}"
                                         width="164"
                                         height="150"
{{--                                         layout="responsive"--}}
                                         title="{{ $product->image->title }}"
                                         alt="{{ $product->image->alt }}">
                                </amp-img>
                            @endif
                            <div class="product-name">{{ $product->name }}</div>
{{--                            <div class="product-title text-secondary">{{ $product->title }}</div>--}}
                            <div class="prices">
                                {{--
                                @if ($product->minPrice)
                                    <div>
                                        <span class="text-secondary">@lang('Price from')</span>
                                        <span
                                            class="text-green num-fa font-weight-bold font-size-120 ml-1 mr-1">{{ number_format($product->minPrice->amount) }}</span>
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
                                --}}
                                @if ($product->amount)
                                    <div>
{{--                                        <span class="text-secondary">@lang('Price from')</span>--}}
                                        <span class="text-green num-fa font-weight-bold font-size-120 ml-1 mr-1">
                                            {{ number_format($product->minPrice->amount) }}
                                        </span>
                                        <span class="text-secondary">@lang('Tooman')</span>
                                    </div>
                                @else
                                    <span class="text-sm text-secondary ml-1">ناموجود</span>
                                @endif
                                <div class="product-stores-count num-fa text-secondary">
                                    @if ($product->sellers_count)
                                        <i class="it it-store mr-1"></i>
                                        {{ number_format($product->sellers_count) }} فروشگاه
                                    @endif
                                </div>
                        </div>
                    </a>
                </div>

                {{--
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
                --}}
            @endforeach
        </div>
{{--    @else--}}
{{--        <div class="text-right mb-3">--}}
{{--            هیچ موردی یافت نشد!--}}
{{--        </div>--}}
    @endif
    @if($products->lastPage() > 1)
        <div class="row m-0 mb-4 num-fa bg-white rounded shadow-sm pagin justify-content-between">
            <div class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-2 col-sm-none col-tm-none col-none">
                <div class="pagin-total">
                    <span class="font-weight-bold text-primary ml-1">{{ $products->total() }}</span>
                    <span>{{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}</span>
                </div>
            </div>

            <div class="col-xx-8 col-el-8 col-xl-8 col-lg-7 col-md-7 col-sm-12 col-tm-12">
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

                        <button type="submit" class="btn btn-primary btn-sm">برو به صفحه</button>
                        <input type="text" name="page" class="form-control" value="{{ $products->currentPage() }}"/>
                    </form>
                @endif
            </div>
        </div>
    @endif
    {{-- top_products && new_products --}}
        @component('site.new.category.amp-top-new-products',[
            'category' => $category,
            'brand' => isset($brand) ? $brand : ''
        ])@endcomponent
    {{-- top_products && new_products --}}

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

        @if (isset($brand))
            <select class="form-control bg-it bg-it-filter" on="change:AMP.navigateTo(url=event.value)">
                <option value="{{ $category->amp_link }}">@lang('Brand Select')</option>

                @foreach($brands as $bra)
                    <option value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $bra->id]) }}" {{ isset($brand) && $bra->id === $brand->id ? 'selected="selected"' : ''}}>
                        {{ $bra->page_title }}
                    </option>
                @endforeach
            </select>

            <select class="form-control ml-1 mr-1 bg-it bg-it-sort" on="change:AMP.navigateTo(url=event.value)">
                <option
                        value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '1']) }}" {{ $sort == '1' ? 'selected="selected"' : '' }}
{{--                        value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-1']) }}" {{ $sort == '-1' ? 'selected="selected"' : '' }}--}}
                >
{{--                    @lang('Updated At')--}}
                    ارزان ترین
                </option>
                <option
                    value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-1']) }}" {{ $sort == '-1' ? 'selected="selected"' : '' }}
{{--                        value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-2']) }}" {{ $sort == '-2' ? 'selected="selected"' : '' }}--}}
                >
                    گران ترین
{{--                    @lang('Newest')--}}
                </option>
                <option
                    value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-2']) }}" {{ $sort == '3' ? 'selected="selected"' : '' }}
{{--                    value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '3']) }}" {{ $sort == '3' ? 'selected="selected"' : '' }}--}}
                >
                    بروز رسانی
{{--                    @lang('Letters')--}}
                </option>
                <option
                    value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-3']) }}" {{ $sort == '-4' ? 'selected="selected"' : '' }}
{{--                    value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-4']) }}" {{ $sort == '-4' ? 'selected="selected"' : '' }}--}}
                >
{{--                    @lang('Favorites')--}}
                    تعداد فروشگاه
                </option>
            </select>

{{--            <a href="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}"--}}
{{--               style="max-width: 45px;">--}}
{{--                <i class="it it-categories"></i>--}}
{{--                <span>@lang('Price')</span>--}}
{{--            </a>--}}
        @else
            <select class="form-control bg-it bg-it-filter" on="change:AMP.navigateTo(url=event.value)">
                <option value="{{ $category->amp_link }}">@lang('Brand Select')</option>

                @foreach($brands as $bra)
                    <option value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $bra->id]) }}" >
                        {{ $bra->page_title }}
                    </option>
                @endforeach
            </select>

            <select class="form-control ml-1 mr-1 bg-it bg-it-sort" on="change:AMP.navigateTo(url=event.value)">
                <option
                        value="{{ route('site.category.products.amp', ['category_id' => $category->id, 'sort' => '1']) }}" {{ $sort == '1' ? 'selected="selected"' : '' }}
                        {{--                        value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-1']) }}" {{ $sort == '-1' ? 'selected="selected"' : '' }}--}}
                >
                    {{--                    @lang('Updated At')--}}
                    ارزان ترین
                </option>
                <option
                        value="{{ route('site.category.products.amp', ['category_id' => $category->id,'sort' => '-1']) }}" {{ $sort == '1' ? 'selected="selected"' : '' }}
                        {{--                        value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-2']) }}" {{ $sort == '-2' ? 'selected="selected"' : '' }}--}}
                >
                    گران ترین
                    {{--                    @lang('Newest')--}}
                </option>
                <option
                        value="{{ route('site.category.products.amp', ['category_id' => $category->id, 'sort' => '-2']) }}" {{ $sort == '3' ? 'selected="selected"' : '' }}
                        {{--                    value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '3']) }}" {{ $sort == '3' ? 'selected="selected"' : '' }}--}}
                >
                    بروز رسانی
                    {{--                    @lang('Letters')--}}
                </option>
                <option
                        value="{{ route('site.category.products.amp', ['category_id' => $category->id, 'sort' => '-3']) }}" {{ $sort == '-4' ? 'selected="selected"' : '' }}
                        {{--                    value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'sort' => '-4']) }}" {{ $sort == '-4' ? 'selected="selected"' : '' }}--}}
                >
                    {{--                    @lang('Favorites')--}}
                    تعداد فروشگاه
                </option>
{{--                <option--}}
{{--                        value="{{ route('site.category.products.amp', ['category_id' => $category->id, 'sort' => '-1']) }}" {{ $sort == '-1' ? 'selected="selected"' : '' }}>--}}
{{--                    @lang('Updated At')--}}
{{--                </option>--}}
{{--                <option--}}
{{--                        value="{{ route('site.category.products.amp', ['category_id' => $category->id, 'sort' => '-2']) }}" {{ $sort == '-2' ? 'selected="selected"' : '' }}>--}}
{{--                    @lang('Newest')--}}
{{--                </option>--}}
{{--                <option--}}
{{--                        value="{{ route('site.category.products.amp', ['category_id' => $category->id, 'sort' => '3']) }}" {{ $sort == '3' ? 'selected="selected"' : '' }}>--}}
{{--                    @lang('Letters')--}}
{{--                </option>--}}
{{--                <option--}}
{{--                        value="{{ route('site.category.products.amp', ['category_id' => $category->id, 'sort' => '-4']) }}" {{ $sort == '-4' ? 'selected="selected"' : '' }}>--}}
{{--                    @lang('Favorites')--}}
{{--                </option>--}}
            </select>

{{--            <a href="{{ route('site.category.prices.amp', ['category_id' => $category->id, 'category_alias' => $category->alias]) }}"--}}
{{--               style="max-width: 45px;">--}}
{{--                <i class="it it-categories"></i>--}}
{{--                <span>@lang('Price')</span>--}}
{{--            </a>--}}
        @endif
    </div>
    {{-- bottom-buttons --}}
    </div>
@endsection

