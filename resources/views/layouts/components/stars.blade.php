@if (isset($can_vote) && $can_vote === true)
    @if(isset($object) && $object->link)
        <my-object-score
            :total="{{ $total }}"
            :value="{{ $value }}"
            css-class="{{ isset($css_class) ? $css_class : '' }}"
            :object="{{ json_encode($object) }}"
            api-url="{{ $object->link }}">
        </my-object-score>
    @endif
@else
    <div class="stars {{ isset($css_class) ? $css_class : '' }}">
        <div title="امتیاز {{ round($value, 1) }} ستاره از 5 ستاره {{ isset($total) ? ' از تعداد ' . $total . ' رای' : '' }}">
            @for($i = 1; $i < 6; $i++)
                @if ($value > $i)
                    <i class="it it-rate star"></i>
                @else
                    <i class="it it-rate star-h star">
                        @if($value > ($i - 1))
                            <i class="it it-rate star star-c" style="width: {{ ($value - ($i - 1)) * 100 }}%;"></i>
                        @endif
                    </i>
                @endif
            @endfor
        </div>
    </div>
@endif
