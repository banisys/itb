@extends('layouts.back')

@section('content')
    <h1>@lang('Edit City')</h1>

    <form method="post" action="{{ route('admin.cities.update', $city->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">{{ $city->name }}</h5>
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