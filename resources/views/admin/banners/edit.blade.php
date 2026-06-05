@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Banner')</h1>

    {{ Form::model($banner, ['method' => 'PATCH', 'route' => ['admin.banners.update', $banner->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ $banner->title }}</h5>
        <div class="card-body">
            @include('admin.banners.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Banner'])
                {{ route('admin.banners.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection


