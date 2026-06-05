@extends('layouts.back')

@section('content')
    <h1>@lang('Add new menu')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.menus.store']) }}
        <div class="card">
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