@extends('layouts.back')

@section('content')
    <h1>@lang('Add New Banner')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.banners.store']) }}
        <div class="card">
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