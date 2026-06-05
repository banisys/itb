@extends('layouts.front')

@section('content')

    <a href="{{ route('seller.index') }}" class="btn btn-info float-left mr-2" title="@lang('Return to dashboard')">
        <i class="fa fa-arrow-right"></i>
    </a>

    <h1 class="user-panel-title">
        <i class="fa fa-envelope"></i> @lang('Users Inbox')

        @php
            $num_user_messages = $user->unreadUserMessagesCount;
        @endphp
        @if ($num_user_messages)
            <span class="badge badge-pill badge-danger">{{ $num_user_messages }}</span>
        @endif
    </h1>

    <hr />

    @component('layouts.components.messages') @endcomponent

    <div class="card shadow-lg user-content messages">
        <div class="card-body">
            <seller-user-message-list :me="{{ $user }}">
            </seller-user-message-list>
        </div>
    </div>
@endsection
