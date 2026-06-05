<div id="bottom-buttons">
    <a on="tap:toPrices.scrollTo(duration=200)">
        <i class="it it-categories"></i>
        <span>@lang('Price')</span>
        <span class="badge bg-success">{{ $pricesCount}}</span>
    </a>
    <a on="tap:toProductDescription.scrollTo(duration=200)">
        <i class="it it-review"></i>
        <span>@lang('Review')</span>
    </a>
    <a on="tap:toProductAttributes.scrollTo(duration=200)">
        <i class="it it-documents"></i>
        <span>@lang('Technical Details')</span>
    </a>

    <a on="tap:toProductComments.scrollTo(duration=200)">
        <i class="it it-comment"></i>
        <span>{{ $commentsCount > 0 ? __('Comments') : __('Send Comment') }}</span>
        @if ($commentsCount > 0)
            <span class="badge bg-success">{{ $commentsCount }}</span>
        @endif
    </a>
</div>