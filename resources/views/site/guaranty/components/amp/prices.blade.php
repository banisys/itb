@foreach ($products as $product)
    <div class="row">
        <div class="col-5">
            <div style="padding-right:0.5rem;">
                <a href="{{ $product->amp_link }}"
                   class="font-weight-bold text-black">{{ $product->name }}
                </a>
                <div class="text-secondary small num-fa">
                    {{ $product->minPriceNewOld->user->seller->store_name }} ({{ $product->minPriceNewOld->user->city->name }}) -
                    @php
                        $d = explode(' ', $product->minPriceNewOld->last_update);
                    @endphp
                    {{ $d[0] }} @lang('DATE-' . $d[1])
                </div>
            </div>
        </div>
        <div class="col-3 price text-center">
            <div class="text-green ml-1 num-fa">{{  number_format($product->minPriceNewOld->amount) }}</div>
            <div class="text-secondary small">@lang('Tooman')</div>
        </div>
        <div class="col-4 text-left">
            @if ($product->minPriceNewOld->type === 'online')
                @if ($product->minPriceNewOld->url)
                    <a
{{--                            href="{{ route('site.redirect.buy', ['id' => $product->minPriceNewOld->id]) }}"--}}
                            href="{{$product->minPriceNewOld->bot_url}}"
                            class="btn btn-sm btn-success mt-1"
                       title="@lang('Internet buying from') {{ $product->minPriceNewOld->user->seller->store_name }}"
                       rel="nofollow noopener" data-toggle="tooltip" target="_blank">
                        <i class="it it-buy"></i>
                    </a>
                @endif
            @endif
            <a class="btn btn-sm btn-orange mr-1 mt-1" href="tel:{{ $product->minPriceNewOld->user->seller->tel }}"
               title="{{ __('Contact with') . ' ' . $product->minPriceNewOld->user->seller->store_name }}">
                <i class="it it-call"></i>
            </a>
        </div>

        @if ($loop->index < $loop->count - 1)
            <div class="col-12">
                <hr/>
            </div>
        @endif
    </div>
@endforeach
