@if (isset($modules['position-11']) && $modules['position-11'] ->count())
    <div id="wonder-suggestions" class="{{ isset($css_class) ? $css_class : '' }}">
        @foreach ($modules['position-11'] as $module)
            @if ($module->widget && $module->widget->data)
                <wonder-suggestions :items="{{ $module->widget->data['items'] }}"></wonder-suggestions>
            @endif
        @endforeach
    </div>
@endif

{{--
<div id="wonder-suggestions" class="mb-3 pt-4 pb-4">
    <div class="container">
        @if (count($data['items']) === 1)
            <div class="row no-gutters">
                <div class="col-xx-3 col-el-3">
                    <h3 class="box-title text-white">پیشنهادات شگفت انگیز</h3>
                    <div class="text-center p-3">
                        <picture>
                            <img src="{{ asset('images/wonder-itbazar.webp') }}" width="220" height="313"/>
                        </picture>
                    </div>
                </div>
                <div class="col-xx-9 col-el-9 text-center">
                    <div class="p-3 col-1 bg-white">
                        OK
                    </div>
                </div>
            </div>
        @else
            <div class="row no-gutters">
                <div class="col">
                    <h3 class="box-title text-white">پیشنهادات شگفت انگیز</h3>
                    <div class="text-center p-3">
                        <picture>
                            <img src="{{ asset('images/wonder-itbazar.webp') }}" width="220" height="313"/>
                        </picture>
                    </div>
                </div>

                @foreach ($data['items'] as $item)
                    <div class="col">
                        <div class="shadow-sm bg-white p-3">
                            <div class="text-center">
                                <div class="image-box mb-5">
                                    <a href="" title="">
                                        <picture>
                                            <img src="{{ $item->image['url']['original'] }}" width="217" height="142"/>
                                        </picture>
                                    </a>
                                    <div class="discount num-fa">
                                        %{{ round((($item->price - $item->price_with_discount) / $item->price) * 100) }}
                                    </div>
                                </div>
                            </div>
                            <div class="title mt-2 mb-2">
                                <a href="#">
                                    {{ $item->button1 }}
                                </a>
                            </div>
                            <div class="font-weight-bold">
                                <a href="#" class="text-primary">
                                    <i class="it it-store"></i>
                                    {{ $item->button2 }}
                                </a>
                            </div>
                            <div class="prices num-fa ">
                                <div class="text-lg">
                                    <span class="amount text-black font-weight-bold">{{ number_format($item->price_with_discount) }}</span>
                                    <span class="currency text-secondary">تومان</span>
                                </div>
                                <div class="text-changed text-sm">
                                    <span class="amount text-secondary">{{ number_format($item->price) }}</span>
                                    <span class="currency text-secondary">تومان</span>
                                </div>
                            </div>
                            <div class="time num-fa text-right pt-3">
                                <i class="it it-time text-secondary"></i>
                                <div style="margin-left: 16px;">
                                    <div class="value text-black">
                                        <span>80</span>:
                                        <span>25</span>:
                                        <span>59</span>
                                    </div>
                                    <div class="label">
                                        <span>روز</span>:
                                        <span>ساعت</span>:
                                        <span>دقیقه</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
--}}
