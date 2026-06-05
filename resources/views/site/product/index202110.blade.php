@php use App\Helpers\Helper; @endphp
@extends('layouts.front')

@section('content')
    {{-- breadcrumb --}}
    <div class="{{Helper::device('isDesktop') ? 'container  p-0' : 'container'}}">
        @component('layouts.components.breadcrumb', ['items_202110' => $breadcrumb])@endcomponent
    </div>
    {{-- product-images-detail-chart --}}
    <div class="container p-0 position-relative overflow-hidden" style="min-height: 348px;">
        @can('update', 'App\Models\Product')
            <a href="{{route('admin.products.edit',$product->id)}}" style="left: 15px"
               class="btn btn-danger mt-0 mb-2 position-absolute">ویرایش محصول</a>
        @endcan
        <div class="product-images-detail-chart bg-white shadow-sm rounded">
            {{-- product-images --}}
            <div class="product-images">
                <product-images :images="{{ json_encode($images) }}" title="{{ $product->name }}">
                    <div slot="image">
                        <div class="product-images-main d-flex justify-content-center align-items-center">
                            @if (isset($image))
                                <picture style="background: #eeeeee;">
                                    <source srcset="{{ $image->url['medium_webp'] }}" type="image/webp">
                                    <source srcset="{{ $image->url['medium'] }}" type="image/jpeg">
                                    <img src="{{ $image->url['medium'] }}" alt="{{ $product->name }}"
                                         width="290"
                                         height="266" loading="eager" decoding="async">
                                </picture>
                            @endif
                        </div>
                        <div class="product-images-thumb"></div>
                        <div class="clearfix"></div>
                    </div>
                </product-images>
            </div>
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
                        <span class="part-number">Part No. {{ $product->part_number }}</span>
                    @endif
                </div>

                <div class="product-min-price-1">
                    <product-button-sellers :product-id="{{ $product->id }}"></product-button-sellers>
                </div>

                {{--primary-attributes--}}
                @if ($primary_attributes->count())
                    <div class="product-primary-attribute">
                        <div class="text-center row font-weight-bold mt-3 ml-0 mr-0">
                            @foreach($primary_attributes as $attr)
                                @if ($loop->index <= 3)
                                    <div
                                            @if(count($primary_attributes) === 4)
                                            class="col-xx-3 col-el-3 col-xl-6 col-tm-6 col-md-3 col-sm-6 mt-2 pt-0 pb-0 pr-1 pl-1"
                                            @elseif(count($primary_attributes) === 3)
                                            class="col-xx-4 col-el-4 col-xl-6 col-tm-6 col-md-4 col-sm-6 mt-2 pt-0 pb-0 pr-1 pl-1"
                                            @else
                                            class="col-xx-6 col-el-6 col-xl-6 col-tm-6 col-md-6 col-sm-6 mt-2 pt-0 pb-0 pr-1 pl-1"
                                            @endif
                                    >
                                        <div class="rounded border">
                                            <div class="primary-attribute-name">{{ $attr->c_label }}</div>
                                            <div class="primary-attribute-value"
                                                 dir="{{ !$attr->rtl ? 'ltr' : '' }}">{{ $attr->value }}</div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            {{-- product-chart --}}
            @if(Helper::device('isDesktop'))
                <div class="product-chart p-2 pr-4 pl-0">
                    <product-chart
                            :product="{{ json_encode(['id' => $product->id, 'name' => $product->name, 'category' => ['name' => $category->name], 'brand' => ['name' => $brand->name]]) }}">
                        <div slot="loading">
                            <div class="buttons text-right"></div>
                            <div class="chart shadow-sm1 rounded">
                                <img src="{{ asset('images/diagram.jpg') }}" width="248" height="216"
                                     alt="نمودار قیمت">
                            </div>
                        </div>
                    </product-chart>
                </div>
            @endif
        </div>
    </div>
    @if (isset($has_banner) && $has_banner)
        {{-- banners --}}
        <div class="container p-0 banners-container" style="min-height: 170px;">
            <div id="banners-position-14">
                <banners v-if="$root.lazy2_loaded" :items="$root.banners"></banners>
            </div>
        </div>
    @endif
    @if (isset($has_it_takhfif) && $has_it_takhfif)
        {{-- it-takhfif --}}
        <div class="it-takhfif mb-3 mt-2" style="height: 263px">
            <div class="it-takhfif-bg container">
                <it-takhfif v-if="$root.lazy2_loaded" :items="$root.it_takhfif"></it-takhfif>
            </div>
        </div>
    @endif
    <div class="container p-0">
        {{-- same-products --}}
        {{--        {{'same-products'}}--}}
        <product-same-products :title="'کالاهای مشابه {{$product->category->name . ' '.$product->brand->page_title}} '" v-if="$root.lazy4_loaded && $root.same_products.length"
                               :products="$root.same_products"
                               class="mb-3 mt-3">
        </product-same-products>

        {{-- info --
        <div class="bg-white shadow-sm rounded p-3 text-primary-1 product-warning mb-3 mt-3">
            <span class="it it-warning-yellow"></span>
            آی تی بازار، قیمت روز بازار و منابع فروش را معرفی نموده و مسئولیتی بابت معاملات انجام شده ندارد.
            لطفا قبل از
            واریز وجه تمامی جوانب خرید امن اینترنتی یا فیزیکی را در نظر بگیرید.
        </div>
        {{-- buttons --}}
        <div style="height: 70px;" id="product_buttons">
            <product-buttons
                    :has-description="{{ json_encode(isset($description) && $description && $description->description) }}"
                    :has-attributes="{{ json_encode(count($attributes) > 0) }}"
                    :users_score_count="{{ json_encode($product->users_score_count) }}">
            </product-buttons>
        </div>
        <div class="scroll-anchor">
            <span id="pricesAnchor" class="anchor-point"></span>
        </div>
        {{-- prices --}}
        <div id="prices">
            <div class="accordion mb-3" id="accordion-prices" style="min-height:{{ $priceHeight }}px;">
                @if ($role == 'A')
                    <suspend-price :user="{{ json_encode(['role' => $user->role]) }}"></suspend-price>
                @endif

                <div id="prices-collapseOne" aria-labelledby="headingOne"
                     data-parent="#accordion-prices">
                    @if(count($online_prices))
                        @component('site.product.components.prices', [
            'type' => 'online',
            'productName' => $product->name,
            'canSuspend' => $role == 'A',
            'canEdit' => $role == 'A',
            'direction' => 'desc',
            'sortField' => 'online-data-updated-timestamp-desc',
            'prices' => $online_prices,
            'realTime' => $real_time,
            'isDesktop' => Helper::device('isDesktop'),
            'canReport' => $role != 'G'
        ])
                        @endcomponent
                    @endif
                    @if(count($offline_prices))
                        @component('site.product.components.prices', [
    'type' => 'offline',
    'productName' => $product->name,
    'canSuspend' => $role == 'A',
    'canEdit' => $role == 'A',
    'direction' => 'desc',
    'sortField' => 'offline-data-updated-timestamp-desc',
    'prices' => $offline_prices,
    'realTime' => $real_time,
    'isDesktop' => Helper::device('isDesktop'),
    'canReport' => $role != 'G'
    ])
                        @endcomponent
                    @endif
                </div>

            </div>
        </div>
        {{-- description --}}
        @if ((isset($description) && $description && $description->description) || $primary_attributes->count() || (isset($pros_and_cons) && count($pros_and_cons)))
            <div id="description" class="product-description">
                <div class="scroll-anchor">
                    <span id="descriptionAnchor" class="anchor-point"></span>
                </div>
                <div class="shadow-sm bg-white rounded mb-3 dsc p-4">
                    <h2 class="product-box-title text-danger mb-4" id="description">
                        <i class="it it-review mr-1"></i> نقد و بررسی
                        <span class="text-secondary"> {{ $product->name }}</span>
                    </h2>
                    <div class="line-box mb-4"></div>
                    @if ($primary_attributes->count())
                        <div class="primary-attributes row text-center mb-4">
                            @foreach($primary_attributes as $attr)
                                <div
                                        @if(count($primary_attributes) === 4)
                                        class="col-xx-3 col-el-3 col-xl-6 col-tm-6 col-md-3 col-sm-6 mt-2 p-0"
                                        @elseif(count($primary_attributes) === 3)
                                        class="col-xx-4 col-el-4 col-xl-6 col-tm-6 col-md-4 col-sm-6 mt-2 p-0"
                                        @else
                                        class="col-xx-6 col-el-6 col-xl-6 col-tm-6 col-md-4 col-sm-6 mt-2 p-0"
                                        @endif
                                >

                                    <div class="primary-attribute w-100">
                                        <div class="primary-attribute-icon">
                                            <i class="it it-{{ $attr->c_icon }}"></i>
                                        </div>
                                        <div>
                                            <div class="primary-attribute-name">{{ $attr->c_label }}</div>
                                            <div class="primary-attribute-value"
                                                 dir="{{ !$attr->rtl ? 'ltr' : '' }}">{{ $attr->value }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                <!----------------------->
                    @if(isset($description) && $description)
                        {!! $description->description !!}
                    @endif
                <!----------------------->
                    @if (isset($pros_and_cons) && (count($pros_and_cons['pros']) || count($pros_and_cons['cons'])))
                        <pros-and-cons :pros-and-cons="'{{json_encode($pros_and_cons)}}'"/>
                    @endif
                </div>
            </div>
        @endif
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
                   target="_blank" class="btn btn-danger ca-br-a shadow-sm">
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
                    <h2 class="product-box-title text-danger" id="attributes">
                        <i class="it it-specificities mr-1"></i>مشخصات فنی
                        <span class="text-secondary">{{ $product->name }}</span>
                    </h2>
                    <div class="row">
                        @foreach ($attributes as $g_cfield)
                            <div class="col-12">
                                <hr/>
                            </div>
                            @php
                                $show_g_lable = ($g_cfield['label'] && $g_cfield['label'] !== '-' || ($g_cfield['nickname'] && count($attributes) > 1));
                            @endphp
                            @if ($show_g_lable)
                                <div class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-2 g-label">
                                    {{ $g_cfield['label'] !== '-' ? $g_cfield['label'] : $g_cfield['nickname'] }}
                                </div>
                            @endif
                            <div class="{{ $show_g_lable ? 'col-xx-10 col-el-10 col-xl-10 col-lg-10 col-md-10' : 'col-12' }}">
                                <div class="row">
                                    @foreach ($g_cfield['cfields'] as $cfield)
                                        <div class="col-xx-3 col-el-3 col-xl-3 col-lg-4 c-label">
                                            <i class="it it-dot mr-2"></i> {{ $cfield['label'] }}
                                        </div>
                                        <div class="col-xx-9 col-el-9 col-xl-9 col-lg-8 c-value"
                                             dir="{{ !$cfield['rtl'] ? 'ltr' : '' }}">
                                            {{ $cfield['value'] }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        {{-- faqs --}}
        <div class="bg-white shadow-sm rounded p-4 mb-3">
            <h3 class="product-box-title text-danger">
                <i class="it it-cart-2 mr-1"></i>پرسش های متداول
                <span class="text-secondary">{{ $product->name }}</span>
            </h3>
            @if (isset($faqs) && count($faqs) > 0)
                <div class="accordion product-faqs dsc" id="product-faqs">
                    @foreach ($faqs as $index => $faq)
                        <div class="shadow-sm mb-3 product-faq rounded">
                            <div id="faq-h-{{ $index }}">
                                <h4 class="mb-0">
                                    <button class="btn btn-lg btn-block text-left {{ $index === 0 ? '' : 'collapsed' }}"
                                            type="button"
                                            data-toggle="collapse" data-target="#collapse-{{ $index }}"
                                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                            aria-controls="collapse-{{ $index }}">
                                        <span class="num-fa">{{ $index + 1 }}.</span> {{ $faq['question'] }}

                                        <i class="it float-right it-circle"></i>
                                    </button>
                                </h4>
                            </div>

                            <div id="collapse-{{ $index }}" class="collapse {{ $index === 0 ? 'show' : '' }}"
                                 aria-labelledby="faq-h-{{ $index }}" data-parent="#product-faqs">
                                <div class="pt-0 pb-3 pl-4 pr-3">
                                    {{ $faq['answer'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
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
        </div>
        {{-- category-brand-prices-link --}}
        <div class="text-center mb-3">
            {{-- <a href="{{ route('site.category.brand.prices',
                        ['category_id' => $product->category_id, 'brand_id' => $product->brand_id,
                        'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
               style="max-width:100%;"
               class="btn btn-danger text-white text-truncate shadow ca-br-a" target="_blank">
                لیست قیمت {{ $category->name }} {{ $brand->name }}
            </a> --}}
        </div>
        {{-- comments --}}
        <div class="scroll-anchor">
            <span id="commentsAnchor" class="anchor-point"></span>
        </div>


        <div id="product-comments" class="bg-white shadow-sm rounded p-4 mb-3">
            @include('site.product.components.comments', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'users_score_average' => $product->users_score_average,
                'users_score_count' => $product->users_score_count,
                'score_1_count' => $product->score_1_count,
                'score_2_count' => $product->score_2_count,
                'score_3_count' => $product->score_3_count,
                'score_4_count' => $product->score_4_count,
                'score_5_count' => $product->score_5_count,
            ],
            'isDesktop' => Helper::device('isDesktop'),
            'comments' => $comments,
            'user' => json_encode(isset($user) ? ['name' => $user->name, 'email' => $user->email] : null)
        ])
        </div>
        {{-- related-products && top-products --}}
        <div style="min-height: 600px;">
            <div v-if="$root.lazy2_loaded && $root.related_top_products.length" id="related-top-products"
                 class="tab-products mt-4">
                <tab-products :tabs="$root.related_top_products"></tab-products>
            </div>
        </div>
        {{-- related-articles --}}
        {{-- <div id="related-articles">
            <related-articles
                    :parent-category-name="'{{ $category->parent->name }}'"
                    :category-name="'{{ $category->name }}'"
                    :title="'{{ 'مقالات مرتبط با' . ' ' . $category->name . ' ' . $brand->page_title }}'">
            </related-articles>
        </div> --}}
    </div>
    @if($faqs->count())
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                @foreach($faqs as $key => $faq)
                {
                    "@type": "Question",
                    "name": "{{$faq->question}}",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "{{$faq->answer}}"
                        }
                    }
                    @if($key + 1 < $faqs->count())
                    ,











                @endif
            @endforeach
            ]
        }











        </script>
    @endif
    <script type="application/ld+json">
            {
                "@context": "http://schema.org",
                "@type": "Product",
                "description": "{{$product['meta_description']}}",
                "name": "{{$product['name']}}",
                "alternateName": "{{$product['title']}}",
                "sku": "{{$product['id']}}",
                "brand": {
                    "@type": "Brand",
                    "name": "{{$brand->name}}"
                },
                @if(!$old && !$last_price)
            @if(count($all_prices))
                "offers": {
                    "@type": "AggregateOffer",
                    "lowPrice": {{$min_price * 10}},
                            "highPrice": {{$max_price * 10}},
                            "priceCurrency": "IRR",
                            "itemCondition": "https://schema.org/NewCondition",
                            "availability": "{{"https://schema.org/". ($old ? 'OutOfStock' : 'InStock')}}",
                            "offerCount": {{count($all_prices)}},
                            "priceValidUntil": "{{$prices_valid_until}}",
                            "offers": [
                                @foreach($all_prices as $key => $price)
                    {
                        "@type": "Offer",
                        "price": {{$price['amount'] * 10}},
                                        "priceCurrency": "IRR",
                                        "name": "{{$price['store']}}",
                                        "itemCondition": "http://schema.org/NewCondition",
                                        "availability": "http://schema.org/InStock",
                                        "url": "{{\Illuminate\Support\Facades\URL::to('/'). 'p_' .$product['id'] . '.aspx'}}"
                                    }
                                    @if($key + 1 < count($all_prices))
                        ,











                    @endif
                @endforeach
                ]
            },











            @else
                "offers" : {
                    "@type": "Offer",
                    "availability": "https://schema.org/OutOfStock",
                    "price": "{{$last_price * 10}}",
                            "priceCurrency": "IRR",
                            "url": "{{\Illuminate\Support\Facades\URL::to('/'). 'p_' .$product['id'] . '.aspx'}}"
                        },











            @endif
        @endif
        @if($product['part_number'])
            "mpn": "{{$product['part_number']}}",











        @endif
        @if(count($images))
            "image" : [
@foreach($product['images'] as $key => $image)
                "{{$image['url']['original']}}"
                            @if($key + 1 < count($product['images']))
                    ,











                @endif
            @endforeach
            ],











        @endif
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": {{$product['users_score_average']}},
                    "ratingCount": {{$product['users_score_count']}}
        },
        "review": [
@foreach ($comments as $key => $comment)
            {
                "@type": "Review",
                "author": {
                    "@type": "Person",
                    "name": "{{$comment['name']}}",
                                "datePublished": "{{$comment['date_en']}}",
                                "reviewRating": {
                                    "@type": "Rating",
                                    "bestRating": 5,
                                    "ratingValue": {{$comment['score']}},
                                    "worstRating": 0
                                }
                            },
                            "description": "{{$comment['text']}}"
                        }
                        @if($key + 1 < count($comments))
                ,











            @endif
        @endforeach
        ]
    }
{{--            {!! json_encode($json_data) !!}--}}
    </script>
    <product
            :product="{{
                    json_encode(['id' => $product->id,
                        'name' => $product->name,
                        'title' => $product->title,
                        'meta_description' => $product->meta_description,
                        'users_score_count' => $product->users_score_count,
                        'users_score_average' => $product->users_score_average
                    ]) }}"
            :brand="{{ json_encode(['name' => $brand->name]) }}" :images="{{ json_encode($images) }}">
    </product>

@endsection