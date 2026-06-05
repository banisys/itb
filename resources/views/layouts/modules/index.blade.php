<div class="{{ $module->widget ? $module->widget->css_class : '' }}">
    @if ($module->widget)
        @if($module->widget->show_title == 1)
            <h3 class="module-title">
                @if ($module->widget->link_title)
                    <a href="{{ $module->widget->link_title }}">{{ $module->widget->title }}</a>
                @else
                    {{ $module->widget->title }}
                @endif
            </h3>
        @endif
    @endif
    <div class="module-body">
        @yield('module_content_' . $module->id)
    </div>
</div>


{{--
@if (isset($module->params))
    <div class="{{ $module->params->css_class }}">
        @if($module->params->show_title == 1)
            <h3 class="module-title">
                @if (isset($module->params->title_link) && $module->params->title_link)
                    <a href="{{ $module->params->title_link }}">{{ $module->title }}</a>
                @else
                    {{ $module->title }}
                @endif
            </h3>
        @endif
        <div class="module-body">
            @yield('module_content_' . $module->id)
        </div>
    </div>
@else
    <div>
        <div class="module-body">
            @yield('banner_content_' . $module->id)
        </div>
    </div>
@endif
--}}