@extends('layouts.back')

@section('content')
    <h1>@lang('Menus')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        {{--
        @can('create', 'App\Models\Menu')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.menus.create') }}">@lang('Add new menu')</a>
            </div>
        @endcan
        --}}
        <div class="card-body">
            <admin-menu-list
                    :all-parents="{{ json_encode($allParents) }}"
                    :user="{{ $user }}">
            </admin-menu-list>
        </div>
    </div>
@endsection
