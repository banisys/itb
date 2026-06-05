@extends('layouts.back')

@section('content')
    <h1>@lang('Memberships Prices')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Membership')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.memberships.create') }}">@lang('Add new membership')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-membership-list
                    :data="{{ json_encode($memberships) }}"
                    :user="{{ $user }}">
            </admin-membership-list>
        </div>
    </div>
@endsection
