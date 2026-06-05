@extends('layouts.back')

@section('content')
    <h1>
        @lang('Comments')
        @php
            $num_comments = $user->unpublishedCommentsCount;
        @endphp
        @if ($num_comments)
            <span class="badge badge-pill badge-primary">{{ $num_comments }}</span>
        @endif
    </h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        {{--@can('create', 'App\Comment')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.comments.create') }}">@lang('Add new comment')</a>
            </div>
        @endcan
        --}}
        <div class="card-body">
            <admin-comment-list
                    :all-brands="{{ $allBrands }}"
                    :all-categories="{{ $allCategories }}"
                    :all-subcategories="{{ $allSubcategories }}"
                    :user="{{ $user }}">
            </admin-comment-list>
        </div>
    </div>
@endsection
