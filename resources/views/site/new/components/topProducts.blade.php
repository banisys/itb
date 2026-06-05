<div class="@if(isset($is_desktop) && $is_desktop) container p-0 @else m-tp-box @endif  tp-box" id="best-selling-digital-products">

    {!! $title !!}
    @if(isset($is_desktop) && $is_desktop)
        <div class="w-100" style="height: 245px;">
            <h-carousel-one class="d-flex home-carousel-one tp-carousel" :items="{{ json_encode($items) }}">
                {{--
                @foreach($items as $product)
                    <slide class="tp-slide">
                        <div class="tp-product-box text-center" dir="rtl">
                            <a href="{{$product['link']}}">
                                @if ($product['image'])
                                <picture>
                                    <source
                                            srcset="{{$product['image']['url']['small_webp'] . ' , ' . $product['image']['url']['small_webp_1_5x'] . '1.5x'.' , ' . $product['image']['url']['small_webp_2x'] . '2x'}}"
                                            type="image/webp">
                                    <source
                                            srcset="{{$product['image']['url']['small'] . ' , ' . $product['image']['url']['small_1_5x'].  '1.5x'.' , '  .$product['image']['url']['small_2x'] . '2x'}}"
                                            type="image/jpg">

                                    <img src="{{$product['image']['url']['small']}}" title="{{$product['name']}}"
                                         alt="{{$product['name']}}"
                                         class="product-image"/>
                                </picture>
                                @endif
                            </a>
                            <div class="hc-product-name mt-3">
                                <a href="{{$product['link']}}">
                                    {{ $product['name'] }}
                                </a>
                            </div>
                        </div>
                    </slide>
                @endforeach
                --}}
            </h-carousel-one>
        </div>
    @else
        <div class="w-100 mobile-best-selling-products-box mt-3">
            <div class="w-100 overflow-auto" style="height: 200px">
                <div class="d-flex" style="width: max-content">
                    @foreach($items as $product)
                        <div class="m-tp-item text-center pr-2 pl-2">
                            <a href="{{$product['link']}}">
                                @if ($product['image'])
                                    <picture>
                                        <source
                                                srcset="{{$product['image']['url']['small_webp'] . ' , ' . $product['image']['url']['small_webp_1_5x'] . '1.5x'.' , ' . $product['image']['url']['small_webp_2x'] . '2x'}}"
                                                type="image/webp">
                                        <source
                                                srcset="{{$product['image']['url']['small'] . ' , ' . $product['image']['url']['small_1_5x'].  '1.5x'.' , '  .$product['image']['url']['small_2x'] . '2x'}}"
                                                type="image/jpg">
                                        <img
                                                srcset="{{$product['image']['url']['small'] . ' 1x, ' .
                                                $product['image']['url']['small_2x'] . ' 2x'}}"
                                                src="{{$product['image']['url']['small']}}" title="{{$product['name']}}"
                                                alt="{{$product['name']}}"
                                                class="product-image"
                                                width="164"
                                                height="150"
                                        />
                                    </picture>
                                @endif
                            </a>
                            <div class="mobile-product-name w-100">
                                <a href="{{$product['link']}}">
                                    {{ $product['name'] }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>