@extends('layouts.back')

@section('content')
    <h1>
        @if (isset($parent))
            @lang('Reply to comment')
        @else
            @lang('Add new comment')
        @endif
    </h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.comments.store']) }}
    <div class="card">
        <div class="card-body">
            @include('admin.comments.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Comment'])
                {{ route('admin.comments.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection
