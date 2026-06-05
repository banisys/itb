@extends('layouts.back')

@section('content')
    <h1>@lang('Add New Tag')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.tags.store']) }}
    <div class="card">
        <div class="card-body">
            @include('admin.tags.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Tag'])
                {{ route('admin.tags.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection