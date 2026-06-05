@extends('layouts.front')

@section('content')
    @component('layouts.components.breadcrumb', ['modules' => $modules])
    @endcomponent
    {{-- top banners - BT710 (A) --}}
    @if ($modules['position-14']->count())
        <div id="banners-position-14" class="mt-4 mb-4">
            <banner api-url="{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}"
                    position="position-14"></banner>
        </div>
    @endif
    {{-- top banners - BT710 (A) --}}
    <div  class="container box1">

        <div id="content">
            <h1 class="page-title">{{ $page->title }}</h1>

            @foreach ($sellers as $seller)
                @component('layouts.components.seller', ['seller' => $seller, 'style' => 'card'])
                @endcomponent
            @endforeach

            {{ $sellers->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
