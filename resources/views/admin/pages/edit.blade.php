@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Page')</h1>

    {{ Form::model($page, ['method' => 'PATCH', 'route' => ['admin.pages.update', $page->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ $page->name }}</h5>
        <div class="card-body">
            @include('admin.pages.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Page'])
                {{ route('admin.pages.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection