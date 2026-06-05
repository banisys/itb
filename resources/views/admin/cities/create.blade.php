@extends('layouts.back')

@section('content')
    <h1>@lang('Add New City')</h1>

    <form method="post" action="{{ route('admin.cities.store') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                @include('admin.cities.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\City'])
                    {{ route('admin.cities.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection
