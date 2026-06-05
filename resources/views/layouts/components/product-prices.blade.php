@foreach ($prices as $price)
    <div class="{{ isset($cssClass) ?? $cssClass }} border-bottom p-2">
        <div class="row">
            <div class="col-xx-8 col-el-8 col-xl-7 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-12">
                <div class="row">
                    <div class="col-xx-5 col-el-5 col-xl-5 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                        <div class="font-weight-bold text-md mb-2">
                            <a href="{{ $price->user->seller->link }}" target="_blank" rel="nofollow noopener" class="text-dark">
                                {{ $price->user->seller->store_name }}
                            </a>
                        </div>
                        <div class="row text-secondary text-sm">
                            <div class="col-4">
                                <i class="it it-location"></i>
                                {{ $price->user->city->name }}
                            </div>
                            <div class="col-8 num-fa">
                                <i class="it it-time"></i>
                                {{ \App\Helpers\Helper::diffForHumans($price->updated_at) }}
                            </div>
                        </div>
                    </div>
                    <div class="col-xx-7 col-el-7 col-xl-7 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                        <div class="text-secondary num-fa text-sm">
                            @if ($price->guaranty)
                                @if ($price->guaranty_duration > 0)
                                    {{ $price->guaranty_duration . ' ' . __('Month') }}
                                @endif
                                <a href="{{ $price->guaranty->link }}" target="_blank" class="text-secondary">
                                    گارانتی {{ $price->guaranty->name }}
                                </a>
                            @endif
                        </div>
                        <div class="text-truncate text-secondary num-fa text-sm" title="{{ $price->description }}" data-toggle="tooltip">
                            {{ $price->description }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xx-4 col-el-4 col-xl-5 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-12">
                <div class="row no-gutters">
                    @if ($price->user->seller->agency === 'a' || $price->user->seller->identity === 'a')
                        <div class="col-xx-8 col-el-7 col-xl-7 col-lg-8 col-md-7 col-sm-none col-tm-none col-none"></div>
                        <div class="col-xx-4 col-el-5 col-xl-5 col-lg-4 col-md-5 col-sm-none col-tm-none col-none">
                            <div class="mb-2 text-center">
                                @if ($price->user->seller->identity === 'a')
                                    <span title="احراز هویت شده" class="seller-badge">
                                        <i class="it it-fingerprint"></i>
                                        <i class="it it-done1"></i>
                                    </span>
                                @endif
                                @if ($price->user->seller->agency === 'a')
                                    <span title="نمایندگی رسمی  {{ $price->user->agency_names }}" class="seller-badge">
                                        <i class="it it-store"></i>
                                        <i class="it it-done1"></i>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-xx-none col-el-none col-xl-none col-lg-none col-md-none col-sm-12 col-tm-12 col-12">
                            <div class="mb-3 mt-3">
                                @if ($price->user->seller->identity === 'a')
                                    <div class="mobile-seller-badge text-truncate">
                                        <span class="mobile-seller-badge-text">
                                            احراز هویت شده
                                        </span>
                                        <span title="احراز هویت شده" class="seller-badge">
                                            <i class="it it-fingerprint"></i>
                                            <i class="it it-done1"></i>
                                        </span>
                                    </div>
                                @endif
                                @if ($price->user->seller->agency === 'a')
                                    <div class="mobile-seller-badge">
                                        <span class="mobile-seller-badge-text text-truncate">
                                            نمایندگی رسمی  {{ $price->user->agency_names }}
                                        </span>
                                        <span title="نمایندگی رسمی  {{ $price->user->agency_names }}" class="seller-badge">
                                            <i class="it it-store"></i>
                                            <i class="it it-done1"></i>
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="col-xx-8 col-el-7 col-xl-7 col-lg-8 col-md-7 col-sm-8 col-tm-7 col-12">
                        <a class="text-secondary text-sm mr-3 report-violation"
                           href="#"
                           data-toggle="tooltip"
                           data-original-title="گزارش تخلف"
                           @click.prevent="reportPrice({{ $price->id }}, {{ auth()->check() }})">
                            <i class="fa fa-exclamation-triangle"></i>
                        </a>

                        <span>
                            <span class="num-fa font-weight-bold text-lg">{{ number_format($price->amount) }} </span>
                            <span class="text-secondary"> تومان</span>
                        </span>

                        @if ($canAdminEditPrice)
                            <button @click.prevent="adminEditPrice({{ $price->id }}, {{ $price->amount }}, '{{ $price->user->seller->store_name }}')"
                                    class="btn btn-sm float-left mt-1">
                                <i class="fa fa-pencil text-primary"></i>
                            </button>
                            <button @click.prevent="adminSuspendPrice({{ $price->id }}, '{{ $price->user->seller->store_name }}', '{{ $product->name }}')"
                                    class="btn btn-sm float-left mt-1 mr-1">
                                <i class="fa fa-minus-circle text-warning"></i>
                            </button>
                        @endif
                    </div>
                    <div class="col-xx-4 col-el-5 col-xl-5 col-lg-4 col-md-5 col-sm-4 col-tm-5 col-12">
                        @if ($price->bot_url && $price->bot_status === 'a' && $price->last_updated_by === 'BOT')
                            <a @click="gtag('event', 'Click', {'event_category': 'PriceBot', 'event_label': '{{ $price->analytics }}'})"
{{--                               href="{{ route('site.redirect.buy', ['id' => $price->id]) }}" --}}
                               href="{{$price->url}}"
                               class="btn btn-primary btn-block"
                               target="_blank"
                               title="@lang('Internet buying from') {{ $price->user->seller->store_name }}"
                               rel="nofollow noopener" data-toggle="tooltip">
                                <i class="it it-cart it-lg-fix-v"></i>
                                خرید اینترنتی
                            </a>
                        @elseif ($price->bot_url && $price->bot_status === 'a' && $price->last_updated_by === 'MAN')
                            <a @click="gtag('event', 'Click', {'event_category': 'PriceMan', 'event_label': '{{ $price->analytics }}'})"
{{--                               href="{{ route('site.redirect.buy', ['id' => $price->id]) }}"--}}
                               href="{{$price->url}}"
                               class="btn btn-primary btn-block"
                               target="_blank"
                               title="{{ $price->user->seller->store_name }}"
                               rel="nofollow noopener" data-toggle="tooltip">
                                <i class="it it-bag it-lg-fix-v"></i>
                                خرید اینترنتی
                            </a>
                        @else
                            <a @click="gtag('event', 'Click', {'event_category': 'PriceMan', 'event_label': '{{ $price->analytics }}'})"
{{--                               href="{{ $price->user->seller->link }}"--}}
                               href="{{$price->url}}"
                               class="btn btn-custom-green btn-block" target="_blank"
                               title="تماس با فروشگاه {{ $price->user->seller->store_name }}"
                               rel="nofollow noopener" data-toggle="tooltip">
                                <i class="it it-contact-us it-lg-fix-v"></i>
                                تماس تلفنی
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
