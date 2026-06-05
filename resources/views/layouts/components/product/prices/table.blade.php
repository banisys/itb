@php
    if (!isset($canAdminEditPrice)) {
        $canAdminEditPrice = false;
    }
    if (!isset($canReport)) {
        $canReport = false;
    }
@endphp
<table class="table table-bordered table-sm text-center table-responsive-sm table-prices">
    <thead>
    <tr>
        @if ($canAdminEditPrice)
            <th style="width:1%"></th>
        @endif
        <th class="d-xl-table-cell d-lg-table-cell d-md-table-cell d-none">@lang('City')</th>
        <th>@lang('Store')</th>
        <th>@lang('Price (Rial)')</th>
        <th class="d-xl-table-cell d-lg-table-cell d-md-table-cell d-none">@lang('Updated At')</th>
        <th class="d-xl-table-cell d-lg-table-cell d-md-table-cell d-none">@lang('Guaranty')</th>
            {{--
        <th class="d-xl-table-cell d-lg-table-cell d-md-table-cell d-none">@lang('Duration (Month)')</th>
            --}}
        <th class="d-xl-table-cell d-none">@lang('Description')</th>
        <th style="width:1%">@lang('TEL')</th>
        <th style="width:1%">
            {{ $type === 'online' ? __('Internet Buying') : __('Site Address') }}
        </th>
        @if ($canReport)
            <th style="width:1%" class="text-danger">@lang('Report')</th>
        @endif
    </tr>
    </thead>
    <tbody>
    @foreach($prices as $price)
        <tr>
            @if ($canAdminEditPrice)
                <td class="nowrap">
                    <button @click.prevent="adminEditPrice({{ $price->id }}, {{ $price->amount }}, '{{ $price->user->seller->store_name }}')" class="btn btn-primary btn-sm">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <button @click.prevent="adminSuspendPrice({{ $price->id }}, '{{ $price->user->seller->store_name }}', '{{ $product->name }}')" class="btn btn-warning btn-sm ml-1">
                        <i class="fa fa-minus-circle"></i>
                    </button>
                </td>
            @endif

            <td class="d-xl-table-cell d-lg-table-cell d-md-table-cell d-none">
                {{ $price->user->city->name }}
            </td>
            <td><a href="{{ route('site.seller', ['seller_alias' => $price->user->seller->alias]) }}"
                   target="_blank">{{ $price->user->seller->store_name  }}</a></td>
            <td>{{ number_format($price->amount) }}</td>
            <td class="d-xl-table-cell d-lg-table-cell d-md-table-cell d-none">
                @php
                    $d = explode(' ', $price->last_update);
                @endphp
                {{ $d[0] }} @lang('DATE-' . $d[1])
            </td>
            <td class="d-xl-table-cell d-lg-table-cell d-md-table-cell d-none">
                @if ($price->guaranty)
                    <a
                            href="{{ $price->guaranty->link }}">
                        {{ $price->guaranty->name }}
                    </a>
                    @if ($price->guaranty_duration > 0)
                        ({{ $price->guaranty_duration . ' ' . __('Month') }})
                    @endif
                @endif
            </td>
            <td style="max-width: 280px" class="text-left d-xl-table-cell d-none">
                <div class="text-truncate" title="{{ $price->description }}" data-toggle="tooltip">{{ $price->description }}</div>
            </td>
            <td><a href="{{ route('site.seller', ['seller_alias' => $price->user->seller->alias]) }}"
                   class="btn btn-sm btn-secondary"><i class="fa fa-phone fa-lg"></i></a></td>
            <td>
                @if ($type === 'online')
                    @if ($price->url)
                        <a @click="gtag('event', 'Click', {'event_category': 'PriceBot', 'event_label': '{{ $price->analytics }}'})"
{{--                           href="{{ route('site.redirect.buy', ['id' => $price->id]) }}"--}}
                           href="{{ $price->bot_url }}"
                           class="btn btn-sm btn-success" target="_blank" title="@lang('Internet buying from') {{ $price->user->seller->store_name }}"
                           rel="nofollow noopener" data-toggle="tooltip">
                            <i class="fa fa-shopping-basket fa-lg"></i>
                        </a>
                    @endif
                @else
                    @if ($price->url)
                        <a @click="gtag('event', 'Click', {'event_category': 'PriceMan', 'event_label': '{{ $price->analytics }}'})"
{{--                           href="{{ route('site.redirect.buy', ['id' => $price->id]) }}" --}}
                            href="{{ $price->bot_url }}"
                           class="btn btn-sm btn-success" target="_blank" title="{{ $price->user->seller->store_name }}"
                           rel="nofollow noopener" data-toggle="tooltip">
                            <i class="fa fa-globe fa-lg"></i>
                        </a>
                    @endif
                @endif
            </td>
            @if ($canReport)
                <td class="nowrap">
                    <a class="text-danger" href="#" @click.prevent="reportPrice({{ $price->id }}, {{ \Illuminate\Support\Facades\Auth::check() }})">
                        <i class="fa fa-exclamation-triangle"></i>
                    </a>
                </td>
            @endif
        </tr>
    @endforeach
    </tbody>
</table>
