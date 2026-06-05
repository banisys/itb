@extends('layouts.back')

@section('content')
  <h1>لاگ پیامک ها</h1>

  <div class="card">
    <div class="card-body">
      <admin-sms-log-list :user="{{ $user }}" :templates="{{ $templates }}" :roles="{{ $roles }}">
      </admin-sms-log-list>
    </div>
  </div>
@endsection
