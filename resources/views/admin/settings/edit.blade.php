@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Setting')</h1>

    {{ Form::model($setting, ['method' => 'PATCH', 'route' => ['admin.settings.update', $setting->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ $setting->label }}</h5>
        <div class="card-body">
            @include('admin.settings.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Setting'])
                {{ route('admin.settings.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection