@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Bot')</h1>

    {{ Form::model($bot, ['method' => 'PATCH', 'route' => ['admin.bots.update', $bot->id]]) }}
        <div class="card">
            <h5 class="card-header">{{ $bot->user->seller->store_name }}</h5>
            <div class="card-body">
                @include('admin.bots.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Bot'])
                    {{ route('admin.bots.index') }}
                @endcomponent
            </div>
        </div>
    {{ Form::close() }}
@endsection


