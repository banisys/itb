@extends('layouts.back')

@section('content')
  <h1>دسته های {{ $bot->seller->store_name }}</h1>

  @component('layouts.components.messages')
  @endcomponent

  <div class="card">
    <div class="card-body">
      <crawler-category-list :user="{{ $user }}" :bot="{{$bot}}" :bot_id="{{ $bot->id }}">
      </crawler-category-list>
    </div>
  </div>
@endsection
