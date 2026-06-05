{{--<template v-if="dataItems.length > 3 && (['xx', 'el', 'xl', 'lg'].indexOf($root.device()) > -1)">--}}
<div class="it-takhfif {{ isset($css_class) ? $css_class : '' }}">
    <div class="it-takhfif-bg container">
            <amp-carousel id="it-takhfif-carousel"
                          class="m-auto"
                          width="auto"
                          height="310"
                          role="region"
                          layout="fixed-height"
                          autoplay delay="5000"
                          type="slides" dir="rtl" loop>
                @foreach($items as $item)
                    @php
                        $now = floor(\Carbon\Carbon::now()->timestamp);
                        $percent = 100 - floor(((($item['end_at_seconds'] - $now)/$item['duration_seconds']) * 100));
                        if ($percent > 100){
                            $percent = 100;
                        }elseif ($percent < 0){
                            $percent = 0;
                        }
                        $item['time_percent'] = $percent;
                        $remain_time = $item['end_at_seconds'] - $now;
                        if ($percent >= 0 && $percent <= 100){
                            $remain_time = $item['end_at_seconds'] - $now;
                            if ($remain_time > 86400){
                                $remain_time = floor($remain_time/86400);
                            }else{
                                $h = floor($remain_time/3600);
                                $m = floor(($remain_time - $h * 3600) / 60);
                                $s = $remain_time - $h * 3600 - $m * 60;
                                $remain_time = ($h < 10 ? '0'.$h : $h).' : '.($m < 10 ? '0'.$m : $m).' : '.($s < 10 ? '0'.$s : $s);
                            }
                        }
                        $item['remain_time'] = $remain_time;
                    @endphp
                    <div class="it-takhfif-slide text-center">
                        <a href="{{$item['link_owner']}}" target="_blank" rel="nofollow noopener sponsored">
                            <div class="it-takhfif-vc-container">
                                <span class="it-takhfif-vc ">{{ $item['title'] }}</span>
                            </div>
                        </a>
{{--                        <a href="{{$item['link_image']}}" target="_blank" rel="nofollow noopener sponsored">--}}
                            <amp-img src="{{$item['image']['jpg']['1x']}}"
                                     width="180"
                                     height="140"
                                     title="{{ $item['title'] }}"
                                     alt="{{ $item['alt'] }}">
                            </amp-img>
{{--                        </a>--}}
                        <div class="num-fa price-1">
                            <span class="it-takhfif-percent rounded mr-1">%{{ $item['discount_percent'] }}</span>
                            <span class="text-changed text-secondary">{{ number_format($item['price']) }}</span>
                        </div>
                        <div class="num-fa price-2 rtl">
                            <span class="text-lg font-weight-bold">{{ number_format($item['price_with_discount']) }}</span>
                            <span class="text-sm mr-1">تومان</span>
                        </div>
                        <div class="it-takhfif-time-percent-bar">
                            <div class="it-takhfif-time-percent-value"
                                 style="width:{{$item['time_percent']}}%;">
                            </div>
                        </div>
                        <div class="row m-0 pt-2">
                            <div class="col-7 text-right it-takhfif-vc-container" >
                                <a href="{{$item['link_owner']}}" target="_blank" rel="nofollow noopener sponsored"
                                   class="it-takhfif-store-name">
                                    <span class="mb-0">
                                        <i class="it it-store"></i>
                                        {{ $item['store_name'] }}
                                    </span>
                                </a>
                            </div>
                            <div class="col-5 text-left text-secondary it-takhfif-vc-container">
                                @if($item['in_stock'])
                                    <div class="it-takhfif-time num-fa text-sm it-takhfif-vc">
                                        @if($item['time_percent'] && $item['time_percent'] < 100)
                                            @if(gettype($item['remain_time']) == 'number')
                                                <span>
                                                    {{ $item['remain_time'] }} روز باقی مانده
                                                </span>
                                            @else
                                                <span class="pr-3 pl-0" dir="rtl">
                                                    <i class="it it-time"></i>
                                                    {{ $item['remain_time'] }}
                                                </span>
                                            @endif
                                        @else
                                            <div class="text-danger">
                                                اتمام فروش ویژه
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="text-danger it-takhfif-time text-sm it-takhfif-vc">
                                        اتمام موجودی
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </amp-carousel>
    </div>
</div>