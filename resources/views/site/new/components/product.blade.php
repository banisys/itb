@if($desktop)
    <h2 class="mb-3 hppb-h2">
        محبوب ترین ها در
        <a href="https://www.itbazar.com/sc_{{$item['id']}}.aspx">
            {{$item['name']}}
        </a>
    </h2>
    <div class="w-100 mb-3" style="height: 290px;">
        <h-carousel-one class="d-flex home-carousel-one" :items="{{ json_encode($item['products']) }}" with-price>
            {{--home-carousel-one-overflow--}}

            @foreach($item['products'] as $product)
                <slide>
                    <div class="hc-product-box text-center" dir="rtl">
                        <a href="{{$product['link']}}">
                            <picture>
                                <source
                                        srcset="{{$product['image']['url']['small_webp'] . ' , ' . $product['image']['url']['small_webp_1_5x'] . '1.5x'.' , ' . $product['image']['url']['small_webp_2x'] . '2x'}}"
                                        type="image/webp">
                                <source
                                        srcset="{{$product['image']['url']['small'] . ' , ' . $product['image']['url']['small_1_5x'].  '1.5x'.' , '  .$product['image']['url']['small_2x'] . '2x'}}"
                                        type="image/jpg">

                                <img src="{{$product['image']['url']['small']}}" title="{{$item['name']}}"
                                     alt="{{$product['name']}}"
                                     class="product-image"/>
                            </picture>
                        </a>
                        <div class="hc-product-name">
                            <a href="{{$product['link']}}">
                                {{ $product['name'] }}
                            </a>
                        </div>
                        <div class="col-sm-12 text-center  pt-2 pb-2 hc-price-box num-fa pt-2 pb-2 mt-3">
                            @if($product['amount'])
                                {{ number_format($product['amount']) }}
                                <span class="text-secondary h6 small">تومان</span>
                            @else
                                ناموجود
                            @endif
                        </div>
                        <div class="col-sm-12 text-center text-secondary num-fa">
                            <div class="hc-sellers-count-box">
                                @if($product['sellers_count'])
                                    <div class="d-flex align-items-center justify-content-center">
                                        <span><i class="it it-store"></i></span>
                                        &nbsp;
                                        <span>{{ $product['sellers_count'] }} </span>
                                        &nbsp;
                                        <span>فروشگاه</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </slide>
            @endforeach

        </h-carousel-one>
    </div>
@else
    <h2 class="mb-3">
        محبوب ترین ها در
        <a href="https://www.itbazar.com/sc_{{$item['id']}}.aspx">
            {{$item['name']}}
        </a>
    </h2>
    <div class="w-100 overflow-auto" style="height: 275px">
        <!-------------------->
        <div class="d-flex mhppb-container" style="width: max-content">
            @foreach($item['products'] as $product)
                <div class="mhppb-item">
                    <a href="{{$product['link']}}">
                        <picture>
                            <source
                                    srcset="{{$product['image']['url']['small_webp'] . ' , ' . $product['image']['url']['small_webp_1_5x'] . '1.5x'.' , ' . $product['image']['url']['small_webp_2x'] . '2x'}}"
                                    type="image/webp">
                            <source
                                    srcset="{{$product['image']['url']['small'] . ' , ' . $product['image']['url']['small_1_5x'].  '1.5x'.' , '  .$product['image']['url']['small_2x'] . '2x'}}"
                                    type="image/jpg">
                            <img src="{{$product['image']['url']['small']}}"
                                 srcset="{{$product['image']['url']['small'].  ' 1x'.', '  .$product['image']['url']['small_2x'] . ' 2x'}}"
                                 title="{{$item['name']}}"
                                 alt="{{$product['name']}}"
                                 class="product-image"
                                 width="164"
                                 height="150"
                            />
                        </picture>
                    </a>
                    <div class="mobile-product-name w-100 px-2">
                        <a href="{{$product['link']}}">
                            {{ mb_strlen($product['name']) < 45 ? $product['name'] : mb_substr($product['name'], 0, 45) . '...' }}
                        </a>
                    </div>
                    <div class="col-sm-12 text-center  pt-2 pb-0 price-box num-fa">
                        @if($product['amount'])
                            {{ number_format($product['amount']) }}
                            <span class="text-secondary h6 small">تومان</span>
                        @else
                            ناموجود
                        @endif
                    </div>
                    <div class="col-sm-12 text-center text-secondary num-fa">
                        <div class="sellers-count-box">
                            @if($product['sellers_count'])
                                <div class="d-flex align-items-center justify-content-center">
                                    <span><i class="it it-store"></i></span>
                                    &nbsp;
                                    <span>{{ $product['sellers_count'] }} </span>
                                    &nbsp;
                                    <span>فروشگاه</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

