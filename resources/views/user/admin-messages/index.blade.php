@extends('layouts.front')

@section('content')
    <h1>
        <a href="{{ route('user.index') }}" class="btn btn-secondary float-right ml-1">
            <i class="fa fa-arrow-right"></i>
            @lang('Return to dashboard')
        </a>
        @lang('Admin Inbox')
        @php
            $num_admin_messages = $user->unreadAdminMessagesCount;
        @endphp
        @if ($num_admin_messages)
            <span class="badge badge-pill badge-danger">{{ $num_admin_messages }}</span>
        @endif

        <a class="btn btn-primary float-right"
           href="{{ route('user.admin-messages.create') }}">@lang('Send New Message')</a>
    </h1>

    <hr />

    @component('layouts.components.messages') @endcomponent

    <div class="card-1 user-content messages">
        <div class="card-header-1">

        </div>
        <div class="card-body-1">
            <user-admin-message-list :me="{{ $user }}">
            </user-admin-message-list>
        </div>
    </div>
@endsection
