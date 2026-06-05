@extends('layouts.back')

@section('content')
    <h1>@lang('CFields')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Models\CField')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.c-fields.create') }}">@lang('Add new cfield')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-c-field-list
                    :init-data="{{ json_encode($cfields) }}"
                    :all-units="{{ json_encode($allunits) }}"
                    :all-categories="{{ json_encode($allcategories) }}"
                    :all-subcategories="{{ json_encode($allsubcategories) }}"
                    :user="{{ $user }}">
            </admin-c-field-list>
        </div>
    </div>
@endsection
