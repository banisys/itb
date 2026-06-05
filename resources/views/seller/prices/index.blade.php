@extends('layouts.front')

@section('content')

    <a href="{{ route('seller.index') }}" class="btn btn-info float-left mr-2" title="@lang('Return to dashboard')">
        <i class="fa fa-arrow-right"></i>
    </a>

    <h1 class="user-panel-title">
        <i class="fa fa-list"></i> @lang('Products Prices List')
    </h1>


    <div class="alert alert-info">

        <div class="row">
            <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12">
                <ul style="margin:0;">
                    <li>@lang('Minimum period between your prices list updating is :n minutes.', ['n' => \App\Models\Setting::get('prices.period', 15)])</li>
                    <li>@lang('Unpublished or susspended prices does not updates.')</li>
                    <li>@lang('Prices less than 1000 rial does not save.')</li>
                </ul>
            </div>

            <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                <table class="table table-hover table-dark table-sm shadow mt-2">
                    <thead>
                    <tr>
                        <th class="text-center">@lang('Maximum of products count')</th>
                        <th class="text-center">@lang('Count of published products')</th>
                        <th class="text-center">@lang('Count of unpublished products')</th>
                        <th class="text-center">@lang('Count of suspended products')</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="text-center bg-light en text-dark" dir="ltr">
                            {{ number_format($prices_count) }}
                            /
                            <span class="font-weight-bold">{{ number_format($max_prices_count) }}</span>
                        </td>
                        <td class="text-center bg-success">{{ number_format($published_prices_count) }}</td>
                        <td class="text-center bg-danger">{{ number_format($unpublished_prices_count) }}</td>
                        <td class="text-center bg-warning text-dark">{{ number_format($suspended_prices_count) }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>




    @component('layouts.components.messages') @endcomponent

    <div class="card shadow-lg">

        <div class="card-body">

            @foreach ($alerts as $i => $alert)
                <div class="alert alert-{{ $alert['type'] }}" role="alert">
                    {{ $alert['text'] }}
                    @if (isset($alert['link']))
                        <a href="{{ $alert['link'] }}" class="btn btn-sm btn-info">{{ $alert['link_title'] }}</a>
                    @endif
                </div>
            @endforeach

            <seller-price-list
                    analytics="{{ $analytics }}"
                    :all-brands="{{ json_encode($allbrands) }}"
                    :all-categories="{{ json_encode($allcategories) }}"
                    :all-subcategories="{{ json_encode($allsubcategories) }}">
            </seller-price-list>

        </div>
    </div>
@endsection
