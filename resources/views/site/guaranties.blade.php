@extends('layouts.front')

@section('content')
    <div class="container-fluid">
        <h1 class="page-title">{{ $page->name }}</h1>

        <div>
            {!! $page->description !!}
        </div>

        <hr />

        <site-guaranty-list
            :init-data="{{ json_encode($guaranties) }}">
        </site-guaranty-list>
    </div>
@endsection

{{--
@component('layouts.components.content', ['page' => $page, 'content_left' => $content_left])

    <div class="container">
        <div class="row">

            @foreach ($guaranties as $guaranty)
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6">
                    <article>
                        <header class="name">
                            <a href="{{ route('site.guaranty', [$guaranty->id]) }}">{{ $guaranty->name }}</a>
                        </header>
                        <a href="{{ route('site.guaranty', [$guaranty->id]) }}"><img src="" width="120" height="113"
                                                                                     alt=""></a>
                        <div>
                            <i class="icon-itb"></i>
                            <span>
                                <i class="fa fa-fw fa-star"></i>
                                <i class="fa fa-fw fa-star"></i>
                                <i class="fa fa-fw fa-star"></i>
                                <i class="fa fa-fw fa-star"></i>
                                <i class="fa fa-fw fa-star"></i>
                            </span>
                        </div>
                        <div>
                            <i class="fa fa-users"></i>
                            <span>
                                <i class="fa fa-fw fa-star"></i>
                                <i class="fa fa-fw fa-star"></i>
                                <i class="fa fa-fw fa-star"></i>
                                <i class="fa fa-fw fa-star"></i>
                                <i class="fa fa-fw fa-star-o"></i>
                            </span>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>

    {{ $guaranties->links('pagination::bootstrap-4') }}

@endcomponent

--}}
