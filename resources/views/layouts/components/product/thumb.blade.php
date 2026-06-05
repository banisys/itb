<div class="col product-thumb {{ !$product->amount ? 'not-exists' : ''}}">
    <a href="{{ $product->link }}">
        @if ($product->image)
            <picture>
                <source srcset="{{ $product->image->url['small_webp'] }}, {{ $product->image->url['small_webp_1_5x'] }} 1.5x, {{ $product->image->url['small_webp_2x'] }} 2x" type="image/webp">
                <source srcset="{{ $product->image->url['small'] }}, {{ $product->image->url['small_1_5x'] }} 1.5x, {{ $product->image->url['small_2x'] }} 2x" type="image/jpg">

                <img src="{{ $product->image->url['small_webp'] }}" title="{{ $product->name }}"
                     alt="{{ $product->name }}" loading="lazy"
                     width="164" height="150"
                     class="product-image" />
            </picture>
        @else
            <img src="{{ asset('images/no-image-s.jpg') }}" title="{{ $product->name }}"
                 alt="{{ $product->name }}"
                 width="164" height="150"
                 class="product-image" />
        @endif
    </a>
    <div class="product-name">
        <a href="{{ $product->link }}">
            {{ $product->name }}
        </a>
    </div>
    <div class="product-price num-fa text-custom-green text-center nowrap text-lg">
        @if ($product->amount)
            {{--<i class="it it-down"></i>--}}
            <span class="font-weight-bold">{{ number_format($product->amount) }}</span>
            <span class="text-sm text-secondary ml-1">تومان</span>
        @else
            <span class="text-sm text-secondary ml-1">ناموجود</span>
        @endif
    </div>
    <div class="product-stores-count num-fa text-secondary">
        @if ($product->sellers_count)
            <i class="it it-store mr-1"></i>
             {{ number_format($product->sellers_count) }} فروشگاه
        @endif
    </div>
</div>