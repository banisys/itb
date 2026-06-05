@extends('layouts.front')

@section('content')
    <h1>
        <a href="{{ route('seller.admin-messages.index') }}" class="btn btn-secondary float-right">
            <i class="fa fa-arrow-right"></i>
            @lang('Return to admin inbox list')
        </a>
        @lang('Send New Message to admin')
    </h1>

    <form method="post" action="{{ route('seller.admin-messages.store') }}">
        @csrf

        <div class="card-1 messages">
            <div class="card-body-1">
                @include('seller.admin-messages.form')
            </div>
            <div class="card-footer-1">
                <hr/>
                <div class="form-buttons">
                    <button class="btn btn-primary" type="submit" name="save" value="apply">
                        <i class="fa fa-paper-plane"></i> @lang('Submit')</button>

                    <a class="btn btn-secondary ml-1" href="{{ route('seller.admin-messages.index') }}">
                        @lang('Cancel')
                    </a>
                </div>
            </div>
        </div>
    </form>

@endsection


