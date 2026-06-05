@extends('layouts.front')

@section('content')

    <wallet-payment-modal :charge-prices="[30000, 50000, 100000, 500000]"
                          :charge-wallets-url="{{ json_encode(route('seller.wallets.store')) }}"></wallet-payment-modal>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12 mb-4">
                @component('layouts.components.messages') @endcomponent

                <div class="card shadow">
                    <h5 class="card-header mb-0">
                        <a href="{{ route('seller.index') }}" class="btn btn-info mr-2" title="@lang('Return to dashboard')">
                            <i class="fa fa-arrow-right"></i>
                            داشبورد
                        </a>
                    </h5>

                    <div class="card-body pt-0">
                        <h5 class="pt-4 pb-3 d-inline-block">
                            <i class="fa fa-money"></i> مدیریت مالی
                        </h5>

                        @if($productionMode)
                            <button id="wallet-charge-button"
                                    class="btn btn-primary-2 mr-2 mt-4 mb-3 float-right"
                                    data-toggle="modal"
                                    data-target="#walletPaymentModal"
                                    title="شارژ کیف پول">
                                <i class="fa fa-money"></i>
                                شارژ کیف پول
                            </button>
                            <a href="{{ route('seller.pay.index') }}"
                               style="display: none"
                               id="panel-charge-button"
                               class="btn btn-primary-2 mr-2 mt-4 mb-3 float-right"
                               title="پرداخت مبلغ دلخواه">
                                <i class="fa fa-money"></i>
                                پرداخت مبلغ دلخواه
                            </a>
                            <div class="clearfix"></div>
                        @else
                            <a href="{{ route('seller.pay.index') }}"
                               id="panel-charge-button"
                               class="btn btn-primary-2 mr-2 mt-4 mb-3 float-right"
                               title="پرداخت مبلغ دلخواه">
                                <i class="fa fa-money"></i>
                                پرداخت مبلغ دلخواه
                            </a>
                            <div class="clearfix"></div>
                        @endif

                        @component('layouts.components.tab', ['tabs' => $tabs])
                            @if($productionMode)
                                @slot('adTransactions')
                                    <div class="row">
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                            <seller-transactions-index></seller-transactions-index>
                                        </div>
                                    </div>
                                @endslot
                            @endif

                            @slot('orderTransactions')
                                <div class="row">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                        <seller-orders-index></seller-orders-index>
                                    </div>
                                </div>
                            @endslot
                        @endcomponent

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
