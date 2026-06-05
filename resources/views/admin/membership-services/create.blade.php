@extends('layouts.back')

@section('content')
    <h1>@lang('Add new membership service')</h1>


    {{ Form::open(['method' => 'POST', 'route' => 'admin.membership-services.store']) }}
    <div class="card">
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
