@php
    $canAdminEditPrice = $canReport = false;
    if (isset($user) && $user) {
        if ($user->group === 'admin') {
            if ($user->can('status', 'App\Price') && $user->can('update', 'App\Price') && $user->can('delete', 'App\Price') &&
                $user->can('create', 'App\Violation')) {
                $canAdminEditPrice = true;
            }
        }
    }
    $canReport = true;
@endphp
@if ($canAdminEditPrice)
    <suspend-price :user="{{ $user }}"></suspend-price>
@endif

@if (!$prices['prices_online']->count()  && !$prices['prices_offline']->count())
    <div class="alert alert-info">@lang('MSG-product-no-prices :product', ['product' => $product->name])</div>

    @if ($prices['prices_old']->count())
        <div class="accordion" id="accordion-old-prices">
            <div class="card">
                <div class="card-header" id="accordion-old-prices-heading">
                    <div class="mb-0">
                        <h3>
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                    data-target="#accordion-old-prices-collapse" aria-expanded="false"
                                    aria-controls="accordion-old-prices-collapse">
                                @lang('Prices of old products :name', ['name' => $product->name])
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </h3>
                    </div>
                </div>

                <div id="accordion-old-prices-collapse" class="collapse" aria-labelledby="accordion-old-prices-heading"
                     data-parent="#accordion-old-prices">
                    <div class="card-body">
                        @component('layouts.components.product.prices.table',
                            ['prices' => $prices['prices_old'], 'user' => $user, 'product' => $product, 'canReport' => $canReport,
                            'canAdminEditPrice' => $canAdminEditPrice, 'type' => 'old'])
                        @endcomponent
                    </div>
                </div>
            </div>
        </div>
    @endif

@else
    <div class="alert alert-info">@lang('MSG-product-prices', ['safe_buy_link ' => '<a href="https://www.itbazar.com/mag/%D8%B1%D8%A7%D9%87%D9%86%D9%85%D8%A7%DB%8C-%D8%AE%D8%B1%DB%8C%D8%AF-%D8%A7%DB%8C%D9%86%D8%AA%D8%B1%D9%86%D8%AA%DB%8C-%D8%A7%D9%85%D9%86/" target="_blank">' . __('Safety Buy Help') . '</a> '])</div>
    <div class="alert alert-warning">@lang('Please if you see any difference between price in itbazar and seller site, report the seller.')</div>
    @if ($prices['prices_online']->count())
        <h3>@lang('Internet Stores')</h3>

        @component('layouts.components.product.prices.table',
            ['prices' => $prices['prices_online'], 'type' => 'online', 'user' => $user, 'product' => $product, 'canReport' => $canReport,
            'canAdminEditPrice' => $canAdminEditPrice])
        @endcomponent
    @endif


    @if ($prices['prices_online']->count() && $prices['prices_offline']->count())
        <h3>@lang('Other Stores')</h3>
    @elseif ($prices['prices_offline']->count())
        <h3>@lang('Sellers of') {{ $product->name }}</h3>
    @endif

    @if ($prices['prices_offline']->count())
        @component('layouts.components.product.prices.table',
            ['prices' => $prices['prices_offline'], 'type' => 'offline', 'user' => $user, 'product' => $product, 'canReport' => $canReport,
            'canAdminEditPrice' => $canAdminEditPrice])
        @endcomponent
    @endif
@endif
