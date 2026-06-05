<div class="product-prices-header shadow-sm mb-2">
    <div class="pt-2 pb-2 pr-2 pl-2">
        <div class="col-xx-7 col-el-7 col-xl-7 col-lg-6 col-md-12 col-12">
            <h2 class="product-box-title">
                <i class="it it-store mr-1 text-danger"></i>
                @if($type == 'online')
                    @lang('Internet Stores')
                @else
                    @lang('Offline Stores')
                @endif
                <span class="text-secondary">{{$productName}}</span>
            </h2>
        </div>
        <div class="product-box-sorting col-xx-5 col-el-5 clo-xl-5 col-lg-6 col-md-12 col-12">
            <div>
                <label>مرتب سازی:</label>
                <button class="btn btn-sm btn-primary"
                        on="tap:AMP.setState({
                            sortPrices{{$type}}: 1,
                            sortPrices{{$type == 'online' ? 'offline' : 'online'}}: 1
                        })"
                        [class]="sortPrices{{$type}} == 1 ? 'btn btn-sm btn-primary' : 'btn btn-sm btn-outline-primary'"
                >آخرین بروزرسانی</button>
                <button
                        class="btn btn-sm btn-outline-primary mr-1"
                        on="tap:AMP.setState({
                            sortPrices{{$type}}: 2,
                            sortPrices{{$type == 'online' ? 'offline' : 'online'}}: 2
                        })"
                        [class]="sortPrices{{$type}} == 2 ? 'btn btn-sm btn-primary mr-1' : 'btn btn-sm btn-outline-primary mr-1'"
                >ارزان ترین</button>
                <button
                        class="btn btn-sm btn-outline-primary mr-1"
                        on="tap:AMP.setState({
                            sortPrices{{$type}}: 3,
                            sortPrices{{$type == 'online' ? 'offline' : 'online'}}: 3
                        })"
                        [class]="sortPrices{{$type}} == 3 ? 'btn btn-sm btn-primary mr-1' : 'btn btn-sm btn-outline-primary mr-1'"
                >احراز هویت شده</button>
            </div>
        </div>
    </div>
    <amp-list
            id="product-prices{{$type}}"
            src="{{route('site.lazy-prices',['product_id' => $productId,'type' => ($type == 'online' ? 1 : 2)])}}"
            [src]="'lazyPrices/{{$productId}}/{{$type == 'online' ? 1 : 2}}?page=1&sort=' + (sortPrices{{$type}} ? sortPrices{{$type}} : 1)"
            width="auto"
            height="240"
            layout="fixed-height"
            load-more="manual"
            load-more-bookmark="next"
    >
        <template type="amp-mustache">
            <div class="product-price">
                <div class="row no-gutters num-fa">
                    <div class="product-price-col-1 col-xx-4 col-el-4 col-xl-4 col-lg-4 col-md-12 col-12 pt-2 pr-2 pl-2 pb-0">
                        <div class="product-price-store-name">
                            <a href="@{{store_link}}" target="_blank" class="text-black">
                                @{{store}}
                            </a>
                            @{{#verified}}
                            <i class="it it-verified ml-1 text-primary" title="احراز هویت شده"></i>
                            @{{ /verified }}
                        </div>
                        <div class="text-secondary d-flex justify-content-between">
                        <span class="product-price-city text-truncate">
                            <i class="it it-location"></i>
                            <a href="@{{city_link}}" target="_blank" class="text-secondary">
                                @{{city}}
                            </a>
                        </span>
                            <span class="num-fa product-price-guaranty">
                            <i class="it it-clock ml-1"></i>
                            <span>@{{updated_at}}</span>
                        </span>
                        </div>
                    </div>
                    <div class="product-price-col-2 col-xx-5 col-el-5 col-xl-5 col-lg-5 col-md-6 col-12">
                        <div class="pt-2 pr-2 pl-2 pb-0 text-secondary text-center">
                            @{{#guaranty_duration}}
                            <div class="num-fa">
                                @{{ guaranty_duration }} ماه گارانتی
                                @{{ guaranty.name }}
                            </div>
                            @{{/guaranty_duration}}
                            <div class="m-auto w-75">@{{ description }}</div>
                        </div>
                    </div>
                    <div class="product-price-col-3 col-12">
                        <div class="pt-2 pr-2 pl-2 pb-0">
                            <div class="num-fa text-center">
                                <span class="text-el font-weight-bold">@{{ amount }}</span>
                                <span class="text-secondary">@lang('Tooman')</span>
                            </div>

                            <div class="text-center">
                                {{--                                                            @if($role == 'A')--}}
                                {{--                                                                <button class="btn btn-sm but-edit">--}}
                                {{--                                                                    <i class="it it-pencil" title="ویرایش"></i>--}}
                                {{--                                                                </button>--}}
                                {{--                                                            @endif--}}
                                {{--                                                            @if($role == 'A')--}}
                                {{--                                                                <button class="btn btn-sm but-suspend">--}}
                                {{--                                                                    <i class="it it-remove_circle_outline" title="تعلیق"></i>--}}
                                {{--                                                                </button>--}}
                                {{--                                                            @endif--}}
{{--                                @if($role == 'A')--}}
                                    <button class="btn btn-sm but-report"
                                        on="tap:AMP.setState({priceId : @{{ id }},reportText: ''}),report-modal.open"
                                    >
                                        <i class="it it-warning" title="گزارش"></i>
                                    </button>
{{--                                @endif--}}
                                @if ($type === 'online')
                                    <a
                                            href="@{{buy_link}}"
                                            class="btn btn-outline-primary btn-blue text-center"
                                            target="_blank" rel="nofollow noopener"
                                            title="@lang('Internet buying from') @{{ store }}"
                                    >خرید اینترنتی</a>
                                @else
                                    <a
                                            href="@{{buy_link}}"
                                            class="btn btn-outline {{$type === 'online' ? 'btn-blue' : 'btn-green'}}"
                                            target="_blank"
                                            title="@lang('Internet buying from') @{{ user.seller.store_name }}"
                                    >اطلاعات فروشگاه</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <amp-list-load-more load-more-button class="text-center">
            <button class="show-more-button">نمایش بیشتر</button>
        </amp-list-load-more>
    </amp-list>
</div>
