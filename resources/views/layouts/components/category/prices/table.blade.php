<table class="table table-bordered table-sm text-center table-responsive-sm table-prices">
    <thead>
    <tr>
        <th>@lang('Product Name')</th>
        <th>@lang('Min Price (Rial)')</th>
        <th>@lang('Updated At')</th>
    </tr>
    </thead>
    <tbody>
    @foreach($products as $product)
        <tr>
            <td class="text-left">
                <a href="{{ $product->link }}" target="_blank"
                   rel="{{ $product->robots === 'noindex, follow' ? 'nofollow' : '' }}">
                    {{ $product->name }}
                </a>
            </td>
            <td>{{ number_format($product->minPrice->amount) }}</td>
            <td>
                @php
                    $d = explode(' ', $product->last_price_updated_at ? \App\Helpers\Helper::formatLastUpdate($product->last_price_updated_at) : $product->minPrice->last_update);
                @endphp
                {{ $d[0] }} @lang('DATE-' . $d[1])
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
