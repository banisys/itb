@extends('layouts.back')

@section('content')
    <nav aria-label="breadcrumb">
        <h1>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">سرویس های اسلایدر</li>
            </ol>
        </h1>
    </nav>
    @component('layouts.components.messages') @endcomponent
    <div class="card">
        <div class="card-body">
            <admin-slider-service-management
                    :user="{{ $store }}">
            </admin-slider-service-management>
        </div>
    </div>
@endsection
