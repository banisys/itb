@extends('layouts.front')

@section('content')
    <a href="{{ route('seller.index') }}" class="btn btn-info float-left mr-2" title="@lang('Return to dashboard')">
        <i class="fa fa-arrow-right"></i>
    </a>

    <h1 class="user-panel-title">
        <i class="fa fa-credit-card-alt"></i> @lang('Buy Membership Service')
    </h1>

    @component('layouts.components.messages') @endcomponent

    <hr />

    <div class="row">
        @foreach ($memberships as $membership)
            <div class="col-xl-3 clo-lg-3 col-md-4 col-sm-6 col-6 mb-3">
                <div class="bg-dark card text-white">

                    <h5 class="card-header">
                        {{ $membership->title }}
                    </h5>

                    <div class="card-body row">
                        <div class="col-xl-6 clo-lg-6 col-md-6 col-sm-12 col-12 mb-12">
                            @lang('Duration'):
                        </div>
                        <div class="col-xl-6 clo-lg-6 col-md-6 col-sm-12 col-12 mb-12">
                            {{ number_format($membership->days_count) }} @lang('Day')
                        </div>
                        <div class="col-xl-6 clo-lg-6 col-md-6 col-sm-12 col-12 mb-12">
                            @lang('Products Count'):
                        </div>
                        <div class="col-xl-6 clo-lg-6 col-md-6 col-sm-12 col-12 mb-12">
                            {{ number_format($membership->prices_count) }}
                        </div>
                        <div class="col-xl-6 clo-lg-6 col-md-6 col-sm-12 col-12 mb-12">
                            @lang('Price'):
                        </div>
                        <div class="col-xl-6 clo-lg-6 col-md-6 col-sm-12 col-12 mb-12">
                            {{ number_format($membership->price) }} تومان
                        </div>

                    </div>
                    <div class="card-footer">
                        <form method="post" action="{{ route('seller.orders.store') }}">
                            @csrf
                            <input type="hidden" name="product_orderable_id" value="{{ $membership->id }}" />
                            <input type="hidden" name="product_orderable_type" value="membership" />
                            <div>
                                <button class="btn btn-primary float-right" type="submit" name="save" value="apply">
                                    <i class="fa fa-shopping-cart"></i> @lang('Online Buy')</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    {{--
    <hr/>
    <div class="alert alert-info">
        <p>@lang('Account numbers for payment')</p>
        <ul>
            @foreach ($banks as $bank)
                <li>{{ $bank->owner }} -
                    @lang('Card Number'): <span dir="ltr" class="en">{{ $bank->card_no }}</span> -
                    @lang('Account Number'): <span dir="ltr" class="en">{{ $bank->account_no }}</span> -
                    @lang('Bank branch'): {{ $bank->name }}
                </li>
            @endforeach
        </ul>
    </div>
    --}}
@endsection
