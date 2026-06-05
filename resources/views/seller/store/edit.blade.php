@extends('layouts.front')

@section('content')
    <a href="{{ route('seller.index') }}" class="btn btn-info float-left mr-2" title="@lang('Return to dashboard')">
        <i class="fa fa-arrow-right"></i>
    </a>

    <h1 class="user-panel-title">
        <i class="fa fa-address-card"></i> @lang('Store Profile')
    </h1>


    @if ($seller->status === 'a')
        <div class="alert alert-info">
            @lang('Your Store profile has been approved.')
            <p class="text-center">
                <a class="btn btn-success btn-lg" href="{{ route('seller.store.view') }}" target="_blank"><i class="fa fa-eye"></i> @lang('View profile in site')</a>
            </p>
        </div>
    @elseif ($seller->status === 'u')
        <div class="alert alert-warning">@lang('Your store profile will be published after manager review.')</div>
    @else
        <div class="alert alert-danger">@lang('Your store profile rejected!')</div>
    @endif

    {{ Form::model($seller, ['method' => 'PATCH', 'route' => ['seller.store.update']]) }}
        <div class="card shadow-lg">
            <h5 class="card-header">
                {{ $seller->store_name }}
            </h5>
            <div class="card-body">
                @include('seller.store.form')
            </div>
            <div class="card-footer">
                <a class="btn btn-danger" href="{{ route('seller.index') }}"><i class="fa fa-close"></i> @lang('Close')</a>
            </div>
        </div>
    {{ Form::close() }}
@endsection


