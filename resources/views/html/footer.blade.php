@if (!isset($hasPos1))
    @php
        // Init $hasPosX
        for ($i = 1; $i <= 31; $i++) {
            $varname =  'hasPos' . $i;
            ${$varname} = false;
        }

        if (isset($modules)) {
            $i = 0;
            foreach ($modules as $poslabel => $posvalue) {
                $i++;
                $varname =  'hasPos' . $i;
                ${$varname} = $posvalue->count() > 0;
            }
        }

        $includePos = function ($module) {
            return 'layouts.modules.' . ($module->widget ? $module->widget->widgettype->name : 'banner');
        }
    @endphp
@endif
<footer class="container-fluid">
    <div class="row">
        @if ($hasPos28)
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div id="social">
                    @foreach ($modules['position-28'] as $module)
                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                    @endforeach
                </div>
            </div>
        @endif

        @if ($hasPos29)
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div id="footer">
                    <div class="row">
                        @foreach ($modules['position-29'] as $module)
                            <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 col-12">
                                @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        @if ($hasPos30)
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div id="bottom-menu">
                    @foreach ($modules['position-30'] as $module)
                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                    @endforeach
                </div>
            </div>
        @endif

        @if ($hasPos31)
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div id="copyright">
                    @foreach ($modules['position-31'] as $module)
                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</footer>