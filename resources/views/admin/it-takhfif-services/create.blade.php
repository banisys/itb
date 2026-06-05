@extends('layouts.back')

@section('content')
    <h1>ایجاد قرارداد آی تی تخفیف</h1>

    <div class="card">
        <div class="card-body">
            <admin-it-takhfif-services-form
                :user="{{ $user }}"
            >
            </admin-it-takhfif-services-form>
        </div>
    </div>
@endsection
