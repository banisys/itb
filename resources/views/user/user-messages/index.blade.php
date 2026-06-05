@extends('layouts.front')

@section('content')
    <h1>
        <a href="{{ route('user.index') }}" class="btn btn-secondary float-right ml-1">
            <i class="fa fa-arrow-right"></i>
            @lang('Return to dashboard')
        </a>
        @lang('Users Inbox')
        @php
            $num_user_messages = $user->unreadUserMessagesCount;
        @endphp
        @if ($num_user_messages)
            <span class="badge badge-pill badge-danger">{{ $num_user_messages }}</span>
        @endif
    </h1>

    <hr />

    @component('layouts.components.messages') @endcomponent

    <div class="card-1 user-content messages">
        <div class="card-header-1">

        </div>
        <div class="card-body-1">
            <user-user-message-list :me="{{ $user }}">
            </user-user-message-list>
        </div>
    </div>
@endsection
