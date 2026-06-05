@extends('layouts.front')

@section('content')
    <h1>@lang('Edit pricing product')</h1>

    @if ($user->can('update', 'App\Price'))
        {{ Form::model($price, ['method' => 'PATCH', 'route' => ['seller.prices.update', $price->id]]) }}
        <div class="card">
            <h5 class="card-header">
                {{ $price->product->name }}
                <a href="{{ route('seller.prices.index') }}" class="btn btn-primary btn-back"><i class="fa fa-arrow-left"></i></a>
            </h5>
            <div class="card-body">
                @include('seller.prices.form')
            </div>
            <div class="card-footer">
                <div class="row no-gutters form-buttons">

                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <button class="btn btn-primary" type="submit" name="save" value="apply">
                            <i class="fa fa-save"></i> @lang('Save')</button>
                    </div>

                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <button class="btn btn-info" type="submit" name="save" value="save-close">
                            @lang('Save & Close')</button>
                    </div>

                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <button class="btn btn-secondary" type="submit" name="save" value="save-new">
                            @lang('Save & New')</button>
                    </div>

                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <a class="btn btn-danger" href="{{ route('seller.prices.index') }}"><i class="fa fa-close"></i> @lang('Cancel')</a>
                    </div>
                </div>
            </div>
        </div>
        {{ Form::close() }}

    @else
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            @foreach ($alerts as $i => $alert)
                <div class="alert alert-{{ $alert['type'] }}" role="alert">
                    {{ $alert['text'] }}
                    @if (isset($alert['link']))
                        <a href="{{ $alert['link'] }}" class="btn btn-sm btn-info">{{ $alert['link_title'] }}</a>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

@endsection


