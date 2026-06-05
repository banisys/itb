@extends('layouts.back')

@section('content')
    <h1>
        @lang('Reported Violations')
        @php
            $num_reports = $user->unreadUserReportsCount;
        @endphp
        @if ($num_reports)
            <span class="badge badge-pill badge-primary">{{ $num_reports }}</span>
        @endif
    </h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-user-report-list
                    :user="{{ $user }}">
            </admin-user-report-list>
        </div>
    </div>
@endsection
