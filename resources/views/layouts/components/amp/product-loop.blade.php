<div class="box products-list-item col">
    <a href="{{ $product->amp_link }}">
        @if($product->image)
            <amp-img src="{{ $product->image->url['small'] }}"
                     width="164"
                     height="150"
                     title="{{ $product->image->title }}"
                     alt="{{ $product->image->alt }}">
            </amp-img>
        @endif
        <div class="product-name">{{ $product->name }}</div>
        <div class="prices">
            @if ($product->amount)
                <div class="mt-2 mb-2">
                    <span class="text-green num-fa text-lg font-weight-bold ml-1 mr-1">
                        {{ number_format($product->minPrice->amount) }}
                    </span>
                    <span class="text-secondary">@lang('Tooman')</span>
                </div>
            @else
                <span class="text-sm text-secondary ml-1">ناموجود</span>
            @endif
            <div class="product-stores-count num-fa text-secondary">
                @if ($product->sellers_count)
                    <i class="it it-store mr-1"></i>
                    {{ number_format($product->sellers_count) }} فروشگاه
                @endif
            </div>
        </div>
    </a>
</div>
