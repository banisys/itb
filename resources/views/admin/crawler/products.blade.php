@extends('layouts.back')

@section('content')
  <h1>محصولات {{ $bot->seller->store_name }}</h1>

  @component('layouts.components.messages')
  @endcomponent

  <div class="card">
    <div class="card-body">
      <crawler-product-list :user="{{ $user }}" :bot_id="{{ $bot->id }}" :creators="{{ $creators }}">
      </crawler-product-list>
    </div>
  </div>
@endsection
