@extends('layouts.front')

@section('content')
    <h1>
        <a href="{{ route('user.admin-messages.index') }}" class="btn btn-secondary float-right">
            <i class="fa fa-arrow-right"></i>
            @lang('Return to admin inbox list')
        </a>
        {{ $message->subject }}
    </h1>

    <hr/>

    <form method="post" action="{{ route('user.admin-messages.update', $message->id) }}">
        @csrf
        @method('PATCH')

        <div class="card-1 messages">
            <h5 class="card-header-1"></h5>
            <div class="card-body-1">
                <input type="hidden" name="subject" value="{{ $message->subject ? $message->subject : __('No Subject') }}"/>
                @include('user.admin-messages.form')
            </div>


            <div class="card-footer-1">
                <hr/>
                <div class="form-buttons">
                    @if ($message->sender && $message->can_reply)
                        <button class="btn btn-primary" type="submit" name="save" value="apply">
                            <i class="fa fa-paper-plane"></i> @lang('Send reply')</button>
                    @endif

                    <button class="btn btn-danger ml-1" type="submit" name="save" value="unread">
                        <i class="fa fa-times-circle"></i> @lang('Mark as unread')</button>

                    <a class="btn btn-secondary ml-1" href="{{ route('user.admin-messages.index') }}">
                        @lang('Close')
                    </a>
                </div>
            </div>

        </div>
    </form>
@endsection



