@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        {!! $module->widget->data['content'] !!}
    @endif
@endsection
