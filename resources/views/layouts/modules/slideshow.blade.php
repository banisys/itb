@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        <div>
            <my-carousel
                    type="slideshow"
                    :lazy-load="false"
                    :autoplay-timeout="5000"
                    autoplay
                    loop
                    :thumb-width="935"
                    :thumb-height="330"
                    :per-page="1"
                    :per-page-custom="[[280, 1], [480, 1], [768, 1], [2000, 1]]"
                    :images="{{ json_encode($module->widget->data['items']) }}"
            >
            </my-carousel>
        </div>
    @endif
@endsection



{{--
@if (isset($module->params))
    @section('module_content_' . $module->id)
        @if($module->data)
            {!! $module->data['content'] !!}
        @endif
    @endsection
@else
    @section('banner_content_' . $module->id)
        @if($module->data)
            {!! $module->data['content'] !!}
        @endif
    @endsection
@endif
--}}

