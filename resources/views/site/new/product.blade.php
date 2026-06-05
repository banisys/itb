@extends('layouts.front')

@section('content')

    {{-- breadcrumb --}}
    @component('layouts.components.breadcrumb', ['items_202110' => $breadcrumb])@endcomponent
    {{-- breadcrumb --}}

    <div class="container">
        <div class="">
            <div class="row no-gutters">
                <div class="col col-product-images-box">
                    @if ($images->count())
                        {{-- images --}}
                        <product-images width="290" height="266" :images="{{ json_encode($images) }}"
                                        title="{{ $product->name }}">
                            <div slot="image"><img src="{{ $images[0]->url['medium'] }}" alt="تصویر محصول"></div>
                        </product-images>
                        {{-- images --}}
                    @endif
                </div>
                <div class="col col-product-name-box">
                    <h1 class="page-title mb-0">
                        {{ $product->name }}
                    </h1>
                    <div class="product-title mb-5">{{ $product->title }}</div>

                    @if ($product->users_score_count)
                        @component('layouts.components.stars',
                                ['value' => $product->users_score_average, 'total' => $product->users_score_count])
                        @endcomponent

                        <span class="num-fa text-secondary text-sm ml-2">( {{ $product->users_score_count }} رای )</span>
                    @endif

                    <div class="row product-directory">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                            <div>
                                @lang('Brand'):
                                <a href="{{ route('site.category.brand.products', ['category_id' => $category->id, 'brand_id' => $brand->id]) }}"
                                   title="{{ $category->name . ' ' . $brand->name }}">
                                    {{ $brand->name }}
                                </a>
                            </div>
                            @if ($product->part_number)
                                <div>
                                    پارت نامبر:
                                    {{ $product->part_number }}
                                </div>
                            @endif
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                            @lang('Category'): <a href="{{ $category->link }}">{{ $category->name }}</a>
                        </div>
                    </div>
                    <hr/>
                    @if ($prices['low_price'])
                        <div class="text-custom-green font-weight-bold text-center text-lg">قیمت از
                            <span class="text-lg num-fa"> {{ number_format($prices['low_price']->amount) }} </span>
                            تومان به بالا
                        </div>
                    @endif
                    <div class="text-center mt-4">
                        @if ($prices['prices_online']->count() + $prices['prices_offline']->count())
                            <span class="btn btn-primary pl-5 pr-5 num-fa" @click.prevent="go2('#pricesAnchor')">
                                مشاهده {{ $prices['prices_online']->count() + $prices['prices_offline']->count() }} فروشگاه
                            </span>
                        @endif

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
                @if ($modules['position-12']->count())
                    <div class="col col-product-banner-box">
                        {{-- banners --}}
                        <div id="banners-position-12">
                            <banner api-url="{{ route('site.product', ['product_id' => $product->id, 'ctrl' => 'ajax.banners']) }}"
                                    position="position-12"></banner>
                        </div>
                        {{-- banners --}}

                        {{--
                        @component('layouts.components.banners', ['modules' => $modules, 'position' => 'position-14', 'css_class' => 'mb-4'])
                        @endcomponent
                        --}}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- banners --}}
    @if ($modules['position-14']->count())
        <div class="container mt-4">
            <div id="banners-position-14">
                <banner api-url="{{ route('site.product', ['product_id' => $product->id, 'ctrl' => 'ajax.banners']) }}"
                        position="position-14"></banner>
            </div>

            {{--
            @component('layouts.components.banners', ['modules' => $modules, 'position' => 'position-14', 'css_class' => 'mb-4'])
            @endcomponent
            --}}
        </div>
    @endif
    {{-- banners --}}

    {{-- wonder-suggestions --}}
    @component('layouts.components.wonder-suggestions', ['modules' => $modules, 'css_class' => 'mt-4'])
    @endcomponent
    {{-- wonder-suggestions --}}

    {{-- it-takhfif --}}
    @component('layouts.components.it-takhfif', ['items' => $it_takhfif_banners, 'css_class' => 'mt-4'])
    @endcomponent
    {{-- it-takhfif --}}

    {{-- buttons --}}
    <div class="container mt-4" id="buttons">
        <div class="text-center">
            <div class="shadow-sm bg-white font-weight-bold text-secondary">
                <div class="row no-gutters">
                    <div class="col pt-2 pb-2 text-danger border-right" style="border-bottom: 1px solid #e3342f">
                        <span @click.prevent="go2('#pricesAnchor')" class="btn text-danger font-weight-bold">
                            <i class="it it-store it-lg-fix-v"></i>
                            فروشگاه ها
                            @if ($prices['prices_online']->count() + $prices['prices_offline']->count())
                                {{ ' (' . ($prices['prices_online']->count() + $prices['prices_offline']->count()) . ')' }}
                            @endif
                        </span>
                    </div>
                    <div class="col pt-2 pb-2 border-right">
                        <span @click.prevent="go2('#descriptionAnchor')" class="btn text-secondary font-weight-bold">
                            <i class="it it-description it-lg-fix-v"></i>
                            توضیحات
                        </span>
                    </div>
                    <div class="col pt-2 pb-2 border-right">
                        <span @click.prevent="go2('#cFieldsAnchor')" class="btn text-secondary font-weight-bold">
                            <i class="it it-specificities it-lg-fix-v"></i>
                            مشخصات
                        </span>
                    </div>
                    <div class="col pt-2 pb-2 border-right">
                        <span @click.prevent="go2('#commentsAnchor')" class="btn text-secondary font-weight-bold">
                            <i class="it it-user-feedback it-lg-fix-v"></i>
                            دیدگاه کاربران
                        </span>
                    </div>
                    <div class="col pt-2 pb-2">
                        <span @click.prevent="go2('#buyMethodsAnchor')" class="btn text-secondary font-weight-bold">
                            <i class="it it-bag it-lg-fix-v"></i>
                            روش های خرید
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- buttons --}}

    {{-- prices --}}
    <div class="container mt-4" id="prices">
        <div class="scroll-anchor">
            <a id="pricesAnchor" class="anchor-point"></a>
        </div>

        @if (!$prices['prices_online']->count() && !$prices['prices_offline']->count())
            <div class="alert alert-info">
                کاربر گرامی در 15 روز گذشته هیچ فروشگاهی روی کالای
                {{ $product->name }}
                قیمت گذاری نکرده است.
            </div>
        @endif

        @if ($prices['prices_online']->count() || $prices['prices_offline']->count() || $prices['prices_old']->count())
            @if ($canAdminEditPrice)
                <suspend-price :user="{{ $user }}"></suspend-price>
            @endif

            {{-- online-prices --}}
            @if ($prices['prices_online']->count())
                <h2 class="box-title">
                    <i class="it it-cart it-lg-fix-v text-primary mr-2"></i>
                    <span class="text-black"> فروشگاه های اینترنتی</span>
                    <span class="text-dark"> {{ $product->name }}</span>
                </h2>

                <div id="online-prices" class="mb-4">
                    <div class="shadow-sm bg-white rounded">
                        @component('layouts.components.product-prices',
                            ['prices' => $prices['prices_online'], 'product' => $product, 'canAdminEditPrice' => $canAdminEditPrice, 'cssClass' => 'online-price'])
                        @endcomponent
                    </div>
                </div>
            @endif

            {{-- offline-prices --}}
            @if ($prices['prices_offline']->count())
                <h2 class="box-title">
                    <i class="it it-store it-lg-fix-v text-primary mr-2"></i>
                    <span class="text-black">
                            فروشگاه های
                            @if ($prices['prices_online']->count())
                            حضوری و تلفنی
                        @endif
                        </span>
                    <span class="text-dark"> {{ $product->name }}</span>
                </h2>

                <div id="offline-prices" class="mb-4">
                    <div class="shadow-sm bg-white rounded">
                        @component('layouts.components.product-prices',
                        ['prices' => $prices['prices_offline'], 'product' => $product, 'canAdminEditPrice' => $canAdminEditPrice, 'cssClass' => 'offline-price'])
                        @endcomponent
                    </div>
                </div>
            @endif
            {{-- offline-prices --}}


            {{-- old-prices --}}
            @if (!$prices['prices_online']->count() && !$prices['prices_offline']->count())

                @if ($prices['prices_old']->count())
                    <div class="accordion" id="accordion-old-prices">
                        <div class="card">
                            <div class="card-header" id="accordion-old-prices-heading">
                                <div class="mb-0">
                                    <h3>
                                        <button class="btn text-dark btn-block" type="button" data-toggle="collapse"
                                                data-target="#accordion-old-prices-collapse" aria-expanded="false"
                                                aria-controls="accordion-old-prices-collapse">
                                            @lang('Prices of old products :name', ['name' => $product->name])
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </h3>
                                </div>
                            </div>

                            <div id="accordion-old-prices-collapse" class="collapse"
                                 aria-labelledby="accordion-old-prices-heading"
                                 data-parent="#accordion-old-prices">
                                <div class="card-body">
                                    @component('layouts.components.product-prices',
                                        ['prices' => $prices['prices_old'], 'product' => $product, 'canAdminEditPrice' => $canAdminEditPrice, 'cssClass' => 'old-price'])
                                    @endcomponent
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif


            <div class="alert alert-info mb-4 text-justify">
                <img src="{{ asset('images/mistake.png') }}" style="float: right;margin-top:-5px" width="54" height="43" alt="warning"/>
                <div style="margin: 5px 60px 0 0;">
                    با توجه به نوسانات قیمت کالاهای دیجیتال، مانند {{ $category->name . ' ' . $brand->page_title }}، جهت اطلاع از قیمت دقیق و موجودی،
                    با فروشگاه های معرفی شده تماس حاصل فرمایید.
                    آی تی بازار صرفا منابع فروش را معرفی نموده و مسئولیتی بابت معاملات انجام شده ندارد.
                </div>
                <div class="clearfix"></div>
            </div>
        @endif
    </div>
    {{-- prices --}}

    {{-- description --}}
    <div class="container">
        <div id="description" class="">
            <div class="scroll-anchor">
                <a id="descriptionAnchor" class="anchor-point"></a>
            </div>

            <h2 class="box-title text-black">
                <i class="it it-description text-primary mr-1"></i>
                نقد و بررسی
                <span class="text-dark"> {{ $product->name }}</span>
            </h2>

            <div class="shadow-sm bg-white rounded p-3 dsc">
                @if ($product->productDescription)
                    {!! $product->productDescription->description !!}
                @endif

                @if ($category->id === 85)
                    {{-- <h3 class="text-center">
                        <a href="{{ route('site.category.brand.prices',
                                ['category_id' => $product->category_id, 'brand_id' => $product->brand_id,
                                'categorybrand_aliases' => $category->alias . $brand->alias]) }}" target="_blank">
                            قیمت {{ $product->category->name }} {{ $product->brand->page_title }}
                        </a>
                    </h3> --}}
                @else
                    <div class="text-center font-weight-bold">
                        <a href="{{ route('site.category.brand.products',
                                    ['category_id' => $product->category_id, 'brand_id' => $product->brand_id]) }}"
                           target="_blank">
                            قیمت {{ $product->category->name }} {{ $product->brand->page_title }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    {{-- description --}}



    {{-- new_cfields --}}
    @if (count($new_cfields))
        <div class="container mt-4">
            <div id="cfields" class="">
                <div class="scroll-anchor">
                    <a id="cFieldsAnchor" class="anchor-point"></a>
                </div>
                <h2 class="box-title text-black">
                    <i class="it it-specificities text-primary mr-1"></i>
                    مشخصات فنی
                    <span class="text-dark"> {{ $product->name }}</span>
                </h2>
                <div class="shadow-sm bg-white rounded text-secondary">
                    @foreach ($new_cfields as $g_cfield)
                        @if (count($new_cfields) > 1)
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
                    @endforeach
                </div>
            </div>
        </div>
    @else
        {{-- cfields --
        @if ($cfields->count())
            <div class="container mt-5">
                <div id="cfields" class="">
                    <div class="scroll-anchor">
                        <a id="cFieldsAnchor" class="anchor-point"></a>
                    </div>

                    <h3 class="box-black">
                        <i class="it it-specificities text-primary mr-1"></i>
                        مشخصات
                        <span class="text-dark"> {{ $product->name }}</span>
                    </h3>

                    <div class="shadow-sm bg-white rounded text-secondary">
                        <div class="row no-gutters">
                            @foreach ($cfields as $cfield)
                                @php
                                    $bg = ($loop->index % 2) ? 'bg-light-gray' : '';
                                @endphp
                                <div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-3 col-sm-3 col-tm-3 col-3 {{ $bg }}">
                                    <div class="cfield-item-label p-2">
                                        {{ $cfield->label }}
                                    </div>
                                </div>
                                <div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-9 col-sm-9 col-tm-9 col-9 {{ $bg }}">
                                    <div class="cfield-item-value p-2">
                                        {{ $cfield->pivot->value }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
        {{-- cfields --}}
    @endif
    {{-- new_cfields --}}



    {{-- faq --}}
    @if ($faqs->count())
        <div class="container mt-5">
            <div id="faq">
                <h3 class="box-title text-black">
                    پرسش و پاسخ متداول در مورد
                    <span class="text-dark"> {{ $product->name }}</span>
                </h3>

                <div class="shadow-sm bg-white rounded p-3">
                    <ol>
                        @foreach($faqs as $faq)
                            <li>
                                <p class="q">{{ $faq->question }}</p>
                                <p class="a">{!! $faq->answer !!}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    @endif
    {{-- faq --}}


    {{-- category-prices-link --}}
    <div class="container mt-5">
        <div id="category-prices-link">
            <h3 class="box-title text-black">
                <i class="it it-list text-primary mr-1"></i>
                لیست قیمت
                <span class="text-dark"> {{ $category->name }} {{ $brand->name }}</span>
            </h3>

            <div class="shadow-sm bg-white rounded p-3 text-center">
                {{-- <a href="{{ route('site.category.brand.prices',
                ['category_id' => $product->category_id, 'brand_id' => $product->brand_id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
                   style="max-width:100%;"
                   class="btn btn-primary text-white text-truncate font-weight-bold" target="_blank">
                    <i class="it it-list mr-1"></i>
                    @lang('Price List') {{ $category->name }} {{ $brand->name }}
                </a> --}}
            </div>
        </div>
    </div>
    {{-- category-prices-link --}}


    {{-- comments --}}
    <div class="container mt-5">
        @php
            $comment_item = function ($comment) use (&$comment_item) {
            $css = $comment->parent_id ? 'show' : 'hide';
        @endphp
        <div class="comment-item pb-3 pt-3">
            <div class="comment-reply {{ $css }}">
                <i class="it it-reply text-secondary"></i>
            </div>
            <div class="comment-main" data-reply="{{ $css }}">
                <div class="comment-header mb-2">
                    @if ($comment->user)
                        @if ($comment->user->seller)
                            <a href="{{ $comment->user->seller->link }}" target="_blank"
                               title="{{ $comment->user->seller->store_name }}">
                                <span class="font-weight-bold text-secondary">
                                    {{ $comment->user->name }} {{ $comment->user->label ? ' ( ' . $comment->user->label . ' ) ' : ''}}
                                </span>
                            </a>
                        @else
                            <span class="font-weight-bold text-secondary">
                                @if ($comment->user->group === 'user')
                                    {{ $comment->user->name }}
                                @endif
                                {{ $comment->user->label ? ' ( ' . $comment->user->label . ' ) ' : ''}}
                            </span>
                        @endif
                    @else
                        <span class="font-weight-bold text-secondary">
                            {{ $comment->name }}
                        </span>
                    @endif
                    <span class="comment-score"></span>

                    <div class="comment-date">{{ $comment->created_at->diffForHumans() }}</div>
                </div>
                <div class="comment-body">
                    {!! $comment->text !!}

                    <?php
                    if (!$comment->parent_id) {
                        foreach ($comment->children as $child) {
                            $comment_item($child);
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    <?php
        }
        ?>
        <div id="comments" class="">
            <div class="scroll-anchor">
                <a id="commentsAnchor" class="anchor-point"></a>
            </div>

            <h3 class="box-title text-black">
                <i class="it it-user-feedback text-primary mr-1"></i>
                دیدگاه کاربران درباره
                <span class="text-dark"> {{ $product->name }}</span>
            </h3>

            <div class="shadow-sm bg-white rounded pr-4 pl-4 pb-4">
                {{-- comment-chart
                <div id="comment-chart">comment-chart</div>
                --}}

                {{-- comment-items --}}
                <div id="comment-items">
                    @if (!$comments->count())
                        <div class="comment-item border-bottom pb-3 pt-3">
                            <div class="alert alert-info">
                                هنوز دیدگاهی ارسال نشده است اولین شخصی باشید که دیدگاهتان را درباره
                                {{ ' ' . $product->name . ' ' }}
                                ارسال می کنید.
                            </div>
                        </div>
                    @endif

                    @foreach ($comments as $comment)
                        @php
                            $comment_item($comment);
                        @endphp
                    @endforeach
                </div>

                {{-- comment-form --}}
                <div id="comment-form">
                    <product-comment-form id="{{ $captcha_form_id }}"
                                          recaptcha-sitekey="{{ \App\Models\Setting::get('recaptcha.status', '0') == '1' ? \App\Models\Setting::get('recaptcha.sitekey') : '' }}"
                                          :user="{{ json_encode($user) }}"
                                          product-id="{{ $product->id }}">
                    </product-comment-form>
                </div>
            </div>
        </div>
    </div>
    {{-- comments --}}

    {{-- buy-methods --}}
    <div class="container mt-5">
        <div id="buy-methods" class="">
            <div class="scroll-anchor">
                <a id="buyMethodsAnchor" class="anchor-point"></a>
            </div>

            <h3 class="box-title text-black">
                <i class="it it-bag text-primary mr-1"></i>
                روش خرید
                <span class="text-dark"> {{ $product->name }}</span>
            </h3>

            <div class="shadow-sm bg-white rounded p-3 dsc">
                <p>شما می توانید جهت خرید {{ $product->name }} به دو روش اقدام نمایید:</p>
                <ol>
                    <li>خرید از فروشگاه های اینترنتی</li>
                    <li> خرید حضوری و تلفنی از فروشگاه های فیزیکی بازار</li>
                </ol>
                <div>
                    قبل از خرید {{ $category->name }} {{ $brand->page_title }}، به اصالت و گارانتی کالا دقت کنید.
                    @if ($guaranties->count())
                    در حال حاضر، {{ $guaranties->count() > 1 ? 'برخی از' : '' }} گارانتی {{ $guaranties->count() > 1 ? 'های' : '' }} محبوب {{ $category->name }} {{ $brand->name }} در سایت آی تی بازار،
                        <a href="{{ $guaranties[0]->link }}" title="گارانتی {{ $guaranties[0]->name }}" target="_blank">
                            گارانتی {{ $guaranties[0]->name }}</a>{!! $guaranties->count() >= 2 ? ($guaranties->count() > 2 ? '، ' : ' و ') . '<a href="'.$guaranties[1]->link.'" title="گارانتی '.$guaranties[1]->name.'" target="_blank">' . $guaranties[1]->name . '</a>' : '' !!}
                        {!! $guaranties->count() >= 3 ? ' و ' . '<a href="' .$guaranties[2]->link. '" title="گارانتی ' . $guaranties[2]->name . '" target="_blank">' . $guaranties[2]->name . '</a>' : '' !!} است.
                    @endif
                </div>
                سایت آی تی بازار هیچگونه مبلغی را به عنوان کمیسیون فروش از فروشگاه های معرفی شده دریافت نمی کند و تمامی خدمات آی تی بازار برای خریداران رایگان است. درآمد آی تی بازار صرفا از محل تبلیغات فروشگاه ها تامین می شود.
                <div>با مطالعه <a href="https://www.itbazar.com/mag/%D8%B1%D8%A7%D9%87%D9%86%D9%85%D8%A7%DB%8C-%D8%AE%D8%B1%DB%8C%D8%AF-%D8%A7%DB%8C%D9%86%D8%AA%D8%B1%D9%86%D8%AA%DB%8C-%D8%A7%D9%85%D9%86/" target="_blank" rel=”nofollow”>راهنمای خرید امن</a>، با خیال آسوده معامله کنید.</div>
            </div>
        </div>
    </div>
    {{-- buy-methods --}}

    <div class="container mt-5">
        {{-- related-products && top-products --}}
        @if(isset($related_products) && isset($top_products))
            @component('layouts.components.related-top-products',
                ['tabsData' => [
                        ['id' => 'related', 'label' => 'کالاهای مرتبط با' . ' ' . $category->name . (isset($brand) ? ' ' . $brand->page_title : ''), 'products' => $related_products, 'heading' => 'h3'],
                        ['id' => 'top', 'label' => 'پر فروش ترین', 'products' => $top_products]
                    ],])
            @endcomponent
        @endif
        {{-- related-products && top-products --}}

        {{-- related-ads --
        @if(isset($related_ads['ads']) && count($related_ads['ads']))
            @component('layouts.components.related-ads', [
                'relatedAds' => $related_ads['ads'],
                'relatedAdsCount' => $related_ads['relatedAdsCount'],
                'relatedAdsLink' => $related_ads['relatedAdsLink'],
                'linkTitle' => $related_ads['linkTitle'],
            ])@endcomponent
        @endif
        {{-- related-ads --}}

        {{-- related-articles --}}
        @component('layouts.components.related-articles', [
            'api_url' => route('site.product', ['product_id' => $product->id, 'ctrl' => 'ajax.articles']),
            'title' => 'مقالات مرتبط با' . ' ' . $category->name . (isset($brand) ? ' ' . $brand->page_title : ''),
            'css_class' => 'mb-4'])
        @endcomponent
        {{-- related-articles --}}
    </div>

@endsection
