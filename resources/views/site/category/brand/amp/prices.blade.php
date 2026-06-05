@foreach($products as $product)
    <div class="row">
        <div class="col-5">
            <div style="padding-right:0.5rem;">
                <a href="{{ $product->amp_link }}"
                   class="font-weight-bold text-black">{{ $product->name  }}
                </a>
                @if ($product->minPrice)
                    <div class="text-secondary small num-fa">
                        {{ $product->minPrice->user->city->name }}
                        @php
                            $d = explode(' ', $product->minPrice->last_update);
                        @endphp
                        {{ $d[0] }} @lang('DATE-' . $d[1])
                    </div>
                @endif
            </div>
        </div>
        <div class="col-3 price text-center">
            <div class="text-green ml-1 num-fa">{{ number_format($product->minPrice->amount) }}</div>
            <div class="text-secondary small">@lang('Tooman')</div>
        </div>
        <div class="col-4 text-left">
            <a class="btn btn-sm" href="tel:{{ $product->minPrice->user->seller->tel }}" title="{{ __('Contact with') . ' ' . $product->minPrice->user->seller->store_name }}">
                <i class="it it-call"></i>
            </a>
            @if ($product->minPrice->type === 'online')
                @if ($product->minPrice->url)
                    <a
{{--                            href="{{ route('site.redirect.buy', ['id' => $product->minPrice->id]) }}" --}}
                        href="{{$product->minPrice->bot_url}}"
                            class="btn btn-sm btn-orange mr-1 "
                       title="@lang('Internet buying from') {{ $product->minPrice->user->seller->store_name }}"
                       rel="nofollow noopener" data-toggle="tooltip" target="_blank">
                        <i class="it it-buy"></i>
                    </a>
                @endif
            @else
                @if ($product->minPrice->url)
                    <a
{{--                            href="{{ route('site.redirect.buy', ['id' => $product->minPrice->id]) }}" --}}
                        href="{{$product->minPrice->bot_url}}"
                        class="btn btn-sm btn-orange mr-1"
                       title="{{ $product->minPrice->user->seller->store_name }}"
                       rel="nofollow noopener" data-toggle="tooltip" target="_blank">
                        <i class="it it-globe"></i>
                    </a>
                @endif
            @endif
        </div>

        @if ($loop->index < $loop->count - 1)
            <div class="col-12">
                <hr/>
            </div>
        @endif
    </div>
@endforeach
