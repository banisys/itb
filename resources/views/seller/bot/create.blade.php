@extends('layouts.front')

@section('content')
    <h1>@lang('Price Reader Robot Using Request')</h1>

    <div class="alert alert-info">@lang('Price Reader Robot Using Request Info')</div>

    @if ($user->can('create', 'App\Price'))
        {{ Form::open(['method' => 'POST', 'route' => 'seller.bot.store']) }}
        <div class="card">
            <div class="card-body">

                @include('seller.bot.form')

            </div>
            <div class="card-footer">
                <div class="row no-gutters form-buttons">
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <button class="btn btn-primary" type="submit" name="save" value="apply">
                            <i class="fa fa-save"></i> @lang('Submit')</button>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <a class="btn btn-danger" href="{{ route('seller.index') }}"><i class="fa fa-close"></i> @lang('Cancel')</a>
                    </div>
                </div>
            </div>
        </div>
        {{ Form::close() }}
    @else
        @foreach ($alerts as $i => $alert)
            <div class="alert alert-{{ $alert['type'] }}" role="alert">
                {{ $alert['text'] }}
                @if (isset($alert['link']))
                    <a href="{{ $alert['link'] }}" class="btn btn-sm btn-info">{{ $alert['link_title'] }}</a>
                @endif
            </div>
        @endforeach
    @endif
@endsection


