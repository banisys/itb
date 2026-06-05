@extends('layouts.back')

@section('content')
    <h1>واحد ها</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Unit')@endcan
{{--            :init-data="{{ json_encode($cfields) }}"--}}
{{--            :all-units="{{ json_encode($allunits) }}"--}}
{{--            :all-categories="{{ json_encode($allcategories) }}"--}}
{{--            :all-subcategories="{{ json_encode($allsubcategories) }}"--}}
            <units-management
                    :user="{{ json_encode($user) }}"
            ></units-management>

{{--            <div class="card-header">--}}
{{--                <a class="btn btn-primary float-left"--}}
{{--                   href="{{ route('admin.c-fields.create') }}">ایجاد گروه جدید</a>--}}
{{--            </div>--}}



{{--        <div class="card-body">--}}
{{--            <admin-c-field-list--}}
{{--                    :init-data="{{ json_encode($cfields) }}"--}}
{{--                    :all-units="{{ json_encode($allunits) }}"--}}
{{--                    :all-categories="{{ json_encode($allcategories) }}"--}}
{{--                    :all-subcategories="{{ json_encode($allsubcategories) }}"--}}
{{--                    :user="{{ $user }}">--}}
{{--            </admin-c-field-list>--}}
{{--        </div>--}}

    </div>
@endsection
