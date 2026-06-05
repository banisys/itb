@extends('layouts.front')

@section('content')
    <div class="container">
        {{-- breadcrumb --}}
        @component('layouts.components.breadcrumb', ['items_202110' => $breadcrumb])@endcomponent
        {{-- breadcrumb --}}
    </div>
    <div class="container overflow-hidden" style="min-height: 317px;">
        {{-- product-images-detail-chart --}}
        <div class="product-images-detail-chart bg-white shadow-sm rounded mb-3">

            {{-- product-images --}}
            <div class="product-images">
                <product-images :images="{{ json_encode($images) }}" title="{{ $product->name }}">
                    <div slot="image">
                        <div class="product-images-main">
                            @if (isset($image))
                                <picture>
                                    <source srcset="{{ $image->url['medium_webp'] }}" type="image/webp">
                                    <source srcset="{{ $image->url['medium'] }}" type="image/jpeg">
                                    <img src="{{ $image->url['medium'] }}" alt="{{ $product->name }}"
                                         width="328"
                                         height="301" loading="eager" decoding="async">
                                </picture>
                            @endif
                        </div>
                        <div class="product-images-thumb"></div>
                        <div class="clearfix"></div>
                    </div>
                </product-images>
            </div>
            {{-- product-images --}}

            {{-- product-detail --}}
            <div class="product-detail">
                <h1 class="page-title mb-0">
                    {{ $product->name }}
                </h1>
                <div class="product-title mb-1">{{ $product->title }}</div>

                <div class="{{ $primary_attributes->count() ? 'mb-3' : 'mb-5'}}">
                    <a href="{{ $category->link }}"
                       class="btn btn-primary btn-sm mr-2">{{ $category->name }}</a>
                    <a href="{{ route('site.category.brand.products', ['category_id' => $category->id, 'brand_id' => $brand->id]) }}"
                       class="btn btn-primary btn-sm"
                       title="{{ $category->name . ' ' . $brand->page_title }}">
                        {{ $brand->name }}
                    </a>
                    @if ($product->part_number)
                        <span class="part-number">Part NO.: {{ $product->part_number }}</span>
                    @endif
                </div>

                <product-button-sellers :product-id="{{ $product->id }}"></product-button-sellers>

                @if ($primary_attributes->count())
                    <div class="primary-attributes text-center font-weight-bold">
                        @foreach($primary_attributes as $attr)
                            @if ($loop->index <= 3)
                                <div class="primary-attribute rounded shadow-sm1">
                                    <div class="primary-attribute-name">{{ $attr->c_shortname }}</div>
                                    <div class="primary-attribute-value en">{{ $attr->shortvalue }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
            {{-- product-detail --}}

            {{-- product-chart --}}
            <div class="product-chart">
                <product-chart v-if="$root.product.lazy1_loaded"
                               :is-favorite="$root.product.is_favorite"
                               :price="{{ json_encode($price) }}"
                               :product="{{ json_encode(['id' => $product->id, 'name' => $product->name, 'category' => ['name' => $category->name], 'brand' => ['name' => $brand->name]]) }}"
                               :prices-snapshot="$root.product.prices_snapshot"
                               :btn-edit-price="{{ json_encode($role == 'S') }}">
                    <div slot="loading">
                        <div class="buttons text-right"></div>
                        <div class="chart shadow-sm1 rounded">
                            <img src="{{ asset('images/diagram.jpg') }}" width="248" height="216">
                        </div>
                    </div>
                </product-chart>
            </div>
            {{-- product-chart --}}
        </div>
        {{-- product-images-detail-chart --}}
    </div>

    <product
            :product="{{ json_encode(['id' => $product->id, 'name' => $product->name, 'title' => $product->title, 'meta_description' => $product->meta_description, 'users_score_count' => $product->users_score_count, 'users_score_average' => $product->users_score_average]) }}"
            :brand="{{ json_encode(['name' => $brand->name]) }}" :images="{{ json_encode($images) }}">
        <div slot-scope="main">
            <div class="container overflow-hidden" style="min-height: 317px;">
                {{-- product-images-detail-chart --}}
                <div class="product-images-detail-chart bg-white shadow-sm rounded mb-3">

                    {{-- product-images --}}
                    <div class="product-images">
                        <product-images :images="{{ json_encode($images) }}" title="{{ $product->name }}">
                            <div slot="image">
                                <div class="product-images-main">
                                    @if (isset($image))
                                        <picture>
                                            <source srcset="{{ $image->url['medium_webp'] }}" type="image/webp">
                                            <source srcset="{{ $image->url['medium'] }}" type="image/jpeg">
                                            <img src="{{ $image->url['medium'] }}" alt="{{ $product->name }}"
                                                 width="328"
                                                 height="301" loading="eager" decoding="async">
                                        </picture>
                                    @endif
                                </div>
                                <div class="product-images-thumb"></div>
                                <div class="clearfix"></div>
                            </div>
                        </product-images>
                    </div>
                    {{-- product-images --}}

                    {{-- product-detail --}}
                    <div class="product-detail">
                        <h1 class="page-title mb-0">
                            {{ $product->name }}
                        </h1>
                        <div class="product-title mb-1">{{ $product->title }}</div>

                        <div class="{{ $primary_attributes->count() ? 'mb-3' : 'mb-5'}}">
                            <a href="{{ $category->link }}"
                               class="btn btn-primary btn-sm mr-2">{{ $category->name }}</a>
                            <a href="{{ route('site.category.brand.products', ['category_id' => $category->id, 'brand_id' => $brand->id]) }}"
                               class="btn btn-primary btn-sm"
                               title="{{ $category->name . ' ' . $brand->page_title }}">
                                {{ $brand->name }}
                            </a>
                            @if ($product->part_number)
                                <span class="part-number">{{ $product->part_number }}</span>
                            @endif
                        </div>

                        <product-button-sellers :product-id="{{ $product->id }}"></product-button-sellers>

                        @if ($primary_attributes->count())
                            <div class="primary-attributes text-center font-weight-bold">
                                @foreach($primary_attributes as $attr)
                                    @if ($loop->index <= 3)
                                        <div class="primary-attribute rounded shadow-sm1">
                                            <div class="primary-attribute-name">{{ $attr->c_shortname }}</div>
                                            <div class="primary-attribute-value en">{{ $attr->shortvalue }}</div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                    {{-- product-detail --}}

                    {{-- product-chart --}}
                    <div class="product-chart">
                        <product-chart :is-favorite="main.is_favorite"
                                       :price="{{ json_encode($price) }}"
                                       :product="{{ json_encode(['id' => $product->id, 'name' => $product->name, 'category' => ['name' => $category->name], 'brand' => ['name' => $brand->name]]) }}"
                                       :prices-snapshot="main.prices_snapshot"
                                       :btn-edit-price="{{ json_encode($role == 'S') }}">
                            <div slot="loading">
                                <div class="buttons text-right">

                                </div>
                                <div class="chart shadow-sm1 rounded">
                                    <img src="{{ asset('images/diagram.jpg') }}" width="248" height="216">
                                </div>
                            </div>
                        </product-chart>
                    </div>
                    {{-- product-chart --}}
                </div>
                {{-- product-images-detail-chart --}}
            </div>

            @if ($has_banner)
                {{-- banners --}}
                <div class="container">
                    <div id="banners-position-14">
                        <banners :banners="$root.shuffle(main.banners).slice(0, 2)" class="mb-2"></banners>
                    </div>
                </div>
                {{-- banners --}}
            @endif


            @if ($has_it_takhfif)
                {{-- it-takhfif --}}
                <div class="it-takhfif mb-3">
                    <div class="it-takhfif-bg container">
                        <it-takhfif :items="main.it_takhfif"></it-takhfif>
                    </div>
                </div>
                {{-- it-takhfif --}}
            @endif

            <div class="container" style="min-height: 100vh">

                {{-- info --}}
                <div class="bg-white shadow-sm rounded p-3 font-weight-bold text-primary-1 product-warning mb-3">
                    <span class="it it-warning-yellow"></span>
                    آی تی بازار، قیمت روز بازار و منابع فروش را معرفی نموده و مسئولیتی بابت معاملات انجام شده ندارد.
                    لطفا قبل از
                    واریز وجه تمامی جوانب خرید امن اینترنتی یا فیزیکی را در نظر بگیرید.
                </div>
                {{-- info --}}

                {{-- buttons --}}
                <div :class="['product-buttons text-center rounded shadow-sm', (main.online_prices.length || main.offline_prices.length ? 'bg-light-blue' : 'bg-white'), '@if (1==1) pb-4 @else mb-3 @endif']">
                    <div class="shadow bg-white">
                        <div class="row no-gutters">
                            <div @click.prevent="go2('#onlinePricesAnchor')" class="col btn"
                                 :class="['active', (!main.online_prices.length ? 'disabled' : '')]">
                                فروشگاه های اینترنتی
                            </div>
                            <div @click.prevent="go2('#offlinePricesAnchor')" class="col btn"
                                 :class="[(!main.offline_prices.length ? 'disabled' : '')]">
                                فروشگاه های فیزیکی
                            </div>
                            <div @click.prevent="go2('#descriptionAnchor')"
                                 class="col btn">
                                نقد و بررسی
                            </div>
                            <div @click.prevent="go2('#attributesAnchor')"
                                 class="col btn">
                                مشخصات فنی
                            </div>
                            <div @click.prevent="go2('#commentsAnchor')"
                                 class="col btn">
                                دیدگاه کاربران
                            </div>
                        </div>
                    </div>
                </div>
                {{-- buttons --}}

            <!--<div class="form-control" v-text="main.min_price"></div>
                <div class="form-control" v-text="main.max_price"></div>-->

                <div class="scroll-anchor">
                    <span id="pricesAnchor" class="anchor-point"></span>
                </div>

                <div id="prices">
                    <div class="accordion" id="accordion-prices">
                        @if ($role == 'A')
                            <suspend-price :user="{{ json_encode(['role' => $user->role]) }}"></suspend-price>
                        @endif

                        <product-prices-old-title product-name="{{ $product->name }}"></product-prices-old-title>

                        <div id="prices-collapseOne" :class="[ main.old ? 'collapse' : '']" aria-labelledby="headingOne"
                             data-parent="#accordion-prices">

                            {{-- online-prices --}}
                            <product-prices type="online" product-name="{{ $product->name }}"
                                            :can-suspend="{{ json_encode($role == 'A') }}"
                                            :prices="main.online_prices"
                                            :can-report="{{ json_encode($role != 'G') }}"></product-prices>
                            {{-- online-prices --}}

                            {{-- offline-prices --}}
                            <product-prices type="offline" product-name="{{ $product->name }}"
                                            :can-suspend="{{ json_encode($role == 'A') }}"
                                            :prices="main.offline_prices"
                                            :can-report="{{ json_encode($role != 'G') }}"></product-prices>
                            {{-- offline-prices --}}
                        </div>
                    </div>
                </div>

                {{-- description --}}
                @if (isset($description))
                    <div id="description" class="product-description">
                        <div class="scroll-anchor">
                            <span id="descriptionAnchor" class="anchor-point"></span>
                        </div>

                        <div class="shadow-sm bg-white rounded mb-3 dsc p-4">
                            <h2 class="product-box-title text-danger">
                                <i class="it it-review mr-1"></i> نقد و بررسی
                                <span class="text-secondary"> {{ $product->name }}</span>
                            </h2>

                            @if ($primary_attributes->count())
                                <div class="primary-attributes text-center mb-4">
                                    @foreach($primary_attributes as $attr)
                                        <div class="primary-attribute">
                                            <div class="primary-attribute-icon">
                                                <i class="it it-{{ $attr->c_icon }}"></i>
                                            </div>
                                            <div>
                                                <div class="primary-attribute-name">{{ $attr->c_shortname }}</div>
                                                <div class="primary-attribute-value en">{{ $attr->shortvalue }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {!! $description->description !!}
                        </div>
                    </div>
                @endif
                {{-- description --}}

                <div class="text-center mb-3">
                    @if ($category->id === 85)
                        {{-- <h3>
                            <a href="{{ route('site.category.brand.prices',
                                    ['category_id' => $product->category_id, 'brand_id' => $product->brand_id,
                                    'categorybrand_aliases' => $category->alias . $brand->alias]) }}" target="_blank"
                               class="btn btn-danger font-weight-bold shadow-sm">
                                قیمت {{ $product->category->name }} {{ $product->brand->page_title }}
                            </a>
                        </h3> --}}
                    @else
                        <a href="{{ route('site.category.brand.products',
                                    ['category_id' => $product->category_id, 'brand_id' => $product->brand_id]) }}"
                           target="_blank" class="btn btn-danger font-weight-bold shadow-sm">
                            قیمت {{ $product->category->name }} {{ $product->brand->page_title }}
                        </a>
                    @endif
                </div>

                {{-- attributes --}}
                @if (count($attributes))
                    <div class="product-attributes">
                        <div class="scroll-anchor">
                            <span id="attributesAnchor" class="anchor-point"></span>
                        </div>

                        <div class="shadow-sm bg-white rounded mb-3 p-4">
                            <h2 class="product-box-title text-danger">
                                <i class="it it-specificities mr-1"></i>مشخصات فنی
                                <span class="text-secondary">{{ $product->name }}</span>
                            </h2>

                            <div class="row">
                                @foreach ($attributes as $g_cfield)
                                    <div class="col-12">
                                        <hr/>
                                    </div>
                                    <div class="col-xx-2 g-label">
                                        {{ $g_cfield['label'] }}
                                    </div>
                                    <div class="col-xx-10">
                                        <div class="row">
                                            @foreach ($g_cfield['cfields'] as $cfield)
                                                <div class="col-xx-3 c-label">
                                                    <i class="it it-dot mr-2"></i> {{ $cfield['label'] }}
                                                </div>
                                                <div class="col-xx-9 c-value">
                                                    {{ $cfield['value'] }}
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{--@if (count($attributes) > 1)
                                        <div class="font-weight-bold text-dark p-3 m-1">{{ $g_cfield['label'] }}</div>
                                    @endif

                                    <div class="row no-gutters">
                                        @foreach ($g_cfield['cfields'] as $cfield)
                                            @php
                                                $bg = ($loop->index % 2) ? 'bg-light-gray' : '';
                                            @endphp
                                            <div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-3 col-sm-3 col-tm-3 col-3 {{ $bg }}">
                                                <div class="cfield-item-label p-2">
                                                    {{ $cfield['label'] }}
                                                </div>
                                            </div>
                                            <div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-9 col-sm-9 col-tm-9 col-9 {{ $bg }}">
                                                <div class="cfield-item-value p-2">
                                                    {{ $cfield['value'] }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    --}}
                                @endforeach
                            </div>

                        </div>
                    </div>
                @endif
                {{-- attributes --}}

                {{-- faqs --}}
                <div v-if="main.faqs.length" class="bg-white shadow-sm rounded p-4 mb-3">
                    <h3 class="product-box-title text-danger">
                        <i class="it it-cart-2 mr-1"></i>سؤال های متداول
                        <span class="text-secondary">{{ $product->name }}</span>
                    </h3>
                    <product-faqs :faqs="main.faqs"></product-faqs>
                </div>
                {{-- faqs --}}

                {{-- buy-methods --}}
                <div class="bg-white shadow-sm rounded p-4 mb-3 dsc">
                    <h3 class="product-box-title text-danger">
                        <i class="it it-cart-2 mr-1"></i>روش خرید
                        <span class="text-secondary">{{ $product->name }}</span>
                    </h3>
                    <p>شما می توانید جهت خرید {{ $product->name }} به دو روش اقدام نمایید:</p>
                    <ol>
                        <li>خرید از فروشگاه های اینترنتی</li>
                        <li> خرید حضوری و تلفنی از فروشگاه های فیزیکی بازار</li>
                    </ol>

                    <div>
                        قبل از خرید {{ $category->name }} {{ $brand->page_title }}، به اصالت و گارانتی کالا دقت کنید.
                        @if (count($guaranties))
                            در حال حاضر، {{ count($guaranties) > 1 ? 'برخی از' : '' }}
                            گارانتی {{ count($guaranties) > 1 ? 'های' : '' }}
                            محبوب {{ $category->name }} {{ $brand->name }} در سایت آی تی بازار،
                            <a href="{{ $guaranties[0]->link }}" title="گارانتی {{ $guaranties[0]->name }}"
                               target="_blank">
                                گارانتی {{ $guaranties[0]->name }}</a>{!! count($guaranties) >= 2 ? (count($guaranties) > 2 ? '، ' : ' و ') . '<a href="'.$guaranties[1]->link.'" title="گارانتی '.$guaranties[1]->name.'" target="_blank">' . $guaranties[1]->name . '</a>' : '' !!}
                            {!! count($guaranties) >= 3 ? ' و ' . '<a href="' .$guaranties[2]->link. '" title="گارانتی ' . $guaranties[2]->name . '" target="_blank">' . $guaranties[2]->name . '</a>' : '' !!}
                            است.
                        @endif
                    </div>
                    <div>
                        سایت آی تی بازار هیچگونه مبلغی را به عنوان کمیسیون فروش از فروشگاه های معرفی شده دریافت نمی کند
                        و
                        تمامی خدمات آی تی بازار برای خریداران رایگان است. درآمد آی تی بازار صرفا از محل تبلیغات فروشگاه
                        ها
                        تامین می شود.
                    </div>
                    <div>با مطالعه <a
                                href="https://www.itbazar.com/mag/%D8%B1%D8%A7%D9%87%D9%86%D9%85%D8%A7%DB%8C-%D8%AE%D8%B1%DB%8C%D8%AF-%D8%A7%DB%8C%D9%86%D8%AA%D8%B1%D9%86%D8%AA%DB%8C-%D8%A7%D9%85%D9%86/"
                                target="_blank" rel=”nofollow”>راهنمای خرید امن</a>، با خیال آسوده معامله کنید.
                    </div>
                </div>
                {{-- buy-methods --}}

                {{-- category-brand-prices-link --}}
                <div class="text-center mb-3">
                    {{-- <a href="{{ route('site.category.brand.prices',
                        ['category_id' => $product->category_id, 'brand_id' => $product->brand_id,
                        'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
                       style="max-width:100%;"
                       class="btn btn-danger text-white text-truncate font-weight-bold shadow" target="_blank">
                        لیست قیمت {{ $category->name }} {{ $brand->name }}
                    </a> --}}
                </div>
                {{-- category-brand-prices-link --}}

                {{-- comments --}}
                <div class="scroll-anchor">
                    <span id="commentsAnchor" class="anchor-point"></span>
                </div>
                <div class="bg-white shadow-sm rounded p-4 mb-3">
                    <product-comments
                            :product="{{ json_encode(['id' => $product->id, 'name' => $product->name, 'users_score_average' => $product->users_score_average, 'users_score_count' => $product->users_score_count, 'score_1_count' => $product->score_1_count, 'score_2_count' => $product->score_2_count, 'score_3_count' => $product->score_3_count, 'score_4_count' => $product->score_4_count, 'score_5_count' => $product->score_5_count]) }}"
                            :comments="main.comments"
                            :user="{{ json_encode(isset($user) ? ['name' => $user->name, 'email' => $user->email] : null) }}"></product-comments>
                </div>
                {{-- comments --}}

                {{-- related-products && top-products --}}
                <div id="related-top-products" class="tab-products mt-4" v-if="main.related_top_products.length">
                    <tab-products :tabs="main.related_top_products"></tab-products>
                </div>
                {{-- related-products && top-products --}}

                {{-- related-articles --}}
                <div id="related-articles">
                    <related-articles title="{{ 'مقالات مرتبط با' . ' ' . $category->name . ' ' . $brand->page_title }}"
                                      :articles="main.articles"></related-articles>
                </div>
                {{-- related-articles --}}
            </div>
        </div>
    </product>
@endsection


{{--


    <div class="text-center text-secondary text-lg mb-3">
        @if ($min_price)
            قیمت از<span class="text-lg num-fa text-custom-green font-weight-bold">
            {{ number_format($min_price->amount) }}
        </span>تومان به بالا
        @else
            ناموجود
        @endif
    </div>

    <div class="text-center">
        @if ($prices_count)
            <span class="btn btn-outline-primary pl-5 pr-5 num-fa btn-lg"
                  @click.prevent="go2('#pricesAnchor')">
                مشاهده فروشگاه ها ({{ $prices_count }})
        </span>
@endif

{{--
@if (!$product->lock_pricing && $canSellerEditPrice === true && isset($tempProduct))
    @if ($sellerPrice)
        <a href="#" class="btn btn-success ml-1"
           @click.prevent="sellerEditPrice({{ json_encode($tempProduct) }}, {{ $sellerPrice->id }}, {{ $sellerPrice->amount }})">
            <i class="fa fa-pencil mr-1"></i>
            ویرایش قیمت
        </a>
    @else
        <a href="#" class="btn btn-success ml-1"
           @click.prevent="sellerEditPrice({{ json_encode($tempProduct) }})">
            <i class="fa fa-pencil mr-1"></i>
            قیمت گذاری
        </a>
    @endif
@endif

</div>


</div>
--}}
