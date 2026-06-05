@extends('layouts.front')

@section('content')

    {{-- breadcrumb --}}
    @component('layouts.components.breadcrumb', ['modules' => $modules])
    @endcomponent
    {{-- breadcrumb --}}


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
                <a href="{{ route('site.category.brand.products', ['category_id' => $category->id, 'brand_id' => $brand->id]) }}" target="_blank">{{ $category->name }} {{ $brand->page_title }}</a>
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
                <a href="{{ route('site.category.products', ['category_id' => $category->id]) }}" target="_blank">{{ $category->name }}</a>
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


    {{-- banners --}}
    @if ($modules['position-14']->count())
        <div class="container">
            <div id="banners-position-14" class="mb-4">
                <banner api-url="{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}"
                        position="position-14"></banner>
            </div>

            {{--
            @component('layouts.components.banners', ['modules' => $modules, 'position' => 'position-14', 'css_class' => 'mb-4'])
            @endcomponent
            --}}
        </div>
    @endif
    {{-- banners --}}


    {{-- brands --}}
    @component('layouts.components.brands', $brands_component_data)
    @endcomponent
    {{-- brands --}}


    {{-- prices-list --}}
    <div class="container">
        <div id="prices-list">

            {{-- search --}}
            <div class="mb-2">
                <form method="get"
                      action="{{ $current_url }}"
                      class="">
                    <div class="row">
                        <div class="col-xx-4 col-el-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-im-12 col-12 mb-2">
                            <label class="mr-1" style="margin-top: 6px">مرتب سازی:</label>
                            @if (isset($category->parent_id))
                                <a href="{{ $current_url }}?sort=1&q={{ $q }}"
                                   class="btn {{ $sort === 1 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm mr-1">ارزان ترین</a>
                                <a href="{{ $current_url }}?sort=-1&q={{ $q }}"
                                   class="btn {{ $sort === -1 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm mr-1">گران ترین</a>
                            @endif
                            <a href="{{ $current_url }}?sort=-2&q={{ $q }}"
                               class="btn {{ $sort === -2 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm mr-1">آخرین
                                بروز رسانی</a>
                            <a href="{{ $current_url }}?sort=-3&q={{ $q }}"
                               class="btn {{ $sort === -3 ? 'btn-primary' : 'btn-outline-secondary' }} btn-sm">تعداد فروشگاه</a>
                        </div>
                        <div class="col-xx-8 col-el-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-im-12 col-12 mb-2">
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
                    <p class="alert alert-info">نتیجه ی جستجو برای عبارت
                        <span>"{{ $q }}"</span>:
                        <span class="en num-fa" dir="ltr">{{ $products->total() }}</span>
                        {{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}
                    </p>
                @endif
            </div>


            {{-- list --}}
            <div class="mb-4 bg-white rounded shadow-sm">
                <table class="table table-bordered text-center  table-responsive-sm  table-hover table-striped ">
                    <thead>
                    <tr class="text-secondary">
                        <th class="p-2 d-xx-table-cell d-el-table-cell d-xl-table-cell d-lg-table-cell d-md-table-cell d-sm-none d-tm-none d-none"
                            style="width: 1%;">ردیف
                        </th>
                        <th class="p-2">
                            <i class="it it-product"></i>
                            نام کالا
                        </th>
                        <th class="p-2 nowrap" style="width: 1%;">
                            <i class="it it-card"></i>
                            قیمت (تومان)
                        </th>
                        <th class="p-2">
                            <i class="it it-time"></i>
                            آخرین بروزرسانی
                        </th>
                        <th class="p-2 d-xx-table-cell d-el-table-cell d-xl-table-cell d-lg-table-cell d-md-table-cell d-sm-none d-tm-none d-none nowrap"
                            style="width: 1%;">
                            <i class="it it-store"></i>
                            فروشگاه
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        @php
                            $offset = $products->perPage() * ($products->currentPage() - 1);
                        @endphp
                        <tr class="">
                            <td class="num-fa d-xx-table-cell d-el-table-cell d-xl-table-cell d-lg-table-cell d-md-table-cell d-sm-none d-tm-none d-none">
                                {{ $loop->index + 1 + $offset  }}
                            </td>
                            <td class="text-left">
                                <a href="{{ $product->link }}" target="_blank">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td class="num-fa text-custom-green font-weight-bold text-left nowrap text-lg">
                                <i class="it it-down"></i>
                                {{ number_format($product->amount) }}
                            </td>
                            <td class="num-fa text-secondary">
                                {{ \App\Helpers\Helper::diffForHumans($product->last_price_updated_at) }}
                            </td>
                            <td class="num-fa nowrap d-xx-table-cell d-el-table-cell d-xl-table-cell d-lg-table-cell d-md-table-cell d-sm-none d-tm-none d-none">
                                <a href="{{ $product->link }}" title="{{ $product->name }}"
                                   class="btn btn-primary btn-sm pl-3 pr-3"
                                   target="_blank">
                                    {{ $product->sellers_count }}
                                    فروشگاه</a>
                            </td>
                        </tr>
                    @endforeach

                    @if (!$products->count())
                        <td colspan="5" class="text-left">
                            هیچ موردی یافت نشد!
                        </td>
                    @endif
                    </tbody>
                </table>

            </div>

            @if ($products->count())
                {{-- pagination --}}
                <div class="mb-4 num-fa bg-white rounded shadow-sm pagin">
                    <div class="row">
                        <div class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-2 col-sm-none col-tm-none col-none">
                            <div class="pagin-total">
                                <span class="font-weight-bold text-primary mr-1">{{ $products->total() }}</span>
                                <span>{{ $category->name }} {{ isset($brand) ? $brand->page_title : '' }}</span>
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
                                    <input type="text" name="page" class="form-control" value="{{ $products->currentPage() }}"/>
                                    <button type="submit" class="btn btn-primary btn-sm">برو به صفحه</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
    {{-- prices-list --}}

    {{-- top_products && new_products --}}
    <div class="container">
        @if (isset($top_products) && isset($new_products))
            @component('layouts.components.top-new-products', ['css_class' => 'mt-5', 'tabsData' => [
                    ['id' => 'top', 'label' => 'پر فروش ترین های' . ' ' . $category->name . (isset($brand) ? ' ' . $brand->page_title : ''),
                        'products' => $top_products, 'heading' => 'h2'],
                    ['id' => 'new', 'label' => 'جدید ترین', 'products' => $new_products]]])
            @endcomponent
        @endif
    </div>
    {{-- top_products && new_products --}}

    {{-- related-articles
    <div class="container">
        @component('layouts.components.related-articles', ['api_url' => route($route->getName(),
            array_merge($route->parameters(), ['ctrl' => 'ajax.articles'])), 'css_class' => 'mb-5',
            'title' => 'اخبار مرتبط با' . ' ' . $category->name . (isset($brand) ? ' ' . $brand->page_title : '')])
        @endcomponent
    </div>
    {{-- related-articles --}}

@endsection

{{--
@section('content')
    <div class="container-fluid">
        <h1 class="page-title">
            {{ $page->name }}


            @if (isset($date))
                <span>{{ $date }}</span>
            @endif
        </h1>

        <div>
            @lang('MSG-category-prices-description-page :category :category_price_list :category_link :category_price_list_link',
             ['category' => $category->name, 'category_price_list' => 'لیست قیمت ' . $category->name, 'category_link' => '<a href="' . $category->link . '">' . $category->name . '</a>', 'category_price_list_link' => '<a href="' . route('site.category.prices', ['category_id' => $category->id, 'category_alias' => $category->alias]) . '">' . 'لیست قیمت ' . $category->name . '</a>'])
        </div>

        @if ($meta && $meta->description_top)
            <div class="description-top mb-5 mt-5">
                {!! $meta->description_top !!}
            </div>
        @endif

        <hr/>


        @component('layouts.components.category.prices.table', ['products' => $products])
        @endcomponent

        <div style="overflow:auto;">
            {{ $products->links('pagination::bootstrap-4') }}
        </div>

        <div>
            @lang('MSG-category-prices-bottom-description-page :category_price_list_link', ['category_price_list_link' => '<a href="' . route('site.category.prices', ['category_id' => $category->id, 'category_alias' => $category->alias]) . '">' . 'لیست قیمت ' . $category->name . '</a>'])
        </div>

        <div class="category-brands-list">
            <div class="row no-gutters">
                @foreach ($brands as $bra)
                    <div class="col-xl-1 col-lg-1 col-md-2 col-sm-3 col-4">
                        <a href="{{ route('site.category.brand.prices', ['category_id' => $category->id, 'brand_id' => $bra->id, 'categorybrand_aliases' => $category->alias . $bra->alias]) }}"
                           class="btn btn-sm btn-outline-secondary text-truncate">{{ $bra->page_title }}</a>
                    </div>
                @endforeach
            </div>
        </div>

        @if (!$products->count())

            @component('layouts.components.carousel.products', ['products' => $similars,
                'id' => 'product-similars','class' => 'part', 'title' => __('Similars Products')])
            @endcomponent



            @component('layouts.components.carousel.articles', [
                'id' => 'product-articles',
                'class' => 'part long-caption',
                'title' => __('Related Articles'),
                'articles' => isset($articles) ? $articles : [],
                'tag_category' => $category->name,
                'tag_parent_category' => $category->parent ? $category->parent->name : '',
                'url' => route('site.json.articles')])
            @endcomponent



            @component('layouts.components.carousel.products', ['products' => $news, 'id' => 'product-news',
                'class' => 'part', 'title' => __('Newest Products')])
            @endcomponent
        @endif


        @if ($meta && $meta->description_bottom)
            <div class="description-bottom mt-5">
                {!! $meta->description_bottom !!}
            </div>
        @endif
    </div>

@endsection
--}}

