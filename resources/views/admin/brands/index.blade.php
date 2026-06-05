@extends('layouts.back')

@section('content')
    <h1>@lang('Brands')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Models\Brand')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.brands.create') }}">@lang('Add new brand')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-brand-list
                    :user="{{ $user }}"
                    :allcategories="{{ $allcategories }}"
                    :allsubcategories="{{ $allsubcategories }}"
            >
            </admin-brand-list>
        </div>
    </div>
@endsection

