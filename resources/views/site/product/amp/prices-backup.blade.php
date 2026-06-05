<div class="product-prices-header shadow-sm">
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
                <button class="btn btn-sm btn-primary" [class]="updateSort{{$type}} ? updateSort{{$type}} : 'btn btn-sm btn-primary'"
                    on="tap:AMP.setState({
                        {{$type == 'online' ? 'finalOnlinePrices' : 'finalOfflinePrices'}} : {
                            items : {{$type == 'online' ? 'finalOnlinePrices' : 'finalOfflinePrices'}}.items.sort((a,b) => (a.updated_at > b.updated_at) ? 1 : ((b.updated_at > a.updated_at) ? -1 : 0))
                        },
                        updateSort{{$type}}: 'btn btn-sm btn-primary',
                        priceSort{{$type}}: 'btn btn-sm btn-outline-primary',
                        verifySort{{$type}}: 'btn btn-sm btn-outline-primary'
                    })">آخرین بروزرسانی</button>
                <button class="btn btn-sm btn-outline-primary" [class]="priceSort{{$type}} ? priceSort{{$type}} : 'btn btn-sm btn-outline-primary'"
                        on="tap:AMP.setState({
                            {{$type == 'online' ? 'finalOnlinePrices' : 'finalOfflinePrices'}} : {
                                items : {{$type == 'online' ? 'finalOnlinePrices' : 'finalOfflinePrices'}}.items.sort((a,b) => a.amount - b.amount)
                            },
                            updateSort{{$type}}: 'btn btn-sm btn-outline-primary',
                            priceSort{{$type}}: 'btn btn-sm btn-primary',
                            verifySort{{$type}}: 'btn btn-sm btn-outline-primary'
                        })">ارزان ترین</button>
                {{--                        <button class="btn btn-sm but-expensive btn-primary">گران ترین</button>--}}
                <button class="btn btn-sm btn-outline-primary" [class]="verifySort{{$type}} ? verifySort{{$type}} : 'btn btn-sm btn-outline-primary'"
                        on="tap:AMP.setState({
                            {{$type == 'online' ? 'finalOnlinePrices' : 'finalOfflinePrices'}} : {
                                items : {{$type == 'online' ? 'finalOnlinePrices' : 'finalOfflinePrices'}}.items.sort((a,b) => b.verified - a.verified)
                            },
                            updateSort{{$type}}: 'btn btn-sm btn-outline-primary',
                            priceSort{{$type}}: 'btn btn-sm btn-outline-primary',
                            verifySort{{$type}}: 'btn btn-sm btn-primary'
                        })">احراز هویت شده</button>
            </div>
        </div>
    </div>
    <amp-state id="{{$type == 'online' ? 'finalOnlinePrices' : 'finalOfflinePrices'}}">
        <script type="application/json">
            {
                "items": {!!json_encode($prices)!!}
            }
        </script>
    </amp-state>
    <amp-bind-macro
        id="formatNumber"
        arguments="value,fixed,point,thous"
        expression="
            (value<0?'-':'')+
            (abs(value)||0).toFixed(fixed||0).split('.').map(
                (v,i)=>i?v:v.split('').map(
                    (v,i,a)=>(
                    i&&(a.length-i)%3==0?thous||',':'')+v
                ).join('')
            ).join(point||'.')
        ">
    </amp-bind-macro>
    <amp-bind-macro id="customDate" arguments="value"
        expression="value.split(' ')[0] + ' ' +
            (value.split(' ')[1] == 'm' ? '@lang('DATE-m')' :
            (value.split(' ')[1] == 'd' ? '@lang('DATE-d')' :
            (value.split(' ')[1] == 'h' ? '@lang('DATE-h')' :
            (value.split(' ')[1] == 's' ? '@lang('DATE-s')' :
            (value.split(' ')[1] == 'y' ? '@lang('DATE-y')' :
            (value.split(' ')[1] == 'i' ? '@lang('DATE-i')' : ''))))))
    "></amp-bind-macro>
    <amp-list
        id="{{$type == 'online' ? 'finalOnlinePrices' : 'finalOfflinePrices'}}"
        src="amp-state:{{$type == 'online' ? 'finalOnlinePrices' : 'finalOfflinePrices'}}"
        [src]="{{$type == 'online' ? 'finalOnlinePrices' : 'finalOfflinePrices'}}.items"
        layout="responsive"
        width="100"
        height="45"
{{--        [height]="items.length * 250"--}}
        overflow
    >
        <template type="amp-mustache">
            <div class="product-price">
                <div class="row no-gutters">
                    <div class="product-price-col-1 col-xx-4 col-el-4 col-xl-4 col-lg-4 col-md-12 col-12 pt-2 pr-2 pl-2 pb-0">
                        <div class="text-lg product-price-store-name">
                            <a href="@{{user.seller.link}}" target="_blank" class="text-black">
                                @{{ user.seller.store_name }}
                            </a>
{{--                            @{{#verified}}--}}
                                <i class="it it-verified ml-1 text-primary" [hidden]="@{{ verified }} == true ? false : true " title="احراز هویت شده"></i>
{{--                            @{{/verified}}--}}
                        </div>
                        <div class="text-secondary d-flex justify-content-between">
                        <span class="product-price-city text-truncate">
                            <i class="it it-location"></i>
                            <a href="@{{user.city.link}}" target="_blank" class="text-secondary">
                                 @{{ user.city.name }}
                            </a>
                        </span>

                            <span class="num-fa product-price-guaranty">
                                <i class="it it-clock ml-1"></i>
                                <span [text]="customDate('@{{ last_update }}')"></span>
                            </span>
                        </div>
                    </div>
                    <div class="product-price-col-2 col-xx-5 col-el-5 col-xl-5 col-lg-5 col-md-6 col-12">
                        <div class="pt-2 pr-2 pl-2 pb-0 text-secondary text-center pt-2 pr-2 pl-2 pb-0">
                            @{{#guaranty_duration}}
                                <div>
                                    @{{ guaranty_duration }} ماه گارانتی
                                    @{{ guaranty.name }}
                                </div>
                            @{{/guaranty_duration}}
                            <div>@{{ description }}</div>
                        </div>
                    </div>
                    <div class="product-price-col-3 col-12">
                        <div class="pt-2 pr-2 pl-2 pb-0">
                            <div class="num-fa text-center">
                                <span class="text-el font-weight-bold" [text]="formatNumber(@{{ amount }})"></span>
                                <span class="text-secondary">@lang('Tooman')</span>
                            </div>

                            <div style="text-align: center">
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
                                @if($role == 'A')
                                    <button class="btn btn-sm but-report" on="tap:AMP.setState({priceId : @{{ id }},reportText: ''}),report-modal.open">
                                        <i class="it it-warning" title="گزارش"></i>
                                    </button>
                                @endif
                                @if ($type === 'online')
                                    <a
                                        href="@{{ buy_link }}"
                                        class="btn btn-outline-primary btn-blue text-center"
                                        target="_blank" rel="nofollow noopener"
                                        title="@lang('Internet buying from') @{{ user.seller.store_name}}">
                                        خرید اینترنتی
                                    </a>
                                @else
                                    <a
                                       href="@{{ buy_link }}"
                                       class="btn btn-outline {{$type === 'online' ? 'btn-blue' : 'btn-green'}}"
                                       target="_blank" rel="nofollow noopener"
                                       title="@lang('Internet buying from') @{{ user.seller.store_name }}"
                                    >اطلاعات فروشگاه</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </amp-list>
</div>


