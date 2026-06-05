@extends('layouts.back')

@section('content')
    <h1>لیست قرارداد های آی تی تخفیف</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-it-takhfif-services-index :user="{{ $user }}">
            </admin-it-takhfif-services-index>
        </div>
    </div>
@endsection
