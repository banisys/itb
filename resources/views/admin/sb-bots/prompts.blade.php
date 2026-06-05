@extends('layouts.back')

@section('content')
    <h1>مدیریت prompt ها</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <prompt-list :user="{{ $user }}" :allcategories="{{ $allcategories }}"></prompt-list>
        </div>
    </div>
@endsection
