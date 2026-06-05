@extends('layouts.back')

@section('content')
    <h1>@lang('Robot Test')</h1>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-info">
                        <div dir="ltr" class="en" style="text-align: left;">{type}{name} [{child_type}{child_name}] {index}</div>
                        <ul>
                            <li>type, child_type = . یا #</li>
                            <li>name, child_name = نام کلاس یا نام شناسه</li>
                            <li>index = اندیس در آرایه (شروع از 0)</li>
                        </ul>
                        <div><strong class="text-secondary">مثال 1: </strong> <span class="en" dir="ltr">.right-side-fields td 3</span></div>
                        <div><strong class="text-secondary">مثال 2: </strong> <span class="en" dir="ltr">#lblPrice</span></div>
                        <div><strong class="text-secondary">مثال 3: </strong> <span class="en" dir="ltr">.js-price-value</span></div>
                    </div>
                </div>
            </div>
            <my-robot-test></my-robot-test>
        </div>
    </div>
@endsection