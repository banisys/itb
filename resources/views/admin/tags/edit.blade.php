@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Tag')</h1>

    {{ Form::model($tag, ['method' => 'PATCH', 'route' => ['admin.tags.update', $tag->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ $tag->text }}</h5>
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


