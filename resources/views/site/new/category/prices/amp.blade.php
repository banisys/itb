@extends('layouts.amp')

@section('content')
    {{-- breadcrumb --}}
    <div class="mt-2">
        <div class="container mt-2">
            @component('layouts.components.breadcrumb', ['items_202110' => $breadcrumb])@endcomponent
        </div>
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
                <div class="bg-white p-3 rounded shadow-sm mb-4">
                    <div class="hide-more" [class]="moreBrandState ? moreBrandState : 'hide-more'">
                        <div class="blur"></div>
                        <div id="subcategory-list" class="container category-brands-list overflow-auto pb-2">
                            <div class="row m-0 nowrap">
                                @foreach($subcategories as $sub)
                                    <div class="col-xx-1 col-el-1 col-xl-1 col-lg-1 col-md-2 col-sm-3 col-tm-4 col-4 mb-1">
                                        <a  href="{{$sub['url']}}" class="btn btn-sm text-truncate px-2 py-1 bg-white rounded">
                                            {{ $sub['name'] }}
                                        </a>
                                    </div>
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

            @endif
            <span class="box-title num-fa">
                {{ $brands_component_data['title'] }}
            </span>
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
                                                       text-truncate"
                                               title="{{ $category->name . ' ' . $bra->name }}"
                                            >{{ $bra->page_title }}</a>
                                        @else
                                            <a href="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $bra->id,
                                            'categorybrand_aliases' => $category->alias . $bra->alias]) }}"
                                               class="btn btn-sm btn-{{ $brands_component_data['brand'] ? ($brands_component_data['brand']->id != $bra->id ? 'outline-secondary' : 'primary') : 'outline-secondary' }} text-truncate"
                                               title="{{ $category->name . ' ' . $bra->name }}">
                                                {{ $bra->page_title }}
                                            </a>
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
    {{-- brands --}}
    <form method="get"
          target="_top"
          action="{{ $current_url }}"
          class="container">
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
    <div class="container">
        @if ($products->count() > 0)
            {{-- description-top --}}
                <div class="row category-prices-list bg-white m-0 border-bottom-grey" [hidden]="totalProducts">
                    <div class="col-5 p-2 m-auto">
                        <div class="text-secondary num-fa text-center">
                            <i class="it it-product"></i>
                            <span class="d-block">نام کالا</span>
                        </div>
                    </div>
                    <div class="col-3 price text-center text-secondary p-2 m-auto">
                        <div class="ml-1 num-fa">
                            <i class="it it-card"></i>
                            قیمت (تومان)
                        </div>
                    </div>
                    <div class="col-2 text-center text-secondary p-2 m-auto">
                        <div class="ml-1 num-fa">
                            <i class="it it-time"></i>
                            <span class="d-block">بروزرسانی</span>
                        </div>
                    </div>
                    <div class="col-2 text-center text-secondary p-2 m-auto">
                        <i class="it it-store"></i>
                        <span class="d-block">فروشگاه</span>
                    </div>
                </div>
                <div class="mb-2 mt-0 bg-white">
                    <div class="products-list row mb-3 m-0">
                        @foreach($products as $product)
                            <a class="row m-0 w-100 border-bottom-grey" href="{{$product->amp_link}}" title="{{$product->name}}">
                                <div class="col-5 p-2 m-auto" style="font-size: 0.8rem">
                                    <div>
                                        <span class="num-fa">{{$product->name}}</span>
                                    </div>
                                </div>
                                <div class="col-3 price text-center p-2 m-auto">
                                    <div class="text-green ml-1 num-fa amount-md-size">{{number_format($product->amount)}}</div>
                                </div>
                                <div class="col-2 num-fa text-sm text-center text-secondary p-2 m-auto">
                                    <div class="num-fa">{{\App\Helpers\Helper::diffForHumans($product->last_price_updated_at)}}</div>
                                </div>
                                <div class="col-2 text-center p-2 num-fa m-auto">
                                    <span class="btn btn-primary btn-sm num-fa "
                                       style="width: 33px;height: 27px;line-height: 20px;"
                                    >
                                        {{$product->sellers_count}}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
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

    {{--                                    <a href="{{$current_url}}?page={{$products->currentPage() - 1}}{{$sort ? '&sort='.$sort : ''}}{{$q ? '&q='.$q : ''}}" class="page-link num-fa">‹</a>--}}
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
                                    @if ($sort)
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
    </div>
    {{--     bottom-buttons --}}
    <div id="bottom-buttons">
        <select class="form-control bg-it bg-it-filter" on="change:AMP.navigateTo(url=event.value)">
            <option value="{{ route('site.category.prices.amp', ['category_id' => $category->id, 'category_alias' => $category->alias]) }}">
                @lang('Brand Select')
            </option>

            @foreach($brands as $bra)
                <option value="{{ route('site.category.brand.prices.amp', ['category_id' => $category->id, 'brand_id' => $bra->id, 'categorybrand_aliases' => $category->alias . $bra->alias]) }}"
                        {{ isset($brand) && $bra->id === $brand->id ? 'selected="selected"' : ''}}
                >
                    {{ $bra->page_title }}
                </option>
            @endforeach
        </select>
        @if($products->count() > 0)
            <select class="form-control ml-1 mr-1 bg-it bg-it-sort" on="change:AMP.navigateTo(url=event.value)">
                <option
                        value="{{$current_url}}?sort=1{{$q ? '&q='.$q : ''}}"
                        {{ $sort == '1' ? 'selected="selected"' : '' }}
                >ارزان ترین</option>
                <option
                        value="{{$current_url}}?sort=-1{{$q ? '&q='.$q : ''}}"
                        {{ $sort == '-1' ? 'selected="selected"' : '' }}
                >گران ترین</option>
                <option
                        value="{{$current_url}}?sort=-2{{$q ? '&q='.$q : ''}}"
                        {{ $sort == '-2' ? 'selected="selected"' : '' }}
                >بروز رسانی</option>
                <option
                        value="{{$current_url}}?sort=-3{{$q ? '&q='.$q : ''}}"
                {{ $sort == '-3' ? 'selected="selected"' : '' }}
                >تعداد فروشگاه</option>
            </select>
        @endif
    </div>
    {{--     bottom-buttons --}}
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
@endsection
