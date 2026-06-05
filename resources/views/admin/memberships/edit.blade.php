@extends('layouts.back')

@section('content')
    <h1>@lang('Edit membership')</h1>

    {{ Form::model($membership, ['method' => 'PATCH', 'route' => ['admin.memberships.update', $membership->id]]) }}
        <div class="card">
            <h5 class="card-header">{{ $membership->title }}</h5>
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


