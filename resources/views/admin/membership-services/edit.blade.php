@extends('layouts.back')

@section('content')
    <h1>@lang('Edit membership service')</h1>



    {{ Form::model($membershipservice, ['method' => 'PATCH', 'route' => ['admin.membership-services.update', $membershipservice->id]]) }}
        <div class="card">
            <h5 class="card-header">
                {{ $membershipservice->user->seller->store_name }}
            </h5>
            <div class="card-body">
                @include('admin.membership-services.form')
            </div>
            <div class="card-footer">
                {{--
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\MembershipService'])
                    {{ route('admin.membership-services.index') }}
                @endcomponent
                --}}
            </div>
        </div>
    {{ Form::close() }}

@endsection


