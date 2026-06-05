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
                <div class="bg-white p-3 rounded shadow-sm">
                    <div class="hide-subCat-more" [class]="moreSubCatState ? moreSubCatState : 'hide-subCat-more'">
                        <div class="blur"></div>
                        @php
                            foreach($category->children()->where('status', 'p')->get() as $subcategory) {
                                $subcategories[] = [
                                    'name' => $subcategory->name,
                                    'url' => route('site.category.products', ['category_id' => $subcategory->id]),
                                ];
                            }
                        @endphp
                        <div class="category-brands-list d-flex mb-3 text-nowrap overflow-auto pb-2">
                            <div class="row nowrap m-0">
                                @foreach($subcategories as $sub)
                                    <div class="col-xx-1 col-el-1 col-xl-1 col-lg-1 col-md-2 col-sm-3 col-tm-4 col-4 mb-1">
                                        <a  href="{{$sub['url']}}" class="btn btn-sm btn-outline-secondary text-truncate px-2 py-1 bg-white rounded">
                                            {{ $sub['name'] }}
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="text-center">
                        <button [hidden]="moreSubCatState == 'show-subCat-more'" class="btn" on="tap:AMP.setState({moreSubCatState: 'show-subCat-more'})">
                            <i class="it it-bottom font-weight-bold"></i>
                        </button>

                        <button hidden [hidden]="moreSubCatState != 'show-subCat-more'" class="btn" on="tap:AMP.setState({moreSubCatState: 'hide-subCat-more'})">
                            <i class="it it-top font-weight-bold"></i>
                        </button>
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
{{--    <form method="get"--}}
{{--          action="{{ $current_url }}"--}}
{{--          class="">--}}
        <div class="row m-0">
            <div class="col-sm-12 col-tm-12 col-im-12 col-12 mb-2">
                <div class="form-group-search">
                    <input on="input-debounced:AMP.setState({query : event.value})" type="text" class="form-control shadow-sm num-fa"
                           placeholder=" جستجو در بین {{ $products->total() }} {{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}"
{{--                            [placeholder]=" جستجو در بین {{ $products->total() }} {{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}"--}}
                    />
                    <button on="tap:AMP.setState({query : ''})"
                       title="پاک سازی">
                        <i class="btn it it-cancel text-lg text-secondary"></i>
                    </button>
                </div>
            </div>
            <div class="col-xx-4 col-el-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-im-12 col-12 mb-2 col-none col-tm-none col-sm-none">
                <label class="ml-1 sort-label" style="margin-top: 6px">مرتب سازی:</label>
                <button
                    class="btn btn-outline-primary btn-sm"
                    on="tap:AMP.setState({ sort: 1 })"
                    [class]="sort == 1 ? 'btn btn-sm btn-primary' : 'btn btn-sm btn-outline-primary'"

                >ارزان ترین</button>
                <button class="btn btn-sm btn-outline-primary mr-1"
                        on="tap:AMP.setState({ sort: -1 })"
                        [class]="sort == -1 ? 'btn btn-sm btn-primary mr-1' : 'btn btn-sm btn-outline-primary mr-1'"
                >گران ترین</button>
                <button
                        class="btn btn-sm btn-outline-primary mr-1"
                        on="tap:AMP.setState({ sort: -2})"
                        [class]="sort == -2 ? 'btn btn-sm btn-primary mr-1' : 'btn btn-sm btn-outline-primary mr-1'"
                >آخرین بروز رسانی</button>
                <button
                        class="btn btn-sm btn-outline-primary mr-1"
                        on="tap:AMP.setState({ sort: -3})"
                        [class]="sort == -3 ? 'btn btn-sm btn-primary mr-1' : 'btn btn-sm btn-outline-primary mr-1'"
                >تعداد فروشگاه</button>

            </div>
        </div>
        @if($products->lastPage() > 1)
            <amp-list
                    id="p-pagination"
                    class="row mb-3 m-0 container"
                    src="amp-state:pages"
                    items="pages"
                    [src]="pages.pages"
                    width="auto"
                    height="10"
                    layout="fixed-height"
                    reset-on-refresh
            >
                {{--        <div role="list" class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-2 col-sm-none col-tm-none col-none">--}}
                {{--            <div class="pagin-total num-fa">--}}
                {{--                <span class="font-weight-bold text-primary ml-1">{{ $products->total() }}</span>--}}
                {{--                <span>{{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}</span>--}}
                {{--            </div>--}}
                {{--        </div>--}}
                <div role="list" class="col-xx-8 col-el-8 col-xl-8 col-lg-7 col-md-7 col-sm-12 col-tm-12 num-fa">
                    <template type="amp-mustache">
                        <li class="page-item" on="tap:AMP.setState({page: ('@{{ value }}' == '‹' ? page - 1  : ('@{{ value }}' == '›' ? (page ? (page*1) + 1 : 2) : '@{{ value }}')) })"
                            [class]="'@{{ value }}' == '...' ? 'page-item disabled' : ('@{{ value }}' == (page ? page : 1) ? 'page-item active' : 'page-item')"
                        >
                            <span class="page-link num-fa">@{{ value }}</span>
                        </li>
                    </template>
                </div>
                {{--        <div role="list" class="col-xx-2 col-el-2 col-xl-2 col-lg-3 col-md-3 col-sm-none col-tm-none col-none">--}}
                {{--            @if ($products->lastPage() > 1)--}}
                {{--                <div class="pagin-goto form-inline">--}}
                {{--                    @if ($q)--}}
                {{--                        <input type="hidden" name="q" value="{{ $q }}"/>--}}
                {{--                    @endif--}}
                {{--                    <input type="hidden" name="sort" value="{{ $sort }}"/>--}}

                {{--                    <a type="submit" class="btn-primary btn-sm">برو به صفحه</a>--}}
                {{--                    <input on="input-debounced:AMP.setState({page: event.value,sort: sort ? sort : -2})" type="text" name="page" class="form-control" value="{{ $products->currentPage() }}"/>--}}
                {{--                </div>--}}
                {{--            @endif--}}
                {{--        </div>--}}
            </amp-list>
        @endif
        @if(isset($brand))
            <amp-state id="pages"
                   src="{{route('site.lazy-category-brand-products',['category_id' => $category->id,'brand_id' => $brand->id])}}"
                   [src]="'lazyCategoryProducts/{{$category->id}}/{{$brand->id}}?q='+(query ? query : '')+'&page='+(page ? page : 1)+'&sort=' + (sort ? sort : 1)"
            ></amp-state>
        @else
            <amp-state id="pages"
               src="{{route('site.lazy-category-products',['category_id' => $category->id])}}"
               [src]="'lazyCategoryProducts/{{$category->id}}?q='+(query ? query : '')+'&page='+(page ? page : 1)+'&sort=' + (sort ? sort : 1)"
            ></amp-state>
        @endif
        <amp-list
            id="product-list"
            class="products-list row mb-3 mt-3 m-0"
            src="{{isset($brand) ? route('site.lazy-category-brand-products',['category_id' => $category->id,'brand_id' => $brand->id]) : route('site.lazy-category-products',['category_id' => $category->id])}}"
            [src]="pages.items"
            width="auto"
            height="200"
            layout="fixed-height"
            reset-on-refresh
        >
            <template type="amp-mustache">
                <div class="box products-list-item col">
                    <a href="@{{ amp_link }}">
                        @{{ #image }}
                            <amp-img src="@{{ image.url.small }}"
                                     width="164"
                                     height="150"
                                     title="@{{ image.title }}"
                                     alt="@{{ image.alt }}">
                            </amp-img>
                        @{{ /image }}
                        <div class="product-name">@{{ name }}</div>
                        <div class="prices">
                            @{{#min_price}}
                                <div>
                                    <span class="text-green num-fa font-weight-bold font-size-120 ml-1 mr-1">
                                        @{{ min_price.amount }}
                                    </span>
                                    <span class="text-secondary">@lang('Tooman')</span>
                                </div>
                            @{{/min_price}}
                            @{{^min_price}}
                                <span class="text-sm text-secondary ml-1">ناموجود</span>
                            @{{/min_price }}
                            <div class="product-stores-count num-fa text-secondary">
                                @{{ #sellers_count }}
                                    <i class="it it-store mr-1"></i>
                                    @{{ sellers_count }} فروشگاه
                                @{{/sellers_count }}
                            </div>
                        </div>
                    </a>
                </div>
            </template>
        </amp-list>
    </div>
    {{-- description-top --}}
    @if($products->lastPage() > 1)
    <amp-list
            id="p-pagination"
            class="row mb-3 m-0 container"
            src="amp-state:pages"
            items="pages"
            [src]="pages.pages"
            width="auto"
            height="10"
            layout="fixed-height"
            reset-on-refresh
    >
{{--        <div role="list" class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-2 col-sm-none col-tm-none col-none">--}}
{{--            <div class="pagin-total num-fa">--}}
{{--                <span class="font-weight-bold text-primary ml-1">{{ $products->total() }}</span>--}}
{{--                <span>{{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}</span>--}}
{{--            </div>--}}
{{--        </div>--}}
        <div role="list" class="col-xx-8 col-el-8 col-xl-8 col-lg-7 col-md-7 col-sm-12 col-tm-12 num-fa">
            <template type="amp-mustache">
                <li class="page-item" on="tap:AMP.setState({page: ('@{{ value }}' == '‹' ? page - 1  : ('@{{ value }}' == '›' ? (page ? (page*1) + 1 : 2) : '@{{ value }}')) })"
                    [class]="'@{{ value }}' == '...' ? 'page-item disabled' : ('@{{ value }}' == (page ? page : 1) ? 'page-item active' : 'page-item')"
                >
                    <span class="page-link num-fa">@{{ value }}</span>
                </li>
            </template>
        </div>
{{--        <div role="list" class="col-xx-2 col-el-2 col-xl-2 col-lg-3 col-md-3 col-sm-none col-tm-none col-none">--}}
{{--            @if ($products->lastPage() > 1)--}}
{{--                <div class="pagin-goto form-inline">--}}
{{--                    @if ($q)--}}
{{--                        <input type="hidden" name="q" value="{{ $q }}"/>--}}
{{--                    @endif--}}
{{--                    <input type="hidden" name="sort" value="{{ $sort }}"/>--}}

{{--                    <a type="submit" class="btn-primary btn-sm">برو به صفحه</a>--}}
{{--                    <input on="input-debounced:AMP.setState({page: event.value,sort: sort ? sort : -2})" type="text" name="page" class="form-control" value="{{ $products->currentPage() }}"/>--}}
{{--                </div>--}}
{{--            @endif--}}
{{--        </div>--}}
    </amp-list>
@endif
    {{-- top_products && new_products --}}
        @component('site.new.category.amp-top-new-products',[
            'category' => $category,
            'brand' => isset($brand) ? $brand : ''
        ])@endcomponent
    {{-- top_products && new_products --}}

    {{-- description-bottom --}}
    @if ($meta && $meta->description_bottom)
        <div id="description-bottom" class="container">
            <div class="box text-sm-1">
                {!! $meta->description_bottom !!}
            </div>
        </div>
    @endif
    {{-- description-bottom --}}


    {{-- bottom-buttons --}}
    <div id="bottom-buttons">

        @if (isset($brand))
            <select class="form-control ml-1 mr-1 bg-it bg-it-sort" on="change:AMP.setState({sort: event.value})">
                <option value="1">ارزان ترین</option>
                <option value="-1">گران ترین</option>
                <option value="-2">بروز رسانی</option>
                <option value="-3">تعداد فروشگاه</option>
            </select>
        @else
            <select class="form-control bg-it bg-it-filter" on="change:AMP.navigateTo(url=event.value)">
                <option value="{{ $category->amp_link }}">@lang('Brand Select')</option>

                @foreach($brands as $bra)
                    <option value="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $bra->id]) }}" >
                        {{ $bra->page_title }}
                    </option>
                @endforeach
            </select>

            <select class="form-control ml-1 mr-1 bg-it bg-it-sort" on="change:AMP.setState({sort: event.value})">
                <option value="1">ارزان ترین</option>
                <option value="-1">گران ترین</option>
                <option value="-2">بروز رسانی</option>
                <option value="-3">تعداد فروشگاه</option>
            </select>
        @endif
    </div>
    {{-- bottom-buttons --}}
    </div>
@endsection

