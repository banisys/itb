@extends('layouts.back')

@section('content')
    <h1>@lang('Banks')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Models\Bank')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.banks.create') }}">@lang('Add new bank')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-bank-list
                    :init-data="{{ json_encode($banks) }}"
                    :user="{{ $user }}">
            </admin-bank-list>
        </div>
    </div>
@endsection
