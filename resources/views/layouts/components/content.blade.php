@section('content')
<h1 class="page-title">{{ $page->name }}</h1>
<div class="page-description">{!! $page->description !!}</div>
<div class="row">

    @php
        $has_content_left = isset($content_left) && count($content_left) > 0;
    @endphp

    <main class="{{ $has_content_left ? 'col-xl-10 col-lg-10 ' : 'col-xl-12 col-lg-12 '}}col-md-12 col-sm-12 col-12 {{ $page->css_class }}">
        {{ $slot }}
    </main>

    @if ($has_content_left)
        @component ('layouts.components.contentLeft', ['content_left' => $content_left])
        @endcomponent
    @endif
</div>
@endsection