@if (count($items))
    <div class="it-takhfif {{ isset($css_class) ? $css_class : '' }}">
        <div class="container">
            <it-takhfif class="" :items="{{ json_encode($items) }}"></it-takhfif>
        </div>
    </div>
@endif
