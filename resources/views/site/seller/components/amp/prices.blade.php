@foreach ($products as $product)
    <div class="row">
        <div class="col-5">
            <div style="padding-right:0.5rem;">
                <a href="{{ $product->amp_link }}"
                   class="font-weight-bold text-black">{{ $product->name }}
                </a>
                <div class="text-secondary small num-fa">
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
        <div class="col-4 text-center text-secondary small">
            @if ($product->minPriceNewOld->guaranty_id)
                @lang('Guaranty')
                <a href="{{ route('site.guaranty.amp', ['guaranty_alias' => $product->minPriceNewOld->guaranty->alias]) }}">
                    {{ $product->minPriceNewOld->guaranty->name }}
                </a>
                <span>({{ $product->minPriceNewOld->guaranty_duration . ' ' . __('Month') }})</span>
            @endif
        </div>

        @if ($loop->index < $loop->count - 1)
            <div class="col-12">
                <hr/>
            </div>
        @endif
    </div>
@endforeach
