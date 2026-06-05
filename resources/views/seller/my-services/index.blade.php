@extends('layouts.front')

@section('content')

    <a href="{{ route('seller.index') }}" class="btn btn-info float-left mr-2" title="@lang('Return to dashboard')">
        <i class="fa fa-arrow-right"></i>
    </a>

    <h1 class="user-panel-title">
        <i class="fa fa-handshake-o"></i> @lang('My Services')
    </h1>

    <hr/>

    <div class="card shadow-lg">
        <div class="card-body">
            <div class="row">
                <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-3">
                            <div class="box mb-4 p-4">
                                <h2 class="mb-3">
                                    @lang('Panels Contracts')
                                </h2>

                                <seller-membership-service-list class="container"></seller-membership-service-list>
                            </div>
                        </div>

                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-3">
                            <div class="box mb-4 p-4">
                                <h2 class="mb-3">
                                    @lang('Banners Contracts')
                                </h2>

                                <seller-banner-service-list class="container"></seller-banner-service-list>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                    @component('layouts.components.seller.statistics', ['seller' => $seller]) @endcomponent
                </div>

            </div>
        </div>
    </div>
@endsection
