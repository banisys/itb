@extends('layouts.front')

@section('content')
    <h1>@lang('Inbox')</h1>

    <form method="post" action="{{ route('user.messages.update', $message->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">{{ $message->subject }}</h5>
            <div class="card-body">
                <input type="hidden" name="subject" value="{{ $message->subject ? $message->subject : __('No Subject') }}" />
                @include('user.messages.form')
            </div>
            <div class="card-footer">
                <div class="row no-gutters form-buttons">
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <button class="btn btn-primary" type="submit" name="save" value="apply">
                            <i class="fa fa-rocket"></i> @lang('Send reply')</button>
                    </div>

                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <a class="btn btn-danger" href="{{ route('user.messages.index') }}"><i class="fa fa-close"></i> @lang('Cancel')</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection


