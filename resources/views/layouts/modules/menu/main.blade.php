@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        {{--<ul>
            @foreach($module->data['items'] as $item)
                <li>
                    <a href="{{ URL::to($item->link) }}">{{ $item->name }}</a>

                    @if (count($item->children) > 0)
                        <ul>
                            @foreach($item->children as $child)
                                <li><a href="{{ URL::to($child->link) }}">{{ $child->name }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>--}}
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="d-xl-none d-lg-none">
                @if (\Illuminate\Support\Facades\Auth::check())
                    <a href="{{ route('login') }}" class="btn text-white">
                        <i class="fa fa-user-circle"></i>
                        <span>
                        {{ \Illuminate\Support\Facades\Auth::user()->name }}
                        </span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-info btn-sm">
                        ورود / عضویت
                    </a>
                @endif
            </div>



            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    @foreach($module->widget->data['items'] as $item)
                        @if (count($item->children) > 0)
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ $item->name }}
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    @foreach($item->children as $child)
                                        @if ($item->link)
                                            <a class="dropdown-item" href="{{ URL::to($child->link) }}">{{ $child->name }}</a>
                                        @else
                                            <div class="dropdown-divider"></div>
                                        @endif
                                    @endforeach
                                </div>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ URL::to($item->link) }}">{{ $item->name }}</a>
                            </li>
                        @endif
                    @endforeach

                    {{--<li class="nav-item">
                        <a class="nav-link" href="#">Link</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Dropdown
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="#">Action</a>
                            <a class="dropdown-item" href="#">Another action</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">Something else here</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" href="#">Disabled</a>
                    </li>--}}
                </ul>
                <form class="form-inline my-2 my-lg-0 d-xl-block d-lg-block d-none mr-auto navbar-search-form"
                      action="{{ route('site.search') }}" method="get">

                    <input name="q" class="form-control mr-sm-2" type="text" placeholder="@lang('Type name of product')" aria-label="Search">
                    <button class="btn btn-info my-2 my-sm-0" type="submit" aria-label="Search">@lang('Search')</button>
                    <a href="{{ route('site.index') }}" id="small-logo" class="d-xl-block d-lg-block d-none">
                        <img title="آی تی بازار" src="{{ asset('images/itbazar-logo-white.png') }}" alt="آی تی بازار" width="152" height="42">
                    </a>

                </form>


            </div>

        </nav>
    @endif
@endsection

