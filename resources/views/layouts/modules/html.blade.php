@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        {!! $module->widget->data['content'] !!}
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

