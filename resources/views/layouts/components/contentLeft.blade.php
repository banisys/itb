<div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 col-6">
    @foreach ($content_left as $module)
        @include('layouts.modules.' . (isset($module->type) ? $module->type : 'html'), ['module' => $module])
    @endforeach

    {{ $slot }}
</div>
