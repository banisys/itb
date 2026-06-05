@extends('layouts.back')

@section('content')
  <h1>@lang('Robots')</h1>

  @component('layouts.components.messages')
  @endcomponent

  <div class="card">
    <div class="card-body">
      <crawler-bot-list :user="{{ $user }}">
      </crawler-bot-list>
    </div>
  </div>
@endsection
