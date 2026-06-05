@extends('layouts.back')

@section('content')
    <h1>
        @lang('Edit banner service')
        -
        {{ $store->seller->store_name }}
    </h1>

    <form method="post" action="{{ route('admin.banner-services.update', $bannerservice->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <div class="card-body">
                @include('admin.banner-services.form')
            </div>
            <div class="card-footer">
                @include('admin.banner-services.buttons')
            </div>
        </div>
    </form>
@endsection


