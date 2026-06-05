@extends('layouts.back')

@section('content')
    <h1>ویرایش و پاسخ به دیدگاه</h1>

    <div class="card">
        <div class="card-body">
            <admin-comment-edit
                    comment-id="{{ $comment_id }}"
                    :user="{{ $user }}">
            </admin-comment-edit>
        </div>
    </div>
@endsection

{{--
@section('content')
    <h1>@lang('Edit comment')</h1>

    {{ Form::model($comment, ['method' => 'PATCH', 'route' => ['admin.comments.update', $comment->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ $comment->commentable->name }}</h5>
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
--}}