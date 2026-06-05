@if (count($products))
    <div id="{{ isset($id) ? $id : '' }}" class="{{ isset($class) ? $class : '' }}">
        @if (isset($title))
            <h3 class="part-title">{{ $title }}</h3>
        @endif

        <div style="min-height:193px;">
            <my-carousel
                    :images="{{ json_encode($products) }}"
                    with-caption
            >
            </my-carousel>
        </div>

    </div>
@endif
