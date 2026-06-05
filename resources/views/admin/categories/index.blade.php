@extends('layouts.back')

@section('content')
    <h1>@lang('Categories')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Models\Category')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.categories.create') }}">@lang('Add new category')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-category-list
                    :user="{{ $user }}"
                    :allparents="{{ $allparents }}"
            >
            </admin-category-list>
        </div>
    </div>
@endsection




