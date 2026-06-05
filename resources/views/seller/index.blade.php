@extends('layouts.front')

@section('content')
    <div class="panel-container">
        <index></index>
    </div>
    {{--    <h2>@lang('Welcome!')</h2>--}}
    {{--    <hr />--}}

    {{--    @component('layouts.components.messages') @endcomponent--}}

    {{--    <div class="row mt-4">--}}
    {{--        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">--}}
    {{--            @foreach ($alerts as $i => $alert)--}}
    {{--                <div class="alert alert-{{ $alert['type'] }}" role="alert">--}}
    {{--                    {{ $alert['text'] }}--}}
    {{--                    @if (isset($alert['link']))--}}
    {{--                        <a href="{{ $alert['link'] }}" class="btn btn-sm btn-info">{{ $alert['link_title'] }}</a>--}}
    {{--                    @endif--}}
    {{--                </div>--}}
    {{--            @endforeach--}}
    {{--        </div>--}}


    {{--        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">--}}
    {{--            @component('layouts.components.seller.statistics', ['seller' => $seller]) @endcomponent--}}
    {{--        </div>--}}


    {{--        <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">--}}
    {{--            <div class="row no-gutters dashboard">--}}


    {{--                <a href="{{ route('seller.documents.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="it it-warranty" style="font-size: 420%;padding: 20px 10px;"></i><span>بارگذاری مدارک</span>--}}
    {{--                </a>--}}


    {{--                <a href="{{ route('seller.profile.edit') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-edit"></i><span>@lang('Edit User Info')</span>--}}
    {{--                </a>--}}



    {{--                <a href="{{ route('seller.store.edit') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-address-card"></i><span>@lang('Store Profile')</span>--}}
    {{--                </a>--}}


    {{--                <a href="{{ route('seller.my-services.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-handshake-o"></i><span>@lang('My Services')</span>--}}
    {{--                </a>--}}


    {{--                <a href="{{ route('seller.orders.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-list-alt"></i><span>@lang('Orders')</span>--}}
    {{--                </a>--}}

    {{--                <a href="{{ route('seller.banners.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-buysellads"></i><span>@lang('Banner Services')</span>--}}
    {{--                </a>--}}


    {{--                <a href="{{ route('seller.memberships.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-credit-card-alt"></i><span>@lang('Buy Membership Service')</span>--}}
    {{--                </a>--}}

    {{--                <a href="{{ route('seller.user-messages.index') }}"--}}
    {{--                   class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-envelope">--}}
    {{--                        @php--}}
    {{--                            $num_user_messages = $user->unreadUserMessagesCount;--}}
    {{--                        @endphp--}}
    {{--                        @if ($num_user_messages)--}}
    {{--                            <span class="badge badge-pill badge-danger">{{ $num_user_messages }}</span>--}}
    {{--                        @endif--}}
    {{--                    </i>--}}
    {{--                    <span>@lang('Users Inbox')</span>--}}
    {{--                </a>--}}

    {{--                <a href="{{ route('seller.admin-messages.index') }}"--}}
    {{--                   class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-envelope">--}}
    {{--                        @php--}}
    {{--                            $num_admin_messages = $user->unreadAdminMessagesCount;--}}
    {{--                        @endphp--}}
    {{--                        @if ($num_admin_messages)--}}
    {{--                            <span class="badge badge-pill badge-danger">{{ $num_admin_messages }}</span>--}}
    {{--                        @endif--}}
    {{--                    </i>--}}
    {{--                    <span>@lang('Admin Inbox')</span>--}}
    {{--                </a>--}}



    {{--                <a href="{{ route('seller.seller-products.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-list"></i><span>@lang('List of creating products')</span>--}}
    {{--                </a>--}}
    {{--                <a href="{{ route('seller.payments.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-money"></i><span>@lang('Account Charge')</span>--}}
    {{--                </a>--}}


    {{--                @if ($canViewSbProducts)--}}
    {{--                    <a href="{{ route('seller.sb-products.index') }}"--}}
    {{--                       class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                        <i class="fa fa-cubes"></i><span>کالاهای سایت شما</span>--}}
    {{--                    </a>--}}
    {{--                @endif--}}


    {{--                <a href="{{ route('seller.prices.create') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-barcode"></i><span>@lang('New Product')</span>--}}
    {{--                </a>--}}
    {{--                <a href="{{ route('seller.prices.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-list"></i><span>@lang('Prices List')</span>--}}
    {{--                </a>--}}
    {{--                <a href="{{ route('seller.bot.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-android"></i><span>@lang('Robot')</span>--}}
    {{--                </a>--}}

    {{--                <a href="{{ route('seller.violations.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-exclamation-triangle"></i><span>لیست کالاهای معلق</span>--}}
    {{--                </a>--}}

    {{--                <a href="{{ route('seller.password.edit') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-key"></i><span>@lang('Change Password')</span>--}}
    {{--                </a>--}}

    {{--                 TODO: Remove this if--}}
    {{--                @if($user->id == 2)--}}
    {{--                    <a href="{{ route('seller.transactions.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                        <i class="fa fa-money"></i>--}}
    {{--                        <span>مدیریت مالی</span>--}}
    {{--                    </a>--}}
    {{--                @endif--}}



    {{--                <a href="{{ route('seller.pay.index') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-credit-card-alt"></i><span>@lang('Pay Custom Price')</span>--}}
    {{--                </a>--}}

    {{--                <a href="{{ route('seller.logout') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">--}}
    {{--                    <i class="fa fa-power-off"></i><span>@lang('Exit')</span>--}}
    {{--                </a>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
