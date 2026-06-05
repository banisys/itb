@extends('layouts.back')


@section('content')

    <h1>ویرایش قرارداد آی تی تخفیف</h1>
    <div class="card">
        <div class="card-body">
            <admin-it-takhfif-services-form
                    :categories="{{ $categories }}"
                    :pages="{{ $pages }}"
                    it-takhfif-service-id="{{ $itTakhfifServiceId }}"
                    :causes="{{$causes}}"
                    :user="{{ $user }}">
            </admin-it-takhfif-services-form>
        </div>
    </div>
@endsection
