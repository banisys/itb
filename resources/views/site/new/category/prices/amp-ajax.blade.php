@extends('layouts.amp')

@section('content')
    {{-- breadcrumb --}}
    <div class="mt-2">
        @component('layouts.components.breadcrumb', ['modules' => $modules])@endcomponent
    </div>
    {{-- breadcrumb --}}
{{--    <h1>{{ $page->name }}</h1>--}}
    {{-- description-top --}}
    <div id="description-top" class="container ">
        <div class="box text-sm-1 mt-0">
            <div class="hide-more" [class]="moreState ? moreState : 'hide-more'">
                <div class="blur"></div>
                {{-- description --}}
                <div class="container">
                    <h1 class="page-title">
                        {{ $page->title }}
                    </h1>


                    <div class="mb-4 dsc text-justify">
                        @if (isset($brand))
                            @php
                                $desc_part = '';
                                if (isset($brands[0])) {
                                    if ($brands[0]->id !== $brand->id) {
                                        $desc_part .= '، ' . $category->name . ' ' . $brands[0]->page_title;
                                    }
                                }
                                if (isset($brands[1])) {
                                    if ($brands[1]->id !== $brand->id) {
                                        $desc_part .= '، ' . $category->name . ' ' . $brands[1]->page_title;
                                    }
                                }
                                if (isset($brands[2])) {
                                    if ($brands[2]->id !== $brand->id) {
                                        if ($brands[0]->id !== $brand->id && $brands[1]->id !== $brand->id && $brands[2]->id !== $brand->id) {
                                            $desc_part = $desc_part;
                                        } else {
                                             $desc_part .= '، ' . $category->name . ' ' . $brands[2]->page_title;
                                        }
                                    }
                                }
                            @endphp
                            لیست قیمت {{ $category->name }} {{ $brand->page_title }} توسط فروشگاه های اینترنتی و نمایندگی های فروش {{ $category->name }} {{ $brand->name }}
                            قیمت گذاری شده است.
                            جهت خرید اینترنتی {{ $category->nickname_1 }}، مانند انواع
                            {{ $category->name . ' ' . $brand->page_title . $desc_part }}
                            و اطلاع از قیمت، بر روی هر کالا کلیک نموده و پس از مقایسه قیمت فروش و مشخصات فنی با فروشنده یا
                            نمایندگی مورد نظرتان تماس حاصل فرمایید. شما در آی تی بازار می توانید پایین ترین قیمت کالاهای دیجیتال مانند
                            انواع
                            <a href="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id]) }}" target="_blank">{{ $category->name }} {{ $brand->page_title }}</a>
                            را از بین تولیدکنندگان داخلی، واردکنندگان اصلی و نمایندگان فروش دریافت نمایید.
                            <p>سایت آی تی بازار توصیه می کند {{ $category->name }} {{ $brand->name }} را با گارانتی اصلی تهیه نمایید.</p>
                            {{--
                            @lang('MSG-category-brand-prices-description-page :category :category_brand :category_brand_price_list :category_brand_link :category_brand_price_list_link',
                                ['category' => $category->name, 'category_brand' => $category->name . ' ' . $brand->name,
                                'category_brand_price_list' => 'لیست قیمت ' . $category->name . ' ' . $brand->page_title,
                                'category_brand_link' => '<a href="' . route('site.category.brand.products', ['category_id' => $category->id,
                                'brand_id' => $brand->id]) . '">' . $category->name . ' ' . $brand->page_title . '</a>',
                                'category_brand_price_list_link' => '<a href="' . route('site.category.brand.prices',
                                ['category_id' => $category->id, 'brand_id' => $brand->id,
                                'categorybrand_aliases' => $category->alias . $brand->alias]) . '">' . 'لیست قیمت ' . $category->name . ' ' . $brand->page_title . '</a>'])--}}
                        @else
                            لیست قیمت {{ $category->name }} توسط فروشگاه های اینترنتی و نمایندگی های فروش {{ $category->name }}
                            قیمت گذاری شده است.
                            جهت خرید اینترنتی {{ $category->nickname_1 }}، مانند انواع {{ $category->name }}
                            {{ isset($brands[0]) ? $brands[0]->page_title : '' }}{{ isset($brands[1]) ? '، ' . $category->name . ' ' . $brands[1]->page_title : '' }}{{ isset($brands[2]) ? '، ' . $category->name . ' ' . $brands[2]->page_title : '' }}
                            و اطلاع از قیمت، بر روی هر کالا کلیک نموده و پس از مقایسه قیمت فروش و مشخصات فنی با فروشنده یا
                            نمایندگی مورد نظرتان تماس حاصل فرمایید. شما در آی تی بازار می توانید پایین ترین قیمت کالاهای دیجیتال مانند
                            انواع
                            <a href="{{ route('site.category.products.amp', ['category_id' => $category->id]) }}" target="_blank">{{ $category->name }}</a>
                            را از بین تولیدکنندگان داخلی، واردکنندگان اصلی و نمایندگان فروش دریافت نمایید.
                            <p>سایت آی تی بازار توصیه می کند {{ $category->name }} را با گارانتی اصلی تهیه نمایید.</p>
                            {{--
                            @lang('MSG-category-prices-description-page :category :category_price_list :category_link :category_price_list_link',
                                ['category' => $category->name, 'category_price_list' => 'لیست قیمت ' . $category->name,
                                'category_link' => '<a href="' . $category->link . '">' . $category->name . '</a>',
                                'category_price_list_link' => '<a href="' .
                                $current_url . '">' . 'لیست قیمت ' . $category->name . '</a>'])--}}
                        @endif
                    </div>
                </div>
                {{-- description --}}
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
    {{-- brands --}}
    @if ($brands_component_data['brands']->count() > 0)
            <div class="container ">
                @if($category->children()->where('status', 'p')->count())
                    <span class="mb-2 h6 d-block">زیر دسته های {{ $category->name }}</span>
                    @php
                        foreach($category->children()->where('status', 'p')->get() as $subcategory) {
                            $subcategories[] = [
                                'name' => $subcategory->name,
                                'url' => route('site.category.products.amp', ['category_id' => $subcategory->id]),
                            ];
                        }
                    @endphp
                    <div class="category-brands-list d-flex mb-3 text-nowrap overflow-auto pb-2">
                        <div class="row m-0 nowrap">
                            @foreach($subcategories as $sub)
                                <div class="col-xx-1 col-el-1 col-xl-1 col-lg-1 col-md-2 col-sm-3 col-tm-4 col-4 mb-1">
                                    <a  href="{{$sub['url']}}" class="px-2 py-1 bg-white rounded">
                                        {{ $sub['name'] }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <h2 class="box-title num-fa">
                    {{ $brands_component_data['title'] }}
                </h2>
                <div class="bg-white p-3 rounded shadow-sm mb-4">
                    <div class="hide-more" [class]="moreBrandState ? moreBrandState : 'hide-more'">
                        <div class="blur"></div>
                        <div class="mb-3 num-fa" style="font-size: 0.9rem">
                            {!! $brands_component_data['description'] !!}
                        </div>
                        <div class="category-brands-list mt-2" id="test">
                            <div class="row no-gutters m-0">
                                @foreach ($brands_component_data['brands'] as $bra)
                                    @if ($bra->prices_count)
                                        <div class="pr-0 pl-0 col-xx-1 col-el-1 col-xl-1 col-lg-1 col-md-2 col-sm-3 col-tm-4 col-4 mb-1 ">
                                            @if (isset($type) && $type === 'products')
                                                <a href="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $bra->id]) }}"
                                                   class="btn btn-sm btn-{{ $brands_component_data['brand'] ? ($brands_component_data['brand']->id != $bra->id ? 'outline-secondary' : 'primary') : 'outline-secondary' }}
                                                           text-truncate">{{ $bra->page_title }}</a>
                                            @else
                                                <a href="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $bra->id,
                                            'categorybrand_aliases' => $category->alias . $bra->alias]) }}"
                                                   class="btn btn-sm btn-{{ $brands_component_data['brand'] ? ($brands_component_data['brand']->id != $bra->id ? 'outline-secondary' : 'primary') : 'outline-secondary' }}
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
        </div>
    @endif
    {{-- brands --}}
    @if ($products->count() > 0)
        <div class="row m-0 mt-3 container">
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
        {{-- description-top --}}
        <div class="container">
            <div class="row category-prices-list bg-white" style="margin: 0; border-bottom:1px solid #eeeeee;" [hidden]="totalProducts">
                <div class="col-5 p-2 m-auto">
                    <div class="text-secondary num-fa text-center">
                        <i class="it it-product"></i>
                        نام کالا
                    </div>
                </div>
                <div class="col-2 price text-center text-secondary p-2 m-auto">
                    <div class="ml-1 num-fa">
                        <i class="it it-card"></i>
                        قیمت (تومان)
                    </div>
                </div>
                <div class="col-3 price text-center text-secondary p-2 m-auto">
                    <div class="ml-1 num-fa">
                        <i class="it it-time"></i>
                        بروزرسانی
                    </div>
                </div>
                <div class="col-2 text-center text-secondary p-2 m-auto">
                    <i class="it it-store"></i>
                    فروشگاه
                </div>
            </div>
            <div class="mb-2 mt-0 bg-white">
                <amp-state id="pages"
                           src="{{route('site.lazy-category-prices',['category_id' => $category->id,'brand_id' => isset($brand) ? $brand->id : null])}}"
                           [src]="'lazyCategoryPrices/{{$category->id}}?q='+(query ? query : '')+'&page='+(page ? page : 1)+'&sort=' + (sort ? sort : 1)"
                ></amp-state>
                <amp-list
                        id="product-list"
                        class="products-list row mb-3 m-0"
                        src="{{route('site.lazy-category-prices',['category_id' => $category->id,'brand_id' => isset($brand) ? $brand->id : null])}}"
                        [src]="pages.items"
                        width="auto"
                        height="200"
                        layout="fixed-height"
                >
                    <template type="amp-mustache">
                        <div class="row m-0" style="border-bottom:1px solid #eeeeee">
                            <div class="col-5 p-2 m-auto" style="font-size: 0.8rem">
                                <div>
                                    <a class="num-fa" href="@{{amp_link}}">@{{name}}</a>
                                </div>
                            </div>
                            <div class="col-2 price text-center p-2 m-auto">
                                <div class="text-green ml-1 num-fa text-sm ">@{{amount}}</div>
                            </div>
                            <div class="col-3 num-fa text-sm text-center text-secondary p-2 m-auto">
                                <div class="num-fa">@{{ last_price_updated_at }}</div>
                            </div>
                            <div class="col-2 text-center p-2 num-fa m-auto">
                                <a href="@{{ amp_link }}" title="@{{name}}" class="btn btn-primary btn-sm num-fa"
                                   style="width: 33px;height: 27px;line-height: 20px;"
                                >
                                    @{{sellers_count}}
                                </a>
                            </div>
                        </div>
                    </template>
                </amp-list>
            </div>
        </div>
    @endif
@if($products->lastPage() > 1)
    <amp-list
            id="p-pagination"
            class="row mb-3 m-0 container"
            src="amp-state:pages"
            items="pages"
            [src]="pages.pages"
            width="auto"
            height="1"
            layout="fixed-height"
    >
        <div role="list" class="col-xx-8 col-el-8 col-xl-8 col-lg-7 col-md-7 col-sm-12 col-tm-12 num-fa">
            <template type="amp-mustache">
                <li class="page-item" on="tap:AMP.setState({page: ('@{{ value }}' == '‹' ? page - 1  : ('@{{ value }}' == '›' ? (page ? (page*1) + 1 : 2) : '@{{ value }}')) })"
                    [class]="'@{{ value }}' == '...' ? 'page-item disabled' : ('@{{ value }}' == (page ? page : 1) ? 'page-item active' : 'page-item')"
                >
                    <span class="page-link num-fa">@{{ value }}</span>
                </li>
            </template>
        </div>
    </amp-list>
@endif
{{-- top_products && new_products --}}
    @component('site.new.category.amp-top-new-products',['category' => $category, 'brand' => isset($brand) ? $brand : ''])@endcomponent
{{-- top_products && new_products --}}
    {{-- top_products && new_products --}}

    {{-- related-articles --}}

    {{-- description-bottom --}
    @if ($meta && $meta->description_bottom)
        <div id="description-bottom">
            <div class="box text-sm-1">
                {!! $meta->description_bottom !!}
            </div>
        </div>
    @endif
    {{-- description-bottom --}}


{{--     bottom-buttons --}}
    <div id="bottom-buttons">
        <select class="form-control bg-it bg-it-filter" on="change:AMP.navigateTo(url=event.value)">
            <option value="{{ route('site.category.prices.amp', ['category_id' => $category->id, 'category_alias' => $category->alias]) }}">
                @lang('Brand Select')
            </option>

            @foreach($brands as $brand)
                <option value="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $brand->id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}">
                    {{ $brand->page_title }}
                </option>
            @endforeach
        </select>
        <select class="form-control ml-1 mr-1 bg-it bg-it-sort" on="change:AMP.setState({sort: event.value})">
            <option value="1">ارزان ترین</option>
            <option value="-1">گران ترین</option>
            <option value="-2">بروز رسانی</option>
            <option value="-3">تعداد فروشگاه</option>
        </select>
    </div>
{{--     bottom-buttons --}}

@endsection
