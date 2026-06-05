@extends('layouts.front')

@section('content')
    <a href="{{ route('seller.index') }}" class="btn btn-info float-left mr-2" title="@lang('Return to dashboard')">
        <i class="fa fa-arrow-right"></i>
    </a>

    <h1 class="user-panel-title">

        <i class="fa fa-envelope"></i> @lang('Admin Inbox')

        @php
            $num_admin_messages = $user->unreadAdminMessagesCount;
        @endphp
        @if ($num_admin_messages)
            <span class="badge badge-pill badge-danger">{{ $num_admin_messages }}</span>
        @endif
    </h1>

    <hr />

    @component('layouts.components.messages') @endcomponent

    <div class="card shadow-lg user-content messages">
        <div class="card-body">
            <seller-admin-message-list :me="{{ $user }}">
            </seller-admin-message-list>
        </div>
    </div>
@endsection
