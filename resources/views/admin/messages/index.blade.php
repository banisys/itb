@extends('layouts.back')

@section('content')
    <h1>
        @lang('Messages')
        @php
            $num_messages = $user->unreadMessagesCount;
        @endphp
        @if ($num_messages)
            <span class="badge badge-pill badge-primary">{{ $num_messages }}</span>
        @endif
    </h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card messages">
        @can('create', 'App\Message')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.messages.create') }}">@lang('Send New Message')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-message-list
                    :all-roles="{{ $allRoles }}"
                    :all-states="{{ $allStates }}"
                    :all-cities="{{ $allCities }}"
                    :me="{{ $user }}"
                    :user="{{ $user }}">
            </admin-message-list>
        </div>
    </div>
@endsection
