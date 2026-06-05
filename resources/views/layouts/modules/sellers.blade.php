@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        <sellers :count="{{ $module->widget->params->count }}" :visible-count="{{ $module->widget->params->visible_count }}"
                 :items="{{ json_encode($module->widget->data['items']) }}"></sellers>
    @endif
@endsection
