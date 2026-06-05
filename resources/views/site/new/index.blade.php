@php use App\Helpers\Helper; @endphp
@extends('layouts.front')

@section('content')
    <div class="slider-box text-center">
        <h-slider/>
    </div>

    {{-------done-------}}

    @if(!$is_desktop)
        <h1 class="mobile-home-h1 text-center">آی تی بازار ذره بین مقایسه قیمت کالاهای دیجیتال</h1>
        <div class="category-box">
            <h-category :items="{{ json_encode($mobile_categories) }}"/>
        </div>
    @endif

    {{-------done-------}}

    @if($it_takhfif_banners && count($it_takhfif_banners))
        <div class="itt-box container p-0">
            <it-takhfif :items="{{ json_encode($it_takhfif_banners) }}"></it-takhfif>
        </div>
    @endif


    {{-------done-------}}

    <?php
    $unpinned_fixed_popular_products = (isset($popular_products) && $popular_products) ? array_slice($popular_products['unpinned']->toArray(), 0, (int)$popular_products['setting']['unpinned_count']) : null;
    $unpinned_more_popular_products = (isset($popular_products) && $popular_products) ? array_slice($popular_products['unpinned']->toArray(), (int)$popular_products['setting']['unpinned_count']) : null;
    ?>

    {{-------done-------}}

    @if($is_desktop)
        <div class="container p-0">
            <h1 class="home-h1">آی تی بازار ذره بین مقایسه قیمت کالاهای دیجیتال</h1>
            <div class="w-100 home-popular-products-box bg-white">
                @if($popular_products)
                    @foreach($popular_products['pinned'] as $key => $item)
                        @component('site.new.components.product',['item' => $item,'desktop'=>true])
                        @endcomponent
                        <div class="hppb-line mb-3"></div>
                    @endforeach
                @endif
                @if($popular_products)
                    @foreach($unpinned_fixed_popular_products as $key => $item)
                        @component('site.new.components.product',['item' => $item,'desktop'=>true])
                        @endcomponent
                        @if(count($unpinned_fixed_popular_products) > $key + 1)
                            <div class="hppb-line mb-3"></div>
                        @endif
                    @endforeach
                @endif
             
                @if($unpinned_more_popular_products)
                    <h-carousel-two-desktop
                            style="min-height: 35px"
                            :items="{{json_encode($unpinned_more_popular_products)}}"
                            :setting="{{json_encode($popular_products['setting'])}}"
                    />
                @endif
            </div>
        </div>
    @else
        <div class="w-100 mobile-home-popular-products-box mt-3">
            @if($popular_products)
                @foreach($popular_products['pinned'] as $key => $item)
                    @component('site.new.components.product',['item' => $item,'desktop'=>false])
                    @endcomponent
                @endforeach
            @endif
            @if($unpinned_fixed_popular_products)
                @foreach($unpinned_fixed_popular_products as $key => $item)
                    @component('site.new.components.product',['item' => $item,'desktop'=>false])
                    @endcomponent
                @endforeach
            @endif
            @if($unpinned_more_popular_products)
                <div style="min-height: 35px">
                    <h-carousel-two-mobile
                            :items="{{json_encode($unpinned_more_popular_products)}}"
                            :setting="{{json_encode($popular_products['setting'])}}"
                    />
                </div>
            @endif
        </div>
    @endif

    {{-------done-------}}

    {{--
        <div class="ita-box mt-3 container p-0">
            <itagahi :items="{{ json_encode($it_takhfif_banners) }}"/>
        </div>
    --}}

    {{-------need to working-------}}

    @if($best_selling_products)
        @component('site.new.components.topProducts', [
            'items' => $best_selling_products,
            'is_desktop'=>$is_desktop,
            'title'=>'<h2><span> پرفروش ترین </span>کالاهای دیجیتال</h2>'
            ])
        @endcomponent
    @endif

    @if($newest_products)
        @component('site.new.components.topProducts',[
                'items' => $newest_products,
                'is_desktop'=>$is_desktop,
                'title'=>'<h2><span> جدید ترین </span>کالاهای دیجیتال</h2>'
                ])
        @endcomponent
    @endif
    {{-------done-------}}

    {{-------done-------}}

    {{-------working-------}}
    <div class="@if($is_desktop) container p-0 @else pr-3 pl-3 @endif prices-list-links-container ">
        @if (isset($prices_list_links))
            <div id="prices-list-links" class="mb-3 prices-list-links num-fa">
                <h2 class="m-0">
                 <span class="prices-list-links-red-span">
                لیست قیمت امروز
                &nbsp;
                 </span>
                    <span dir="ltr">{{\Morilog\Jalali\Jalalian::now()->format('Y / m / d')}}</span>
                </h2>
                <div class="row pr-2 pl-2">
                    @foreach(array_slice($prices_list_links->toArray(), 0, 12) as $prices_list_link)
                        <div class="col-tm-6 col-sm-6 col-md-4 col-lg-3 col-el-2 col-xx-2 pr-1 pl-1 mt-2">
                            <a href="{{$prices_list_link['url']}}"
                               class="prices-list-link-box  pr-2 pl-2 d-flex justify-content-center align-items-center">
                            <span class="w-100">
                                 {{$prices_list_link['title']}}
                            </span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- related-articles --}}
    <div style="min-height: 349px">
        <related-articles title="تازه ترین های آی تی مگ" feature="1" is-desktop="{{ $is_desktop }}"></related-articles>
    </div>
    {{-- related-articles --}}


    {{-------working-------
    <div class="@if($is_desktop) container p-0 @else pr-3 pl-3 @endif  mb-4 mt-4"
         id="news">
        @if ($modules && $modules['position-7']->count())
            @foreach ($modules['position-7'] as $module)
                <h2 class="m-0 mb-2 news-h2">
                    تازه ترین های آی تی مگ
                </h2>
                @if($is_desktop)
                    <div class="row pr-2 pl-2 mt-2">
                        @foreach($module->widget->data['posts'] as $item)
                            <div class="col-sm-3 pr-1 pl-1">
                                <div class="bg-white news-box w-100">
                                    <div class="news-image-container w-100 overflow-hidden m-auto">
                                        <a href="{{ $item->link }}" title="{{ $item->title }}">
                                            <img
                                                    width="1200"
                                                    height="675"
                                                    class="w-100 h-100"
                                                    srcset="{{Helper::homeNewsSrcSetGenerator($item->image)}}"
                                                    alt="{{$item->alt}}">
                                        </a>
                                    </div>
                                    <div class="news-text-box">
                                        <div class="mt-0 home-news-title-box">
                                            <a class="home-news-title" href="{{ $item->link }}"
                                               title="{{ $item->title }}">
                                                {{ $item->title }}
                                            </a>
                                        </div>
                                        <div class="news-publish-date text-right num-fa p-2">
                                            {{\Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($item->date))}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="d-flex overflow-auto">
                        @foreach($module->widget->data['posts'] as $item)
                            <div class="m-news-box-container">
                                <div class="bg-white news-box m-news-box">
                                    <div class="news-image-container w-100 overflow-hidden m-auto">
                                        <a href="{{ $item->link }}" title="{{ $item->title }}">
                                            <img class="w-100"
                                                 srcset="{{Helper::homeNewsSrcSetGenerator($item->image)}}"
                                                 alt="{{$item->alt}}">
                                        </a>
                                    </div>
                                    <div class="p-2 pt-0">
                                        <div class="home-news-title-box">
                                            <a class="home-news-title m-home-news-title" href="{{ $item->link }}"
                                               title="{{ $item->title }}">
                                                {{ $item->title }}
                                            </a>
                                        </div>
                                        <div class="news-publish-date text-right num-fa">
                                            {{\Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($item->date))}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach
        @endif
    </div>
    {{-------working-------}}
    {{--    0 0.1rem 0.8rem rgba(0, 0, 0, 0.15) !important--}}

@endsection
