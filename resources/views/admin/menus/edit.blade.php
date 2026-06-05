@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Menu')</h1>

    {{ Form::model($menu, ['method' => 'PATCH', 'route' => ['admin.menus.update', $menu->id]]) }}
        <div class="card">
            <h5 class="card-header">{{ $menu->name }}</h5>
            <div class="card-body">
                @include('admin.menus.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Menu'])
                    {{ route('admin.menus.index') }}
                @endcomponent
            </div>
        </div>
    {{ Form::close() }}
@endsection


