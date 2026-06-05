@extends('layouts.back')

@section('content')
    <h1>@lang('Add new membership')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.memberships.store']) }}
        <div class="card">
            <div class="card-body">
                @include('admin.memberships.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Membership'])
                    {{ route('admin.memberships.index') }}
                @endcomponent
            </div>
        </div>
    {{ Form::close() }}
@endsection