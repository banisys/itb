@extends('layouts.front')

@section('content')
    <h2>@lang('Welcome!')</h2>
    <hr />

    <toastr-message :message="'@lang(Session::get('success'))'"></toastr-message>

    <div class="row">

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            @foreach ($alerts as $i => $alert)
                <div class="alert alert-{{ $alert['type'] }}" role="alert">
                    {{ $alert['text'] }}
                </div>
            @endforeach
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="row no-gutters dashboard">
                <a href="{{ route('user.profile.edit') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">
                    <i class="fa fa-edit"></i><span>@lang('Edit User Info')</span>
                </a>

                <a href="{{ route('user.user-messages.index') }}"
                   class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">
                    <i class="fa fa-envelope">
                        @php
                            $num_user_messages = $user->unreadUserMessagesCount;
                        @endphp
                        @if ($num_user_messages)
                            <span class="badge badge-pill badge-danger">{{ $num_user_messages }}</span>
                        @endif
                    </i>
                    <span>@lang('Users Inbox')</span>
                </a>

                <a href="{{ route('user.admin-messages.index') }}"
                   class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">
                    <i class="fa fa-envelope">
                        @php
                            $num_admin_messages = $user->unreadAdminMessagesCount;
                        @endphp
                        @if ($num_admin_messages)
                            <span class="badge badge-pill badge-danger">{{ $num_admin_messages }}</span>
                        @endif
                    </i>
                    <span>@lang('Admin Inbox')</span>
                </a>

                <a href="{{ route('user.password.edit') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">
                    <i class="fa fa-key"></i><span>@lang('Change Password')</span>
                </a>

                <a href="{{ route('user.seller.create') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">
                    <i style="font-size: 420%;padding: 20px 10px;" class="it it-store"></i><span>
                    ثبت نام فروشگاه
                    </span>
                </a>

                <a href="{{ route('user.logout') }}" class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 bg-info text-white">
                    <i class="fa fa-power-off"></i><span>@lang('Exit')</span>
                </a>
            </div>
        </div>
    </div>
@endsection
