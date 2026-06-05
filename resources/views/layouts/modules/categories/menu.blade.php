@extends('layouts.modules.index')



@section('module_content_' . $module->id)
    @if($module->widget->data)
        <nav class="navbar sticky-top navbar-expand-lg navbar-light bg-light">
            <button type="button" data-toggle="collapse"
                    data-target="#megamenu-content"
                    aria-controls="megamenu-content"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                    class="navbar-toggler"><span class="navbar-toggler-icon"></span></button>
            <div id="megamenu-content" class="collapse navbar-collapse">
                <ul class="navbar-nav ml-auto">
                    @foreach ($module->widget->data['categories'] as $category)
                        <li class="nav-item">
                            <a href="{{ $category->link }}" class="nav-link">{{ $category->name }}</a>
                        </li>
                    @endforeach
                    <!--<li class="nav-item"><a href="http://127.0.0.1:8000" class="nav-link">آی تی بازار</a></li>
                    <li class="nav-item dropdown">
                    <a href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
                                                     aria-expanded="false" class="nav-link dropdown-toggle">
                            ارتباط با ما</a>
                        <div aria-labelledby="navbarDropdown" class="dropdown-menu">
                            <a href="http://127.0.0.1:8000/_20.aspx" class="dropdown-item">درباره آی تی بازار</a>
                            <a href="http://127.0.0.1:8000/_21.aspx" class="dropdown-item">تماس با آی تی بازار</a>
                            <a href="http://127.0.0.1:8000/_30.aspx" class="dropdown-item">اطلاعیه های آی تی بازار</a>
                            <a href="http://127.0.0.1:8000" class="dropdown-item">نظرات کاربران درباره آی تی بازار</a>
                            <a href="http://127.0.0.1:8000/_48.aspx" class="dropdown-item">قوانین و مقررارت آی تی بازار</a>
                        </div>
                    </li>-->

                </ul>
            </div>
        </nav>
    @endif
@endsection

{{-- $module->widget->data['categories'] --}}

