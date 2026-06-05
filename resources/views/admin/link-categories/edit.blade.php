@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Link Category')</h1>

    <form method="post" action="{{ route('admin.link-categories.update', $linkcategory->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">{{ $linkcategory->name }}</h5>
            <div class="card-body">
                @include('admin.link-categories.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\LinkCategory'])
                    {{ route('admin.link-categories.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection


