@extends('layouts.amp')


@section('content')
    <div class="container">
        {{-- breadcrumb --}}
        <div class="mt-2">
            @component('layouts.components.breadcrumb', ['items_202110' => $breadcrumb])@endcomponent
        </div>
        {{-- breadcrumb --}}

        <h1 class="pr-2 pl-2">{{ $page->name }}</h1>
        {{-- top banners - BT710 (A) --}}
        @if ($modules['position-14']->count())
            @component('site.banner', ['endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-14'])),
                'width' => 710, 'height' => 140
               ])
            @endcomponent
        @endif
        {{-- top banners - BT710 (A) --}}

        {{-- it-takhfif --}}
        @if($it_takhfif_banners)
            @component('layouts.components.amp.it-takhfif', ['items' => $it_takhfif_banners, 'css_class' => 'mt-4 mb-4'])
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
                                        'url' => route('site.category.products.amp', ['category_id' => $subcategory->id]),
                                    ];
                                }
                            @endphp
                            <div class="category-brands-list d-flex mb-3 text-nowrap overflow-auto pb-2">
                                <div class="row nowrap m-0">
                                    @foreach($subcategories as $sub)
                                        <div class="col-xx-1 col-el-1 col-xl-1 col-lg-1 col-md-2 col-sm-3 col-tm-4 col-4 mb-1">
                                            <a  href="{{$sub['url']}}"
                                                class="btn btn-sm btn-outline-secondary text-truncate px-2 py-1 bg-white rounded"
                                                title="{{$category->name." ".$sub['name']}}"
                                            >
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
                <span class="box-title num-fa pr-2 pl-2">
                    {{ $brands_component_data['title'] }}
                </span>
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
                                            @if (isset($brands_component_data['type']) && $brands_component_data['type'] === 'products')
                                                <a href="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $bra->id]) }}"
                                                   class="btn-sm btn btn-{{ $brands_component_data['brand'] ? ($brands_component_data['brand']->id != $bra->id ? 'outline-secondary' : 'primary') : 'outline-secondary' }}
                                                           text-truncate"
                                                    title="{{$category->name." ".$bra->page_title}}"
                                                >{{ $bra->page_title }}</a>
                                            @else
                                                <a href="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $bra->id,
                                            'categorybrand_aliases' => $category->alias . $bra->alias]) }}"
                                                   class="pr-2 pl-2 btn btn-sm btn-{{ $brands_component_data['brand'] ? ($brands_component_data['brand']->id != $bra->id ? 'outline-secondary' : 'primary') : 'outline-secondary' }}
                                                           text-truncate"
                                                   title="{{$category->name." ".$bra->page_title}}"
                                                >{{ $bra->page_title }}</a>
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
        @if (isset($category->parent_id))
            <div class="mb-3 text-center">
                @if (isset($brand))
                    <a href="{{ route('site.category.brand.prices.amp', [
    'category_id' => $category->id,
    'brand_id' => $brand->id,
    'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
                       title="{{$category->name." ".$brand->page_title}}"
                       class="btn btn-info">
                        <i class="it it-categories float-right ml-1"></i>
                        @lang('Price List') {{ $category->name }} {{ $brand->name }}
                    </a>
                @else
                    <a href="{{ route('site.category.prices.amp', ['category_id' => $category->id, 'category_alias' => $category->alias]) }}"
                       class="btn btn-info" title="{{$category->name}}">
                        <i class="it it-categories float-right ml-1"></i>
                        @lang('Price List') {{ $category->name }}
                    </a>
                @endif
            </div>

        @endif
        @php
            $modules_position_12_count = $modules['position-12']->count();
            $modules_position_19_count = $modules['position-19']->count();
        @endphp
        @if($modules_position_12_count)
            @component('site.banner', [
                        'endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-12'])),
                        'width' => 710,
                        'height' => 140])
            @endcomponent
        @endif
        <form method="get"
              target="_top"
              action="{{ $current_url }}"
              class="mt-2">
            <div class="row m-0">
                <div class="col-sm-12 col-tm-12 col-im-12 col-12 mb-2">
                    <div class="form-group-search">
                        <input type="text" name="q" class="form-control shadow-sm num-fa" value="{{ $q }}"
                               placeholder=" جستجو در بین {{ $products->total() }} {{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}" />

                        @if($q)
                            <a href="{{ $current_url }}"
                               title="پاک سازی">
                                <i class="btn it it-cancel text-lg text-secondary"></i>
                            </a>
                        @endif
                        <button type="submit">
                            <i class="btn it it-search text-lg text-primary" title="جستجو"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
        @if ($q)
            <div class="container">
                <p class="alert alert-info p-1 mt-0 mb-2">نتیجه ی جستجو برای عبارت
                    <span>"{{ $q }}"</span>:
                    <span class="en num-fa" dir="ltr">{{ $products->total() }}</span>
                    {{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}
                </p>
            </div>
        @endif
        @if ($products->count() > 0)
            {{-- description-top --}}
{{--            @if ($modules_position_12_count > 0)--}}
{{--                <div class="products-list row mb-3 m-0">--}}
{{--                    @foreach($products as $product)--}}
{{--                        @if ($loop->index < 4)--}}
{{--                            @component('layouts.components.amp.product-loop',['product' => $product])@endcomponent--}}
{{--                        @endif--}}
{{--                    @endforeach--}}
{{--                </div>--}}
{{--                    @component('site.banner', [--}}
{{--                        'endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-12'])),--}}
{{--                        'width' => 710,--}}
{{--                        'height' => 140])--}}
{{--                    @endcomponent--}}
{{--                @if ($modules_position_12_count > 2)--}}
{{--                    <div class="products-list row mb-3 m-0">--}}
{{--                        @foreach($products as $product)--}}
{{--                            @if ($loop->index > 5 && $loop->index < 10)--}}
{{--                                @component('layouts.components.amp.product-loop',['product' => $product])@endcomponent--}}
{{--                            @endif--}}
{{--                        @endforeach--}}
{{--                    </div>--}}
{{--                        @component('site.banner', [--}}
{{--                                        'endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-12'])),--}}
{{--                                        'width' => 710,--}}
{{--                                        'height' => 140])--}}
{{--                        @endcomponent--}}
{{--                    @php--}}
{{--                        $index = 10;--}}
{{--                    @endphp--}}
{{--                @endif--}}
{{--                <div class="products-list row mb-3 m-0">--}}
{{--                    @foreach($products as $product)--}}
{{--                        @if ($loop->index > $index)--}}
{{--                            @component('layouts.components.amp.product-loop',['product' => $product])@endcomponent--}}
{{--                        @endif--}}
{{--                    @endforeach--}}
{{--                </div>--}}
{{--            @else--}}

                <div class="products-list row mb-3 m-0">
                    @foreach($products as $product)
                        @component('layouts.components.amp.product-loop',['product' => $product])@endcomponent
                    @endforeach
                </div>
            @if($products->lastPage() > 1)
                <div class="row m-0 mb-4 num-fa bg-white rounded shadow-sm pagin justify-content-between">
                    <div class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-2 col-sm-none col-tm-none col-none">
                        <div class="pagin-total">
                            <span class="font-weight-bold text-primary ml-1">{{ $products->total() }}</span>
                            <span>{{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}</span>
                        </div>
                    </div>

                    <div class="col-xx-8 col-el-8 col-xl-8 col-lg-7 col-md-7 col-sm-12 col-tm-12 num-fa">
                        <ul class="pagination row mb-3 m-0 container" id="p-pagination">
                            @if($products->currentPage() > 1)
                                <li class="page-item">
                                    <a href="{{$current_url}}{{$sort || $q || $products->currentPage() - 1 > 1 ? '?' : ''}}{{$products->currentPage() - 1 > 1 ? 'page='.($products->currentPage() - 1) : ''}}{{$sort ? '&sort='.$sort : ''}}{{$q ? '&q='.$q : ''}}" class="page-link num-fa">‹</a>
                                </li>
                            @endif
                            @foreach($pages as $p)
                                <li class="page-item {{$p['value'] === '...' ? 'disabled' : ''}} {{$products->currentPage() == $p['value'] ? 'active' : ''}}">
                                    @if($p['value'] === '...')
                                        <span class="page-link num-fa">{{$p['value']}}</span>
                                    @elseif($p['value'] === 1)
                                        <a href="{{$current_url}}{{$sort || $q ? '?' : ''}}{{$sort ? '&sort='.$sort : ''}}{{$q ? '&q='.$q : ''}}" class="page-link num-fa">{{$p['value']}}</a>
                                    @else
                                        <a href="{{$current_url}}?page={{$p['value']}}{{$sort ? '&sort='.$sort : ''}}{{$q ? '&q='.$q : ''}}" class="page-link num-fa">{{$p['value']}}</a>
                                    @endif

                                </li>
                            @endforeach
                            @if($products->currentPage() < $products->lastPage())
                                <li class="page-item">
                                    <a href="{{$current_url}}?page={{$products->currentPage() + 1}}{{$sort ? '&sort='.$sort : ''}}{{$q ? '&q='.$q : ''}}" class="page-link num-fa">›</a>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <div class="col-xx-2 col-el-2 col-xl-2 col-lg-3 col-md-3 col-sm-none col-tm-none col-none">
                        @if ($products->lastPage() > 1)
                            <form method="get"
                                  target="_top"
                                  action="{{ $current_url }}"
                                  class="pagin-goto form-inline">
                                @if ($q)
                                    <input type="hidden" name="q" value="{{ $q }}"/>
                                @endif
                                @if($sort)
                                    <input type="hidden" name="sort" value="{{ $sort }}"/>
                                @endif
                                <button type="submit" class="btn btn-primary btn-sm">برو به صفحه</button>
                                <input type="text" name="page" class="form-control" value="{{ $products->currentPage() }}"/>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        @else
            <div class="text-right mb-3">
                هیچ موردی یافت نشد!
            </div>
        @endif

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
                            value="{{$current_url}}?sort=1{{$q ? '&q='.$q : ''}}"
                            {{ $sort == '1' ? 'selected' : '' }}
                    >ارزان ترین</option>
                    <option
                            value="{{$current_url}}?sort=-1{{$q ? '&q='.$q : ''}}"
                            {{ $sort == '-1' ? 'selected' : '' }}
                    >گران ترین</option>
                    <option
                            value="{{$current_url}}?sort=-2{{$q ? '&q='.$q : ''}}"
                            {{ $sort == '-2' ? 'selected' : '' }}
                    >بروز رسانی</option>
                    <option
                            value="{{$current_url}}?sort=-3{{$q ? '&q='.$q : ''}}"
                            {{ $sort == '-3' ? 'selected' : '' }}
                    >تعداد فروشگاه</option>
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
                            value="{{$current_url}}?sort=1{{$q ? '&q='.$q : ''}}"
                            {{ $sort == '1' ? 'selected' : '' }}
                    >ارزان ترین</option>
                    <option
                            value="{{$current_url}}?sort=-1{{$q ? '&q='.$q : ''}}"
                            {{ $sort == '-1' ? 'selected' : '' }}
                    >گران ترین</option>
                    <option
                            value="{{$current_url}}?sort=-2{{$q ? '&q='.$q : ''}}"
                            {{ $sort == '-2' ? 'selected' : '' }}
                    >بروز رسانی</option>
                    <option
                            value="{{$current_url}}?sort=-3{{$q ? '&q='.$q : ''}}"
                            {{ $sort == '-3' ? 'selected' : '' }}
                    >تعداد فروشگاه</option>
                </select>
            @endif
        </div>
        {{-- bottom-buttons --}}
        {{-- description-bottom --}}
        @if ($meta && $meta->description_bottom)
            <div id="description-bottom">
                <div class="box text-sm-1">
                    {!! $meta->description_bottom !!}
                </div>
            </div>
        @endif
        @if($modules_position_19_count)
            @component('site.banner', [
                'endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-19'])),
                'width' => 710,
                'height' => 140
            ])
            @endcomponent
        @endif
        {{-- description-bottom --}}
        {{-- top_products && new_products --}}
        @component('site.new.category.amp-top-new-products',[
            'category' => $category,
            'brand' => isset($brand) ? $brand : ''
        ])@endcomponent
        {{-- top_products && new_products --}}

    </div>
@endsection

