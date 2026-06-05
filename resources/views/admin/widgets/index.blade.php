@extends('layouts.back')

@section('content')
    <h1>@lang('Widgets')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Widget')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.widgets.create') }}">@lang('Add new widget')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-widget-list
                    :init-data="{{ json_encode($widgets) }}"
                    :allmodulepositions="{{ json_encode($allmodulepositions) }}"
                    :allwidgettypes="{{ json_encode($allwidgettypes) }}"
                    :allroles="{{ json_encode($allroles) }}"
                    :user="{{ $user }}">
            </admin-widget-list>
        </div>
    </div>
@endsection
