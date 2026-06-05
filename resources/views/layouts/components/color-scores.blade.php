<div class="scores-chart num-fa {{ isset($class) ? $class : '' }}">
    <div class="bar-cont">
        <span class="label">5</span><span class="bar p" style="width: {{ $percents[5] }}%;"></span>
    </div>
    <div class="bar-cont">
        <span class="label">4</span><span class="bar g" style="width: {{ $percents[4] }}%;"></span>
    </div>
    <div class="bar-cont">
        <span class="label">3</span><span class="bar m" style="width: {{ $percents[3] }}%;"></span>
    </div>
    <div class="bar-cont">
        <span class="label">2</span><span class="bar b" style="width: {{ $percents[2] }}%;"></span>
    </div>
    <div class="bar-cont">
        <span class="label">1</span><span class="bar w" style="width: {{ $percents[1] }}%;"></span>
    </div>
</div>
