@foreach ($items as $wonder)
    @if($wonder->widget && $wonder->widget->data)
        <div id="wonder-suggestions" class="{{ isset($css_class) ? $css_class : '' }}">
            <div class="container">
                <div class="row no-gutters {{count($items) === 1 ? 'si' : ''}}" style="">
                    @foreach($wonder->widget->data['items'] as $item)
                        <div class="col">
                            <div class="shadow-sm bg-white rounded ws-item">
                                <div class="text-center">
                                    <div class="image-box">
                                        <a href="{{$item['image']['link']}}" title="" rel="nofollow noopener" target="_blank">
                                            @if($item['image'])
                                                <amp-img src="{{$item['image']['url']['mu']}}"
                                                     class="image"
                                                     width="199"
                                                     height="142"
                                                >
                                                </amp-img>
                                            @endif
                                        </a>
                                    </div>
                                </div>
                                <div class="title mt-2 mb-2">
                                    <a href="{{$item['button1_link']}}" rel="nofollow noopener" target="_blank">
                                        {{ $item['button1'] }}
                                    </a>
                                </div>
                                <div class="store-name">
                                    <a href="{{$item['button2_link']}}" class="text-primary" rel="nofollow noopener" target="_blank">
                                        <i class="it it-store"></i>
                                        {{ $item['button2'] }}
                                    </a>
                                </div>
                                <div class="buy-button">
                                    <a href="{{$item['button1_link']}}" rel="nofollow noopener" target="_blank"
                                       class="btn btn-primary shadow-sm btn-block">
                                        خرید
                                        <i class="it it-arrow-left text-sm"></i>
                                    </a>
                                </div>
                                <div class="prices num-fa ">
                                    <div class="text-lg">
                                        <span class="amount text-black font-weight-bold">
                                            {{ number_format($item['price_with_discount'] )}}
                                        </span>
                                        <span class="currency text-secondary">تومان</span>
                                    </div>
                                    <div class="text-changed text-sm">
                                                <span class="amount text-secondary">
                                                    {{ number_format($item['price']) }}
                                                </span>
                                        <span class="currency text-secondary">تومان</span>
                                    </div>
                                </div>
                                <div class="time num-fa">
                                    @if(\Carbon\Carbon::now()->diffInMinutes($item['end_at_en']) || \Carbon\Carbon::now()->diffInHours($item['end_at_en']) || \Carbon\Carbon::now()->diffInDays($item['end_at_en']) )
                                        <i class="it it-time text-secondary"></i>
                                        <div style="margin-left: 16px;">
                                            <div class="value text-black">
                                                <span>{{ \Carbon\Carbon::now()->diffInMinutes($item['end_at_en']) }}</span>
                                                <span class="sep">:</span>
                                                <span>{{ \Carbon\Carbon::now()->diffInHours($item['end_at_en']) }}</span>
                                                <span class="sep">:</span>
                                                <span>{{ \Carbon\Carbon::now()->diffInDays($item['end_at_en']) }}</span>
                                            </div>
                                            <div class="label">
                                                <span>دقیقه</span>:
                                                <span>ساعت</span>:
                                                <span>روز</span>
                                            </div>
                                        </div>
                                    @else
                                        <span class="ws-end">اتمام فروش ویژه</span>
                                    @endif
                                </div>
                                <div class="discount num-fa">
                                    %{{ number_format((($item['price'] - $item['price_with_discount']) / $item['price']) * 100) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endforeach