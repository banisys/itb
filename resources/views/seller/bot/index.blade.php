@extends('layouts.front')

@section('content')

    <a href="{{ route('seller.index') }}" class="btn btn-info float-left mr-2" title="@lang('Return to dashboard')">
        <i class="fa fa-arrow-right"></i>
    </a>

    <h1 class="user-panel-title">
        <i class="fa fa-android"></i> @lang('Price Reader Robot')
    </h1>

    @component('layouts.components.messages') @endcomponent

    <hr />

    @if ($user->can('create', 'App\Price'))
        <div class="card-1">
            <h5 class="card-header-1">

            </h5>
            <div class="card-body-1">
                @if ($bot->status === 'p')
                    <div class="alert alert-info">@lang('Your request for using robot submited, please wait for response. If your request has take long time, contact site admin.')</div>
                @elseif ($bot->status === 'r')
                    <div class="alert alert-danger">
                        @lang('Your request for using robot rejected, if you think an error occured, please contact site admin.')
                        <ul>
                            <li>{{ $bot->comment }}</li>
                        </ul>
                    </div>
                @else
                    <div class="alert alert-info">@lang('Your robot is active and every :period minutes reads your prices from :website. IF not, ask your server admin to add ip address :ip in the firewall white list.', ['period' => $bot->period, 'website' => $bot->user->seller->website, 'ip' => isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1' ])</div>

                    <a class="btn btn-primary" href="{{ route('seller.bot.edit') }}"><i
                                class="fa fa-pencil"></i> @lang('Edit Robot Setting')
                    </a>
                @endif
            </div>
        </div>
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


