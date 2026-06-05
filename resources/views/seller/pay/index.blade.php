@extends('layouts.front')

@section('content')
    <a href="{{ route('seller.index') }}" class="btn btn-info float-left mr-2" title="@lang('Return to dashboard')">
        <i class="fa fa-arrow-right"></i>
    </a>

    <h1 class="user-panel-title">
        <i class="fa fa-credit-card-alt"></i> @lang('Pay Custom Price')
    </h1>

    @component('layouts.components.messages') @endcomponent

    <hr />

    <div class="container">
        <form method="post" action="{{ route('seller.orders.store') }}">
            @csrf

            <div class="card bg-dark text-white" style="max-width: 800px;margin: auto">
                <div class="card-body">
                    <div class="form-row">
                        {{-- amount --}}
                        <div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <label for="amount"><strong>@lang('Amount (Rial)') <span
                                        class="text-danger">*</span></strong></label>
                            <my-money-input id="amount" name="amount" class="form-control"></my-money-input>
                            @if ($errors->has('amount'))
                                <span class="text-danger">@lang($errors->first('amount'))</span>
                            @endif
                        </div>

                        {{-- description --}}
                        <div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <label for="description"><strong>@lang('Description')</strong></label>
                            <textarea id="description" name="description" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-warning btn-lg" type="submit" name="save" value="apply">
                        <i class="fa fa-credit-card-alt"></i> @lang('Online Pay')</button>
                </div>
            </div>
        </form>
    </div>
@endsection
