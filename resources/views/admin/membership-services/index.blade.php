@extends('layouts.back')

@section('content')
    <h1>@lang('Membership Services')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        {{--
        @can('create', 'App\MembershipService')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.membership-services.create') }}">@lang('Add new membership service')</a>
            </div>
        @endcan
        --}}
        <div class="card-body">
            <admin-membership-service-list
                    :init-data="{{ json_encode($membershipservices) }}"
                    :user="{{ $user }}">
            </admin-membership-service-list>
        </div>
    </div>
@endsection
