
<div id="user-stats-right-side" class="card bg-dark text-white">
    <div class="card-header">
        @lang('Account statistics')
    </div>
    <div class="card-body">
        <table class="table table-hover table-dark table-sm">
            <tr>
                <td>@lang('Number of Store Profile View')</td>
                <td class="num-fa">{{ number_format($seller->clicks) }}</td>
            </tr>
            <tr>
                <td>@lang('Number of prices views')</td>
                <td class="num-fa">{{ number_format($seller->user->prices()->sum('clicks')) }}</td>
            </tr>
            <tr title="@lang('From 14 mehr 98')">
                <td>@lang('Number of updates')</td>
                <td class="num-fa">{{ number_format($seller->clicks_update) }}</td>
            </tr>
            <tr>
                <td>@lang('Maximum of products count')</td>
                <td class="num-fa">
                    {{ $seller->user->activeMembershipService ? number_format($seller->user->activeMembershipService->prices_count) : 0 }}
                </td>
            </tr>
            <tr>
                <td>@lang('Number of Pricing products')</td>
                <td class="num-fa">{{ number_format($seller->user->prices()->count()) }}</td>
            </tr>
            <tr>
                <td>@lang('Number of pricing violations')</td>
                <td class="num-fa">{{ number_format($seller->user->violations()->count()) }}</td>
            </tr>
            <tr>
                <td>@lang('Current Panel expire time')</td>
                <td dir="ltr" class="num-fa">
                    {{ $seller->user->activeMembershipService ? $seller->user->activeMembershipService->end_at : '' }}
                </td>
            </tr>

            {{-- TODO: Remove this if
            @if($seller->user->id == 2)
                <tr>
                    <td>تعداد آگهی ها</td>
                    <td class="num-fa">
                        {{ $seller->user->ads->count() }}
                    </td>
                </tr>
                <tr>
                    <td>کیف پول</td>
                    <td class="num-fa">
                        {{ number_format($seller->user->wallet_credit).' تومان' }}
                    </td>
                </tr>
                <tr>
                    <td>اعتبار هدیه</td>
                    <td class="num-fa">
                        {{ number_format($seller->user->wallet_gift_credit).' تومان' }}
                    </td>
                </tr>
            @endif
            --}}
        </table>
    </div>
</div>
