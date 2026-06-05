@props([
    'type',
    'productName',
    'canSuspend' => false,
    'canEdit' => false,
    'direction' => 'asc',
    'sortField' => 'default',
    'prices' => [],
    'realTime' => null,
    'isDesktop' => false,
    'canReport' => true,
])
<div id="{{ $type }}-sellers" ref="test" @if(count($prices) > 0) class="bg-white rounded mb-3 product-prices" @endif>
    <div class="scroll-anchor">
        <span id="{{ $type }}PricesAnchor" class="anchor-point"></span>
    </div>
    <div class="product-prices-header p-3">
        <div class="row">
            <div class="col-xx-7 col-el-7 col-xl-7 col-lg-6 col-md-12 col-12">
                <h2 class="product-box-title" id="{{ $type . 'Prices' }}">
                    <i class="it it-store mr-1 text-danger"></i>
                    @if ($type === 'online')
                        فروشگاه های اینترنتی
                    @else
                        فروشگاه های فیزیکی
                    @endif
                    <span class="text-secondary">{{ $productName }}</span>
                </h2>
            </div>
            <div class="product-box-sorting col-xx-5 col-el-5 clo-xl-5 col-lg-6 col-md-12 col-12">
                <div>
                    <label>مرتب سازی:</label>
                    <div style="height: 35px">
                        <product-prices :sort-field="'{{$sortField}}'">
                            <template slot="actions" slot-scope="{sortFunc,intSortField}">
                                <button
                                        :class="intSortField ? (intSortField === '{{$type}}-data-updated-timestamp-desc' ? 'btn-primary' :'btn-outline-primary') : ''"
                                        class="btn btn-sm"
                                        @click="sortFunc('{{$type}}', 'data-updated-timestamp', 'desc')">آخرین
                                    بروزرسانی
                                </button>
                                <button
                                        :class="intSortField ? (intSortField === '{{$type}}-data-amount-asc' ? 'btn-primary' :'btn-outline-primary'):''"
                                        class="btn btn-sm"
                                        @click="sortFunc('{{$type}}', 'data-amount', 'asc')">ارزان ترین
                                </button>
                                <button
                                        :class="intSortField ? (intSortField === '{{$type}}-data-amount-desc' ? 'btn-primary' :'btn-outline-primary'):''"
                                        class="btn btn-sm but-expensive"
                                        @click="sortFunc('{{$type}}', 'data-amount', 'desc')">گران ترین
                                </button>
                                <button
                                        :class="intSortField ?(intSortField === '{{$type}}-data-verified-desc' ? 'btn-primary' :'btn-outline-primary'):''"
                                        class="btn btn-sm"
                                        @click="sortFunc('{{$type}}', 'data-verified', 'desc')">احراز هویت شده
                                </button>
                            </template>
                        </product-prices>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="{{$type}}-product-prices">
        @foreach($prices as $index => $price)
            <div class="product-price {{$type}}-product-price"
                 data-amount="{{$price['amount']}}"
                 data-updated-timestamp="{{$price['updated_timestamp']}}"
                 data-verified="{{$price['verified']}}"

            >
                @if($isDesktop)
                    <div class="row no-gutters">
                        <div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-12 col-12 p-3">
                            <div class="w-100 row">
                                <div class="col-lg-6 text-lg product-price-store-name d-flex">
                                    <a href="{{ $price['store_link'] }}" target="_blank" class="text-black">
                                        {{ $price['store'] }}
                                    </a>
                                    <div class="product-location-box text-truncate d-flex align-items-center">
                                        <i class="it it-location"></i>
                                        <span class="text-secondary ml-1">{{ $price['city'] }}</span>
                                    </div>
                                    <product-prices>
                                        <template slot="actions" slot-scope="{reportPrice}">
                                            <button class="btn btn-sm mobile-btn-report ml-1"
                                                    @click="reportPrice('{{ $price['id'] }}', '{{ $canReport }}')">
                                                <i class="it it-flag"></i>
                                                &nbsp;
                                                گزارش
                                            </button>
                                        </template>
                                    </product-prices>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mt-2 change-price-time price-time-alert text-left">
                                        @if($price['valid_status'] === 'expired' || $price['valid_status'] === 'expiring')
                                            <span class="it mr-1 it-alert">
                                            </span>
                                            {{$price['valid_status'] === 'expired' ? 'از بروزرسانی قیمت این فروشگاه بیشتر از 30 روز گذشته است.' : 'قیمت یا موجودی این فروشنده ممکن است به‌روز نباشد.'}}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="w-100 row">
                                <div class="col-lg-6">
                                    <div class="w-100 d-flex justify-content-start align-items-center text-secondary desktop-price-marked-container">
                                        <div class="experience-box d-flex num-fa">
                                            <i class="it it-clock mr-1"></i>
                                            <product-prices>
                                                <template slot="actions" slot-scope="{reformatNumericText}">
                                                    <span v-html="reformatNumericText('{{$price['seller_registered_at']}}', '{{$realTime}}')"></span>
                                                </template>
                                            </product-prices>
                                        </div>
                                        <div class="d-flex justify-content-start align-items-end">
                                            &nbsp;
                                            @if($price['verified'])
                                                <div class="verified-box">
                                                    <i class="it it-verified text-primary" title="احراز هویت شده"></i>
                                                    احراز هویت شده
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">


                                </div>
                            </div>
                            <div class="w-100 row product-price-store-details">
                                <div class="col-xx-6">
                                    <div class="text-secondary" style="line-height: 50px">
                                        <div class="guaranty-description-box guaranty-box">{{ $price['description'] }}</div>
                                    </div>
                                </div>
                                <div class="col-xx-6 d-flex guaranty-box justify-content-start align-items-center">
                                    @if($price['guaranty_duration'])
                                        {{ $price['guaranty_duration'] }} ماه گارانتی
                                        {{ $price['guaranty'] }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-6 col-12 p-3"
                             style="display: flex;flex-direction: column;justify-content: space-between">
                            <div class="num-fa text-right product-store-price-amount">
                                @if ($price['valid_status'] === 'expired')
                                    <div class="num-fa text-right product-store-price-amount">
                                        ناموجود
                                        (
                                        <span style="color: lightgrey">
                <span class="text-el font-weight-bold">{{ number_format($price['amount']) }}</span>
                <span class="ml-1">تومان</span>
            </span>
                                        )
                                    </div>
                                @else
                                    <span class="text-el font-weight-bold">{{ number_format($price['amount']) }}</span>
                                    <span class="ml-1">تومان</span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-end align-items-center product-store-price-details">
                                @if ($canEdit)
                                    <product-prices>
                                        <template slot="actions" slot-scope="{editPrice}">
                                            <button class="btn btn-sm but-edit"
                                                    @click="editPrice({{ json_encode($price) }})">
                                                <i class="it it-pencil" title="ویرایش"></i>
                                            </button>
                                        </template>
                                    </product-prices>
                                @endif
                                @if ($canSuspend)
                                    <product-prices>
                                        <template slot="actions" slot-scope="{suspend}">
                                            <button class="btn btn-sm but-suspend"
                                                    @click="suspend({{ $price['id'] }}, '{{ $price['store'] }}', '{{ $productName }}')">
                                                <i class="it it-remove_circle_outline" title="تعلیق"></i>
                                            </button>
                                        </template>
                                    </product-prices>
                                @endif
                                <div class="d-flex justify-content-end align-items-end">
                                    <div class="change-price-time">
                                        <div>
                                            تغییر قیمت:
                                        </div>
                                        <div>
                                            <product-prices :sort-field="'{{$sortField}}'">
                                                <template slot="actions" slot-scope="{timeDifferenceCalculator}">
                                                    <i class="it it-clock mr-1"></i>
                                                    <span v-html="timeDifferenceCalculator('{{$price['main_updated_at']}}', '{{$realTime}}')"
                                                          class="num-fa {{ $price['valid_status'] ? '' : 'product-price-not-updated' }}">
                                                  </span>
                                                </template>
                                            </product-prices>
                                        </div>
                                    </div>
                                    <a href="{{ $price['buy_link'] }}"
                                       class="btn m-0 btn-outline-primary {{ $type === 'online' ? 'btn-blue' : 'btn-green' }}"
                                       target="_blank" rel="{{ $price['bot'] ? 'nofollow noopener' : '' }}"
                                       title="{{ $type === 'online' ? 'مشاهده پیشنهاد' : 'تماس با فروشگاه' }} {{ $price['store'] }}">
                                        {{ $type === 'online' ? 'مشاهده پیشنهاد' : 'اطلاعات فروشگاه' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div>
                        <div class="mobile-price-box d-flex flex-column justify-content-between align-items-center">
                            <div class="section-1 w-100 mt-3">
                                <div class="text-lg product-price-store-name d-flex w-100 position-relative">
                                    <a href="{{ $price['store_link'] }}" target="_blank" class="text-black">
                                        {{ $price['store'] }}
                                    </a>
                                    <button class="btn btn-sm mobile-btn-report position-absolute">
                                        <product-prices>
                                            <template slot="actions" slot-scope="{reportPrice}">
                                                <span @click="reportPrice('{{ $price['id'] }}', '{{ $canReport }}')">
                                                <i class="it it-flag"></i>
                                                &nbsp;
                                                گزارش
                                                </span>
                                            </template>
                                        </product-prices>
                                    </button>
                                </div>
                                <div class="mobile-price-details-box">
                                    <div class="experience-box d-inline-flex justify-content-between align-items-center num-fa m-2"
                                         style="height: 30px;min-width: 200px">
                                        <i class="it it-clock mr-1"></i>
                                        <div>
                                            <product-prices>
                                                <template slot="actions" slot-scope="{reformatNumericText}">
                                                    <span v-html="reformatNumericText('{{$price['seller_registered_at']}}', '{{$realTime}}')"></span>
                                                </template>
                                            </product-prices>
                                        </div>
                                    </div>
                                    @if($price['verified'])
                                        <div class="verified-box d-inline-block m-2">
                                            <i class="it it-verified text-primary" title="احراز هویت شده"></i>
                                            احراز هویت شده
                                        </div>
                                    @endif
                                    <div class="product-location-box d-inline-flex align-items-center d-inline-block m-2">
                                        <i class="it it-location"></i>
                                        <span class="text-secondary ml-1">{{ $price['city'] }}</span>
                                    </div>
                                    @if($price['guaranty_duration'])
                                        <div class="d-inline-block text-secondary mobile-guaranty-box num-fa d-inline-flex align-items-center m-2">
                                            {{ $price['guaranty_duration'] }}
                                            {{ $price['guaranty'] }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @if($price['description'])
                                <div class="section-4 w-100 text-center">
                                    {{ $price['description'] }}
                                </div>
                            @endif
                            @if($price['valid_status'] !== 'valid')
                                <div class="section-2 w-100 text-center">
                                    <div class="change-price-time price-time-alert text-center m-0">
                                        @if($price['valid_status'] === 'expired' || $price['valid_status'] === 'expiring')
                                            <span class="it mr-1 it-alert"></span>
                                        @endif
                                        @if($price['valid_status'] === 'expired')
                                            از بروزرسانی قیمت این فروشگاه بیشتر از 30 روز گذشته است.
                                        @elseif($price['valid_status'] === 'expiring')
                                            قیمت یا موجودی این فروشنده ممکن است به‌روز نباشد.
                                        @endif
                                    </div>
                                </div>
                            @endif
                            <div class="section-3 w-100 text-center">
                                <div class="num-fa text-center product-store-price-amount mobile-product-store-price-amount">
                                    @if($price['valid_status'] === 'expired')
                                        ناموجود
                                        (
                                        <span style="color: lightgrey">
                        <span class="text-el font-weight-bold">{{ number_format($price['amount']) }}</span>
                        <span class="ml-1">تومان</span>
                    </span>
                                        )
                                    @else
                                        <span class="text-el font-weight-bold">{{ number_format($price['amount']) }}</span>
                                        <span class="ml-1">تومان</span>
                                    @endif
                                </div>
                                <a href="{{ $price['buy_link'] }}"
                                   class="btn mt-2 mb-1 btn-primary text-white {{ $type === 'online' ? 'btn-blue' : 'btn-green' }}"
                                   target="_blank" rel="{{ $price['bot'] ? 'nofollow noopener' : '' }}"
                                   title="{{ ($type === 'online' ? 'مشاهده پیشنهاد' : 'تماس با فروشگاه') . ' ' . $price['store'] }}">
                                    @if($type === 'online')
                                        مشاهده پیشنهاد
                                    @else
                                        اطلاعات فروشگاه
                                    @endif
                                </a>
                                <div class="num-fa change-price-time m-auto d-flex align-items-center">
                                    تغییر قیمت:
                                    &nbsp;
                                    <product-prices :sort-field="'{{$sortField}}'">
                                        <template slot="actions" slot-scope="{timeDifferenceCalculator}">
                                            <i class="it it-clock mr-1"></i>
                                            <span v-html="timeDifferenceCalculator('{{$price['main_updated_at']}}', '{{$realTime}}')"
                                                  class="num-fa {{ $price['valid_status'] ? '' : 'product-price-not-updated' }}">
                                                  </span>
                                        </template>
                                    </product-prices>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            @if($index + 1 < count($prices))
                <div class="line-box"></div>
            @endif
        @endforeach
    </div>
</div>