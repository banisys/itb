@extends('layouts.back')

@section('content')
    <h1>@lang('Guaranties')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Guaranty')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.guaranties.create') }}">@lang('Add new guaranty')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-guaranty-list
                    :data="{{ json_encode($guaranties) }}"
                    :user="{{ $user }}">
            </admin-guaranty-list>
        </div>
    </div>
@endsection
