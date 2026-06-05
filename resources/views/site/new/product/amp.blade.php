@extends('layouts.amp')

@section('content')
    {{-- breadcrumb --}}
    <div class="container product">
        <div class="mt-2 mb-2">
            @component('layouts.components.breadcrumb', ['items_202110' => $breadcrumb])@endcomponent
        </div>
        {{-- breadcrumb --}}

        {{-- product-images-detail-chart --}}
        <div class="product-images-detail-chart bg-white shadow-sm rounded mb-3 overflow-hidden" style="min-height: 317px;">
            <div id="images">
                @if(count($images))
                    <amp-state id="carousel">
                        <script type="application/json">
                            {
                                "selectedSlide": 0
                            }
                        </script>
                    </amp-state>
                    <amp-carousel id="productImagesCarousel"
                                  width="600"
                                  height="550"
                                  layout="responsive"
                                  [slide]="carousel.selectedSlide"
                                  type="slides" dir="ltr" on="slideChange:AMP.setState({carousel: {selectedSlide:event.index}})" loop>
                        @foreach($images as $image)
                            <amp-img src="{{ $image->url['original'] }}"
                                     width="600"
                                     height="550"
                                     layout="responsive"
                                     title="{{ $image->title }}"
                                     alt="{{ $image->alt }}">
                            </amp-img>
                        @endforeach
                    </amp-carousel>
                    <amp-selector
                            class="text-center"
                            layout="container"
                            name="thumbnail_carousel_selector"
                            id="thumbnailCarouselSelector"
                            [selected]="carousel.selectedSlide"
                    >
                        <amp-carousel type="carousel" dir="ltr" layout="fixed-height" width="auto" height="90" class="thumbnail-carousel">
                            @foreach($images as $image)
                                <div class="thumbnail-carousel-item-box">
                                    <amp-img src="{{ $image->url['tiny'] }}"
                                             option="{{ $loop->index }}" {{ $loop->index === 0 ? 'selected' : '' }}
                                             class="thumbnail-carousel-item"
                                             width="78"
                                             height="72"
                                             title="{{ $image->title }}"
                                             alt="{{ $image->alt }}"
                                             layout="fixed"
                                             role="button"
                                             tabindex="{{ $loop->index }}"
                                             on="tap:AMP.setState({carousel: {selectedSlide:{{ $loop->index }}}})"
                                    >
                                    </amp-img>
                                </div>
                            @endforeach
                        </amp-carousel>
                    </amp-selector>
                @endif
            </div>
            {{-- product-detail --}}
                <div class="product-detail num-fa">
                    <h1 class="page-title mb-0 p-0">
                        {{ $product->name }}
                    </h1>

                    <div class="product-title mb-1">{{ $product->title }}</div>

                    <div class="{{ $primary_attributes->count() ? 'mb-3' : 'mb-5'}}">
                        <a href="{{ $category->amp_link }}"
                           class="btn btn-primary btn-sm ml-2">{{ $category->name }}</a>
                        <a href="{{ route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id]) }}"
                           class="btn btn-primary btn-sm ml-2"
                           title="{{ $category->name . ' ' . $brand->page_title }}">
                            {{ $brand->name }}
                        </a>
                        @if ($product->part_number)
                            <span class="part-number">Part No. {{ $product->part_number }}</span>
                        @endif
                    </div>

                    @if(!$old)
                        <div class="low-price-main">
                            @if ($prices['low_price'])
                                <div class="text-secondary">
                                    <div class="text-custom-green text-center mb-3">قیمت از
                                        <span class="text-success num-fa text-lg custom-price"> {{ number_format($prices['low_price']->amount) }} </span>
                                        تومان به بالا
                                    </div>
                                </div>
                            @endif
                            <div class="text-center mt-4">
                                @if ($prices['prices_online']->count() > 0 || $prices['prices_offline']->count() > 0)
                                    <button class="btn btn-outline-primary pl-5 pr-5 num-fa" on="tap:toPrices.scrollTo(duration=200)">
                                        مشاهده فروشگاه ها ({{ $prices['prices_online']->count() + $prices['prices_offline']->count() }})
                                    </button>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="text-lg">
                            <div class="mb-3 text-center" >
                                <span>ناموجود</span>
                            </div>
                            @if(\Illuminate\Support\Facades\Auth::check())
                                <div class="product-non-count">
                                    <form method="post"
                                          {{$must_announce ? 'hidden' : ''}}
                                          action-xhr="{{route('site.announce.store')}}"
                                          target="_top"
                                          id="non-announce-form"
                                          role="button" tabindex="0"
                                          on="tap:announce-form.show,non-announce-form.hide"
                                    >
                                        @csrf
                                        <input name="product_id" value="{{$product->id}}" type="hidden">
                                        <button class="btn btn-outline-primary pr-2 pl-5" role="button" tabindex="0">
                                            <i class="it it-bell-o"></i>
                                            موجود شد به من اطلاع بده
                                        </button>
                                        <div submit-error class="alert alert-danger">
                                            <template type="amp-mustache">
                                                @lang('Error!') @{{message}}
                                            </template>
                                        </div>
                                    </form>
                                    <form method="post" {{!$must_announce ? 'hidden' : ''}}
                                          action-xhr="{{route('site.announce.destroy',['announce' => $product->id])}}"
                                          target="_top"
                                          id="announce-form"
                                          role="button" tabindex="0"
                                          on="tap:non-announce-form.show,announce-form.hide">
                                        @method('delete')
                                        @csrf
                                        <button class="btn btn-outline-success pr-2 pl-5">
                                            <i class="it it-bell-o"></i>
                                            موجود شد مطلع خواهید شد
                                        </button>
                                        <div submit-error class="alert alert-danger">
                                            <template type="amp-mustache">
                                                @lang('Error!') @{{message}}
                                            </template>
                                        </div>
                                    </form>
                                </div>
                            @else
                                <div class="product-non-count">
                                    <button class="btn btn-outline-primary pr-2 pl-5" on="tap:login.open">
                                        <i class="it it-bell-o"></i>
                                        موجود شد به من اطلاع بده
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endif
                    @if ($primary_attributes->count())
                        <div class="primary-attributes text-center font-weight-bold">
                            @foreach($primary_attributes as $attr)
                                @if ($loop->index <= 3)
                                    <div class="primary-attribute rounded shadow-sm1">
                                        <div class="primary-attribute-name">{{ $attr->c_label }}</div>
                                        <div class="primary-attribute-value" dir="{{ !$attr->rtl ? 'ltr' : '' }}">{{ $attr->value }}</div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            {{-- product-detail --}}
        </div>

        {{-- it-takhfif --}}
        @if($it_takhfif_banners)
            @component('layouts.components.amp.it-takhfif', ['items' => $it_takhfif_banners, 'css_class' => 'mt-4 mb-4'])
            @endcomponent
        @endif
        {{-- it-takhfif --}}
        @if(!$pricesCount)
            {{--same-products--}}
            @component('site.product.amp.same-products',['product' => $product,'hasSimilar' => $hasSimilar])@endcomponent
            {{--same-products--}}
        @endif

            {{-- info --}}
{{--            <div class="bg-white shadow-sm rounded text-primary-1 product-warning mb-3 mt-3">--}}
{{--                <span class="it it-warning-yellow"></span>--}}
{{--                آی تی بازار، قیمت روز بازار و منابع فروش را معرفی نموده و مسئولیتی بابت معاملات انجام شده ندارد.--}}
{{--                لطفا قبل از--}}
{{--                واریز وجه تمامی جوانب خرید امن اینترنتی یا فیزیکی را در نظر بگیرید.--}}
{{--            </div>--}}
            {{-- info --}}
        @if (count($modules['position-14']))
            @component('site.banner', ['endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-14'])),
                'width' => 710, 'height' => 140, 'type' => $modules['position-14'][0]->bannerService ? $modules['position-14'][0]->bannerService->data['image']->type : ''])
            @endcomponent
        @endif

{{--        @if (count($modules['position-12']))--}}
{{--            @component('site.banner', ['endPoint' => route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners', 'position' => 'position-12'])),--}}
{{--                'width' => 710, 'height' => 140, 'type' => $modules['position-12'][0]->bannerService ? $modules['position-12'][0]->bannerService->data['image']->type : ''])--}}
{{--            @endcomponent--}}
{{--        @endif--}}
        <div class="top-page-target">
            <a class="top-page-target-anchor" id="toPrices"></a>
            <amp-position-observer on="enter:hideAnim.start; exit:showAnim.start" layout="nodisplay"></amp-position-observer>
        </div>
        <div id="prices" class="mb-3 mt-3">
            <div class="scroll-anchor">
                <a id="pricesAnchor"></a>
            </div>
            @if($pricesCount)
                @if($old)
                    <div class="alert alert-info">
                        کاربر گرامی در 15 روز گذشته هیچ فروشگاهی روی کالای {{ $product->name }} قیمت گذاری نکرده است.
                    </div>
                    <amp-bind-macro id="explodeBySpace" arguments="str" expression="str.split(' ')"></amp-bind-macro>
                    <amp-accordion animate disable-session-states>
                        <section class="old-prices">
                                <h4 class=" p-2 old-prices-title m-0">
                                    <span>قیمت {{ $product->name }} <br>  ( قدیمی تر از 15 روز )</span>
                                    <i class="it it-circle pl-2"></i>
                                </h4>

                            <div class="collapse">
                                @if ($prices['prices_online']->count() > 0 || $prices['prices_offline']->count() > 0)
                                    @if($prices['prices_online']->count() > 0)
                                        @component('site.product.amp.prices', [
                                            'type' => 'online',
                                            'role' => $role,
                                            'productName' => $product->name,
                                            'productId' => $product->id
                                        ])@endcomponent
                                    @endif
                                    @if($prices['prices_offline']->count() > 0)
                                        @component('site.product.amp.prices', [
                                            'type' => 'offline',
                                            'role' => $role,
                                            'productName' => $product->name,
                                            'productId' => $product->id
                                        ])@endcomponent
                                    @endif
                                @endif
                            </div>

                        </section>
                    </amp-accordion>
                @else
                    @if ($prices['prices_online']->count() > 0 || $prices['prices_offline']->count() > 0)
                        @if($prices['prices_online']->count() > 0)
                            @component('site.product.amp.prices', [
                               'type' => 'online',
                               'role' => $role,
                               'productName' => $product->name,
                               'productId' => $product->id
                           ])@endcomponent
                        @endif
                        @if($prices['prices_offline']->count() > 0)
                            @component('site.product.amp.prices', [
                                'type' => 'offline',
                                'role' => $role,
                                'productName' => $product->name,
                                'productId' => $product->id
                            ])@endcomponent
                        @endif
                    @endif
                @endif
            @endif
        </div>
        <amp-lightbox id="login" layout="nodisplay">
            <div class="lightbox" role="button" tabindex="0">
                <div class="container o-flow-auto">
                    <div class="report-modal-popup report-modal-modal report-modal-show" style="display: flex;">
                        <div class="report-modal-header">
                            <span tabindex="0" role="button" class="amp-lightbox-dismiss" on="tap:login.close">&times;</span>
                            <div>
                                <i class="it it-info-outline-icon text-warning" style="font-size: 3rem"></i>
                            </div>
                                برای اطلاع از موجود شدن کالا<br/>
                                <b><a href="{{route('login')}}" class="text-primary" target="_blank">به حساب کاربری خود وارد شوید! <i class="it it-external-link-outline-icon"></i></a></b>
                        </div>
{{--                        <div class="report-modal-footer text-center">--}}
{{--                            <button class="btn btn-primary mr-1" id="cancel" type="button" on="tap:login.close">بستن</button>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>
        </amp-lightbox>
        <amp-lightbox id="report-modal" layout="nodisplay">
            <div class="lightbox" role="button" tabindex="0">
                <div class="container o-flow-auto">
                    @component("site.product.amp.report-modal",['role' => $role])@endcomponent
                </div>
            </div>
        </amp-lightbox>
        {{-- product-images-detail-chart --}}
{{--        @if (count($modules['position-12']))--}}
{{--            @component('site.banner', ['endPoint' => route('site.product.json-banners', ['product_id' => $product->id]) . '?pos=position-12',--}}
{{--                'width' => 272, 'height' => 172, 'type' => $modules['position-12'][0]->bannerService ? $modules['position-12'][0]->bannerService->data['image']->type : ''])--}}
{{--            @endcomponent--}}
{{--        @endif--}}
        <div class="top-page-target">
            <a class="top-page-target-anchor" id="toProductDescription"></a>
            <amp-position-observer on="enter:hideAnim.start; exit:showAnim.start" layout="nodisplay"></amp-position-observer>
        </div>
        @if ($product->productDescription || $primary_attributes->count())
            <div id="description" class="product-description mt-3">
                    <div class="scroll-anchor">
                        <span id="descriptionAnchor" class="anchor-point"></span>
                    </div>

                <div class="shadow-sm bg-white rounded mb-3 dsc p-4 num-fa">
                    <span class="product-box-title text-danger">
                        <i class="it it-review ml-1"></i>@lang('Review')
                        <span class="text-secondary"> {{ $product->name }}</span>
                    </span>

                    @if ($primary_attributes->count())
                        <div class="primary-attributes text-center mb-4">
                            @foreach($primary_attributes as $attr)
                                <div class="primary-attribute">
                                    <div class="primary-attribute-icon">
                                        <i class="it it-{{ $attr->c_icon }}"></i>
                                    </div>
                                    <div>
                                        <div class="primary-attribute-name">{{ $attr->c_label }}</div>
                                        <div class="primary-attribute-value" dir="{{ !$attr->rtl ? 'ltr' : '' }}">{{ $attr->value }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if ($product->productDescription)
                        {!! $product->productDescription->description !!}
                    @endif
                </div>
            </div>
        @endif
        <div class="text-center mb-3">
            @if ($category->id === 85)
                    <a href="{{ route('site.category.brand.prices.amp',
                                ['category_id' => $product->category_id, 'brand_id' => $product->brand_id,
                                'categorybrand_aliases' => $category->alias . $brand->alias]) }}" target="_blank"
                       class="btn btn-danger font-weight-bold shadow-sm">
                        قیمت {{ $product->category->name }} {{ $product->brand->page_title }}
                    </a>
            @else
                <a href="{{ route('site.category.brand.products.amp',
                                ['category_id' => $product->category_id, 'brand_id' => $product->brand_id]) }}"
                   target="_blank" class="btn btn-danger font-weight-bold shadow-sm">
                    قیمت {{ $product->category->name }} {{ $product->brand->page_title }}
                </a>
            @endif
        </div>
        <div class="top-page-target">
            <a class="top-page-target-anchor" id="toProductAttributes"></a>
            <amp-position-observer on="enter:hideAnim.start; exit:showAnim.start" layout="nodisplay"></amp-position-observer>
        </div>
        {{-- attributes --}}
        @if (count($attributes))
            <div class="product-attributes">
                <div class="scroll-anchor">
                    <span id="attributesAnchor" class="anchor-point"></span>
                </div>

                <div class="shadow-sm bg-white rounded mb-3 p-4">
                    <span class="product-box-title text-danger">
                        <i class="it it-specificities mr-1"></i>مشخصات فنی
                        <span class="text-secondary num-fa">{{ $product->name }}</span>
                    </span>


                    @foreach ($attributes as $g_cfield)
                        <div class="row m-0">
                            @php
                                $show_g_lable = ($g_cfield['label'] && $g_cfield['label'] !== '-' || ($g_cfield['nickname'] && count($attributes) > 1));
                            @endphp
                            @if ($show_g_lable)
                                <div class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-2 g-label">
                                    {{ $g_cfield['label'] !== '-' ? $g_cfield['label'] : $g_cfield['nickname'] }}
                                </div>
                            @endif
                            <div class="{{ $show_g_lable ? 'col-xx-10 col-el-10 col-xl-10 col-lg-10 col-md-10' : 'col-12' }}">
                                @foreach ($g_cfield['cfields'] as $cfield)
                                    <div class="row mr-2">
                                        <div class="col-12 c-label num-fa">
                                            <i class="it it-dot"></i> {{ $cfield['label'] }}
                                        </div>
                                        <div class="col-12 c-value num-fa" dir="{{ !$cfield['rtl'] ? 'ltr' : '' }}">
                                            {{ $cfield['value'] }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        {{-- attributes --}}
        {{-- faqs --}}
        @if($faqsCount > 0)
            <div id="product-faqs-main" class="bg-white shadow-sm rounded mb-3 products-faqs-main p-4">
                <span class="product-box-title text-danger">
                    <i class="it it-cart-2 mr-1"></i>پرسش های متداول
                    <span class="text-secondary">{{ $product->name }}</span>
                </span>
                <amp-list
                        id="product-faqs"
                        class="accordion product-faqs d-block"
                        src="{{route('site.lazy-faqs',['product_id' => $product->id])}}"
                        width="100" height="80"
                        layout="responsive"
                        load-more="manual"
                        load-more-bookmark="next"
                        {{--                        binding="refresh"--}}
                >
                    <template type="amp-mustache">
                        @{{#.}}
                        <amp-accordion animate disable-session-states>
                            <section class="shadow-sm mb-3 product-faq rounded">
                                <h4 class="mb-0" id="faq-h">
                                    <button id="faq-btn-@{{id}}" class="btn btn-lg btn-block text-right">
                                        <span class="num-fa d-block col-11" >@{{ question }}</span>
                                        <i class="it float-left it-circle"></i>
                                    </button>
                                </h4>
                                <div class="collapse">
                                    <div class="collapse-answer-div num-fa">
                                        @{{ answer }}
                                    </div>
                                </div>
                            </section>
                        </amp-accordion>
                        @{{ /. }}
                    </template>
                    <amp-list-load-more load-more-button class="text-center">
                        <button class="show-more-button">نمایش بیشتر</button>
                    </amp-list-load-more>
                </amp-list>
                {{--                <div>--}}
                {{--                    <div class="accordion product-faqs" id="product-faqs">--}}
                {{--                        <amp-accordion animate disable-session-states>--}}
                {{--                            @foreach($product->faqs as $f => $faq)--}}
                {{--                                <section {{$f == 0 ? 'expanded' : ''}}  class="shadow-sm mb-3 product-faq rounded" >--}}
                {{--                                    <h4 class="mb-0" id="faq-h-{{$f}}">--}}
                {{--                                        <button id="faq-btn-{{$f}}" class="btn btn-lg btn-block text-right">--}}
                {{--                                            <span class="num-fa">{{ $f+1  }}.</span> {{ $faq->question }}--}}
                {{--                                            <i class="it float-left it-circle"></i>--}}
                {{--                                        </button>--}}
                {{--                                    </h4>--}}
                {{--                                    <div class="collapse">--}}
                {{--                                        <div class="collapse-answer-div">--}}
                {{--                                            {{ $faq->answer }}--}}
                {{--                                        </div>--}}
                {{--                                    </div>--}}
                {{--                                </section>--}}
                {{--                            @endforeach--}}
                {{--                        </amp-accordion>--}}
                {{--                    </div>--}}
                {{--                </div>--}}
            </div>
        @endif
        {{-- faqs --}}
        <div class="bg-white shadow-sm rounded p-4 mb-3 dsc num-fa">
            <span class="product-box-title text-danger">
                <i class="it it-cart-2 ml-1"></i>روش خرید
                <span class="text-secondary">{{ $product->name }}</span>
            </span>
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
                    <a href="{{ $guaranties[0]->amp_link }}" title="گارانتی {{ $guaranties[0]->name }}"
                       target="_blank">
                        گارانتی {{ $guaranties[0]->name }}</a>{!! count($guaranties) >= 2 ? (count($guaranties) > 2 ? '، ' : ' و ') . '<a href="'.$guaranties[1]->amp_link.'" title="گارانتی '.$guaranties[1]->name.'" target="_blank">' . $guaranties[1]->name . '</a>' : '' !!}
                    {!! count($guaranties) >= 3 ? ' و ' . '<a href="' .$guaranties[2]->amp_link. '" title="گارانتی ' . $guaranties[2]->name . '" target="_blank">' . $guaranties[2]->name . '</a>' : '' !!}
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
                        target="_blank">راهنمای خرید امن</a>، با خیال آسوده معامله کنید.
            </div>
        </div>
        {{-- buy-methods --}}
        {{-- category-brand-prices-link --}}
        <div class="text-center mb-3">
            <a href="{{ route('site.category.brand.prices.amp',
                ['category_id' => $product->category_id, 'brand_id' => $product->brand_id,
                'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
               class="btn btn-danger text-white text-truncate font-weight-bold shadow" target="_blank">
                لیست قیمت {{ $category->name }} {{ $brand->name }}</a>
        </div>
        {{-- category-brand-prices-link --}}
        <div class="top-page-target">
            <a class="top-page-target-anchor" id="toProductComments"></a>
            <amp-position-observer on="enter:hideAnim.start; exit:showAnim.start" layout="nodisplay"></amp-position-observer>
        </div>
        <div id="product-comments" class=" rounded mb-3">
        @component('site.product.amp.products-comments', ['product' => $product,'user' => $user , 'count' => $commentsCount])@endcomponent
        </div>
        {{-- related-products && top-products --}}
        <div id="related-top-products" class="tab-products mt-4 mb-4 container">
            @component('site.product.amp.related-products', ['product' => $product])@endcomponent
        </div>
        {{-- related-products && top-products --}}
        <div id="related-articles" class="container">
{{--            'title' => 'مقالات مرتبط با' . ' ' . $category->name . ' ' . $brand->page_title,--}}
            @component('site.product.amp.related-news-products',[
                'title' => 'مقالات مرتبط با' . ' ' . $category->name . ' ' . $brand->page_title,
                'product_id' => $product['id']
            ])@endcomponent
        </div>
        @component('site.product.amp.products-buttons',[
            'online_prices' => $prices['prices_online'],
            'offline_prices' => $prices['prices_offline'],
            'hasDescription' => isset($description) && $description->description,
            'hasAttributes' => count($attributes) > 0,
            'commentsCount' => $commentsCount,
            'pricesCount' => $pricesCount
        ])@endcomponent
    </div>
@endsection
