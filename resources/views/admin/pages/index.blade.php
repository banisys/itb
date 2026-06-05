@extends('layouts.back')

@section('content')
    <h1>@lang('Pages')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Models\Page')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.pages.create') }}">@lang('Add new page')</a>
            </div>
        @endcan

        <div class="card-body">
            <admin-page-list
                    :user="{{ $user }}">
            </admin-page-list>
        </div>
    </div>
@endsection
