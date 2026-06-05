@extends('layouts.back')


@section('content')
    <h1>@lang('Messages')</h1>

    <form method="post" action="{{ route('admin.messages.update', $message->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">{{ $message->subject }}</h5>
            <div class="card-body">
                <input type="hidden" name="subject" value="{{ $message->subject ? $message->subject : __('No Subject') }}" />
                @include('admin.messages.form')
            </div>
            <div class="card-footer">
                <div class="row no-gutters form-buttons">
                    @can('create', $message)
                        @if ($message->sender)
                            <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                                <button class="btn btn-primary" type="submit" name="save" value="apply">
                                    <i class="fa fa-paper-plane"></i> @lang('Send reply')</button>
                            </div>
                        @endif
                    @endcan

                    @if (!$message->userReport)
                        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                            <button class="btn btn-danger" type="submit" name="save" value="unread">
                                <i class="fa fa-times-circle"></i> @lang('Mark as unread')</button>
                        </div>
                    @endif

                    @php
                        $listRoute = $message->userReport ? 'admin.user-reports.index' : 'admin.messages.index';
                    @endphp

                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        @if ($user->can('_list', 'App\Message') || $user->can('_list', 'App\UserReport'))
                            <a class="btn btn-secondary" href="{{ route($listRoute) }}"><i class="fa fa-close"></i> @lang('Cancel')</a>
                        @else
                            <a class="btn btn-secondary" href="{{ route('admin.index') }}"><i class="fa fa-close"></i> @lang('Cancel')</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection


